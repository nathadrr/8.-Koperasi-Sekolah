<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Transaction;
use App\Models\TransactionDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class CartController extends Controller
{
    public function index()
    {
        if (in_array(Auth::user()->role, ['admin', 'super_admin'])) {
            return redirect()->route('admin.dashboard');
        }

        $cart = session()->get('cart', []);$total = collect($cart)->sum(fn ($item) => $item['price'] *$item['quantity']);

        return view('public.cart', compact('cart', 'total'));
    }

    public function add(Request $request,$id)
    {
        if (in_array(Auth::user()->role, ['admin', 'super_admin'])) {
            return redirect()->route('admin.dashboard');
        }

        $product = Product::findOrFail($id);

        if ($product->stock <= 0) {
            return redirect()->back()->with('error', 'Maaf, stok produk sedang habis.');
        }

        $qtyToAdd = max(1, (int)$request->input('quantity', 1));
        $cart = session()->get('cart', []);$currentQty = isset($cart[$id]) ? $cart[$id]['quantity'] : 0;

        if (($currentQty + $qtyToAdd) >$product->stock) {
            return redirect()->back()->with('error', "Stok {$product->name} hanya tersisa {$product->stock} unit.");
        }

        if (isset($cart[$id])) {$cart[$id]['quantity'] +=$qtyToAdd;
        } else {
            $cart[$id] = [
                'id' => $product->id,
                'name' => $product->name,
                'price' => (float) $product->price,
                'quantity' => $qtyToAdd,
                'image' => $product->image_url,
            ];
        }

        session()->put('cart', $cart);

        return redirect()->back()->with('cart_added', "{$product->name} berhasil ditambahkan ke keranjang!");
    }

    public function update(Request $request,$id)
    {
        $cart = session()->get('cart', []);

        if (!isset($cart[$id])) {
            return redirect()->route('cart.index');
        }

        $product = Product::find($id);
        $action =$request->input('action');

        if ($action === 'increase') {
            if ($product &&$cart[$id]['quantity'] <$product->stock) {
                $cart[$id]['quantity']++;
            } else {
                return redirect()->route('cart.index')->with('error', 'Jumlah melebihi stok tersedia.');
            }
        } elseif ($action === 'decrease') {
            if ($cart[$id]['quantity'] > 1) {
                $cart[$id]['quantity']--;
            } else {
                unset($cart[$id]);
            }
        } elseif ($request->filled('quantity')) {
            $qty = (int)$request->input('quantity');
            if ($qty <= 0) {
                unset($cart[$id]);
            } elseif ($product &&$qty <= $product->stock) {$cart[$id]['quantity'] =$qty;
            }
        }

        session()->put('cart', $cart);

        return redirect()->route('cart.index')->with('success', 'Keranjang berhasil diperbarui.');
    }

    public function remove($id)
    {
        $cart = session()->get('cart', []);

        if (isset($cart[$id])) {
            unset($cart[$id]);
            session()->put('cart', $cart);
        }

        return redirect()->route('cart.index')->with('success', 'Produk dihapus dari keranjang.');
    }

    public function checkout(Request $request)
    {
        if (in_array(Auth::user()->role, ['admin', 'super_admin'])) {
            return redirect()->route('admin.dashboard');
        }

        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'Keranjang belanja masih kosong.');
        }

        try {
            DB::beginTransaction();

            $totalPrice = 0;
            $validatedItems = [];

            foreach ($cart as $id =>$item) {
                $product = Product::lockForUpdate()->find($id);

                if (!$product || $product->stock <$item['quantity']) {
                    DB::rollBack();
                    $nama = $product->name ?? $item['name'];
                    return redirect()->route('cart.index')->with('error', "Stok {$nama} tidak mencukupi.");
                }

                $subtotal = $product->price * $item['quantity'];
                $totalPrice +=$subtotal;

                $validatedItems[] = [
                    'product' => $product,
                    'quantity' => $item['quantity'],
                    'price' => $product->price,
                    'subtotal' => $subtotal,
                ];
            }

            $transactionData = [
                'user_id' => Auth::id(),
                'transaction_code' => 'TRX-' . now()->format('Ymd') . '-' . strtoupper(Str::random(5)),
                'total_price' => $totalPrice,
                'status' => 'pending',
            ];

            if (Schema::hasColumn('transactions', 'product_id')) {
                $transactionData['product_id'] =$validatedItems[0]['product']->id;
            }

            if (Schema::hasColumn('transactions', 'quantity')) {
                $transactionData['quantity'] = collect($validatedItems)->sum('quantity');
            }

            $transaction = Transaction::create($transactionData);

            $hasUnitPriceColumn = Schema::hasColumn('transaction_details', 'unit_price');
            $hasPriceColumn = Schema::hasColumn('transaction_details', 'price');$hasSubtotalColumn = Schema::hasColumn('transaction_details', 'subtotal');

            foreach ($validatedItems as $entry) {$detailData = [
                    'transaction_id' => $transaction->id,
                    'product_id' => $entry['product']->id,
                    'quantity' => $entry['quantity'],
                ];

                if ($hasUnitPriceColumn) {
                    $detailData['unit_price'] =$entry['price'];
                }

                if ($hasPriceColumn) {
                    $detailData['price'] =$entry['price'];
                }

                if ($hasSubtotalColumn) {
                    $detailData['subtotal'] =$entry['subtotal'];
                }

                TransactionDetail::create($detailData);

                $entry['product']->decrement('stock',$entry['quantity']);
            }

            DB::commit();
            session()->forget('cart');

            return redirect()->route('history.index')
                ->with('success', "Pesanan {$transaction->transaction_code} berhasil dibuat! Silakan tunjukkan kode pesanan di koperasi atau selesaikan pembayaran.");
        } catch (\Throwable $e) {
            DB::rollBack();
            return redirect()->route('cart.index')
                ->with('error', 'Terjadi kendala saat memproses pesanan: ' . $e->getMessage());
        }
    }
}