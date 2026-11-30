<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use App\Services\MidtransPaymentStatus;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TransactionController extends Controller
{
    // Halaman Laporan & Data Transaksi Admin
    public function report(Request $request)
    {
        $query = Transaction::with(['user', 'details.product']);

        // Filter pencarian (Kode Transaksi / Nama Siswa)
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('transaction_code', 'like', "%{$search}%")
                  ->orWhere('id', 'like', "%{$search}%")
                  ->orWhereHas('user', function ($userQuery) use ($search) {
                      $userQuery->where('name', 'like', "%{$search}%")
                                ->orWhere('email', 'like', "%{$search}%");
                  });
            });
        }

        // Filter status pembayaran
        if ($request->filled('status')) {
            $status = $request->status;
            if (in_array($status, ['paid', 'completed'])) {
                $query->whereIn('payment_status', ['paid', 'completed', 'settlement']);
            } else {
                $query->where('payment_status', $status);
            }
        }

        // Filter tanggal
        if ($request->filled('date')) {
            $query->whereDate('created_at', $request->date);
        }

        $transactions = $query->latest()->paginate(15)->withQueryString();

        // Statistik ringkasan transaksi (lengkap untuk seluruh variabel di reports.blade.php)
        $totalRevenue = Transaction::whereIn('payment_status', ['paid', 'completed', 'settlement'])->sum('total_price');
        $totalTransactions = Transaction::count();
        $paidCount = Transaction::whereIn('payment_status', ['paid', 'completed', 'settlement'])->count();
        $completedCount = Transaction::whereIn('payment_status', ['paid', 'completed', 'settlement'])->count();
        $pendingCount = Transaction::where('payment_status', 'pending')->count();
        $cancelledCount = Transaction::whereIn('payment_status', ['cancelled', 'expired', 'failed'])->count();

        return view('admin.reports', compact(
            'transactions',
            'totalRevenue',
            'totalTransactions',
            'paidCount',
            'completedCount',
            'pendingCount',
            'cancelledCount'
        ));
    }

    // Update Status Transaksi oleh Admin
    public function updateStatus(Request $request, Transaction $transaction)
    {
        $request->validate([
            'status' => 'required|in:pending,paid,completed,cancelled',
        ]);

        $transaction->update([
            'payment_status' => $request->status,
        ]);

        return redirect()->back()->with('success', 'Status transaksi berhasil diperbarui.');
    }

    // Sinkronisasi Transaksi Pending dengan Midtrans
    public function syncPendingTransactions()
    {
        $pendingTransactions = Transaction::where('payment_status', 'pending')->get();
        $updated = 0;

        if (class_exists(MidtransPaymentStatus::class)) {
            $service = app(MidtransPaymentStatus::class);
            foreach ($pendingTransactions as $transaction) {
                if (method_exists($service, 'sync') && $service->sync($transaction)) {
                    $updated++;
                }
            }
        }

        return redirect()->back()->with('success', "Sinkronisasi selesai. {$updated} transaksi berhasil diperbarui.");
    }

    // Riwayat Belanja User / Siswa
    public function userHistory()
    {
        $transactions = Transaction::with(['details.product'])
            ->where('user_id', Auth::id())
            ->latest()
            ->paginate(10);

        return view('public.history', compact('transactions'));
    }
}