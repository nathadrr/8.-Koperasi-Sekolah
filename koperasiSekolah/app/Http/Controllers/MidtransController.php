<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Transaction;
use App\Models\TransactionDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Midtrans\Config;
use Midtrans\Notification;
use Midtrans\Snap;

class MidtransController extends Controller
{
    private function initMidtrans(): void
    {
        $serverKey = env('MIDTRANS_SERVER_KEY')
            ?: config('midtrans.server_key')
            ?: config('services.midtrans.server_key');

        $isProd = filter_var(
            env('MIDTRANS_IS_PRODUCTION', config('midtrans.is_production', config('services.midtrans.is_production', false))),
            FILTER_VALIDATE_BOOLEAN
        );

        Config::$serverKey = trim((string) $serverKey);
        Config::$isProduction = $isProd;
        Config::$isSanitized = true;
        Config::$is3ds = true;
    }

    // 1. Checkout dari Keranjang -> Buat Transaksi + Kembalikan Snap Token untuk Pop-Up
    public function createTransaction(Request $request)
    {
        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return response()->json(['message' => 'Keranjang belanja masih kosong.'], 422);
        }

        try {
            $this->initMidtrans();

            if (empty(Config::$serverKey)) {
                return response()->json([
                    'message' => 'MIDTRANS_SERVER_KEY belum terbaca. Pastikan sudah diisi di koperasiSekolah/.env lalu restart php artisan serve.',
                ], 500);
            }

            DB::beginTransaction();

            $totalPrice = 0;
            $validatedItems = [];
            $itemDetails = [];

            foreach ($cart as $id => $item) {
                $product = Product::lockForUpdate()->find($id);

                if (!$product || $product->stock < $item['quantity']) {
                    DB::rollBack();
                    $nama = $product->name ?? $item['name'];
                    return response()->json(['message' => "Stok {$nama} tidak mencukupi."], 422);
                }

                $subtotal = (int) round($product->price) * (int) $item['quantity'];
                $totalPrice += $subtotal;

                $validatedItems[] = [
                    'product' => $product,
                    'quantity' => (int) $item['quantity'],
                    'price' => (int) round($product->price),
                    'subtotal' => $subtotal,
                ];

                $itemDetails[] = [
                    'id' => (string) $product->id,
                    'price' => (int) round($product->price),
                    'quantity' => (int) $item['quantity'],
                    'name' => Str::limit($product->name, 45, ''),
                ];
            }

            $orderCode = 'TRX-' . now()->format('Ymd') . '-' . strtoupper(Str::random(5));

            $transactionData = [
                'user_id' => Auth::id(),
                'transaction_code' => $orderCode,
                'total_price' => $totalPrice,
                'status' => 'pending',
            ];

            if (Schema::hasColumn('transactions', 'product_id')) {
                $transactionData['product_id'] = $validatedItems[0]['product']->id;
            }
            if (Schema::hasColumn('transactions', 'quantity')) {
                $transactionData['quantity'] = collect($validatedItems)->sum('quantity');
            }

            $transaction = Transaction::create($transactionData);

            $hasUnitPrice = Schema::hasColumn('transaction_details', 'unit_price');
            $hasPrice = Schema::hasColumn('transaction_details', 'price');
            $hasSubtotal = Schema::hasColumn('transaction_details', 'subtotal');

            foreach ($validatedItems as $entry) {
                $detailData = [
                    'transaction_id' => $transaction->id,
                    'product_id' => $entry['product']->id,
                    'quantity' => $entry['quantity'],
                ];
                if ($hasUnitPrice) {
                    $detailData['unit_price'] = $entry['price'];
                }
                if ($hasPrice) {
                    $detailData['price'] = $entry['price'];
                }
                if ($hasSubtotal) {
                    $detailData['subtotal'] = $entry['subtotal'];
                }

                TransactionDetail::create($detailData);
                $entry['product']->decrement('stock', $entry['quantity']);
            }

            $params = [
                'transaction_details' => [
                    'order_id' => $orderCode,
                    'gross_amount' => (int) $totalPrice,
                ],
                'item_details' => $itemDetails,
                'customer_details' => [
                    'first_name' => Auth::user()->name,
                    'email' => Auth::user()->email,
                ],
            ];

            $snapToken = Snap::getSnapToken($params);

            if (Schema::hasColumn('transactions', 'snap_token')) {
                $transaction->update(['snap_token' => $snapToken]);
            }

            DB::commit();
            session()->forget('cart');

            return response()->json([
                'snap_token' => $snapToken,
                'transaction_code' => $orderCode,
            ]);
        } catch (\Throwable $e) {
            DB::rollBack();
            return response()->json([
                'message' => 'Gagal menghubungkan ke Midtrans: ' . $e->getMessage(),
            ], 500);
        }
    }

    // 2. Buka Ulang Pop-Up Midtrans dari Halaman Riwayat (Jika Status Masih Pending)
    public function retryPayment(Transaction $transaction)
    {
        if ($transaction->user_id !== Auth::id()) {
            return response()->json(['message' => 'Akses ditolak.'], 403);
        }

        if ($transaction->status !== 'pending') {
            return response()->json(['message' => 'Transaksi ini sudah tidak berstatus pending.'], 422);
        }

        try {
            $this->initMidtrans();

            if (!empty($transaction->snap_token)) {
                return response()->json(['snap_token' => $transaction->snap_token]);
            }

            $retryOrderId = ($transaction->transaction_code ?? 'TRX-' . $transaction->id) . '-R' . rand(10, 99);

            $params = [
                'transaction_details' => [
                    'order_id' => $retryOrderId,
                    'gross_amount' => (int) round($transaction->total_price),
                ],
                'customer_details' => [
                    'first_name' => Auth::user()->name,
                    'email' => Auth::user()->email,
                ],
            ];

            $snapToken = Snap::getSnapToken($params);

            if (Schema::hasColumn('transactions', 'snap_token')) {
                $transaction->update(['snap_token' => $snapToken]);
            }

            return response()->json(['snap_token' => $snapToken]);
        } catch (\Throwable $e) {
            return response()->json(['message' => $e->getMessage()], 500);
        }
    }

    // 3. Webhook Notifikasi Otomatis dari Midtrans
    public function notification(Request $request)
    {
        try {
            $this->initMidtrans();
            $notif = new Notification();

            $orderId = $notif->order_id;
            $baseCode = explode('-R', $orderId)[0];
            $transactionStatus = $notif->transaction_status;
            $fraudStatus = $notif->fraud_status ?? null;

            $transaction = Transaction::where('transaction_code', $baseCode)->first();

            if (!$transaction) {
                return response()->json(['message' => 'Transaksi tidak ditemukan'], 404);
            }

            if ($transactionStatus === 'capture') {
                if ($fraudStatus === 'accept') {
                    $transaction->update(['status' => 'paid']);
                }
            } elseif ($transactionStatus === 'settlement') {
                $transaction->update(['status' => 'paid']);
            } elseif (in_array($transactionStatus, ['cancel', 'deny', 'expire'])) {
                $transaction->update(['status' => 'cancelled']);
            }

            return response()->json(['message' => 'OK']);
        } catch (\Throwable $e) {
            return response()->json(['message' => $e->getMessage()], 500);
        }
    }
}