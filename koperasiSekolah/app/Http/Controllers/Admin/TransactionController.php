<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use App\Services\MidtransPaymentStatus;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TransactionController extends Controller
{
    public function report(Request $request)
    {
        $query = Transaction::with(['user', 'details.product']);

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

        if ($request->filled('status')) {
            $status = $request->status;
            if (in_array($status, ['paid', 'completed'])) {
                $query->whereIn('status', ['paid', 'completed']);
            } else {
                $query->where('status', $status);
            }
        }

        if ($request->filled('date')) {
            $query->whereDate('created_at', $request->date);
        }

        $transactions = $query->latest()->paginate(15)->withQueryString();

        $totalRevenue = Transaction::whereIn('status', ['paid', 'completed'])->sum('total_price');
        $totalTransactions = Transaction::count();
        $completedCount = Transaction::whereIn('status', ['paid', 'completed'])->count();
        $pendingCount = Transaction::where('status', 'pending')->count();
        $cancelledCount = Transaction::where('status', 'cancelled')->count();

        return view('admin.reports', compact(
            'transactions',
            'totalRevenue',
            'totalTransactions',
            'completedCount',
            'pendingCount',
            'cancelledCount'
        ));
    }

    public function updateStatus(Request $request, Transaction $transaction)
    {
        $request->validate([
            'status' => 'required|in:pending,paid,completed,cancelled',
        ]);

        $transaction->update([
            'status' => $request->status,
        ]);

        return redirect()->back()->with('success', 'Status transaksi berhasil diperbarui.');
    }

    public function syncPendingTransactions()
    {
        $pendingTransactions = Transaction::where('status', 'pending')->get();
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

    public function userHistory()
    {
        if (in_array(Auth::user()->role, ['admin', 'super_admin'])) {
            return redirect()->route('admin.dashboard');
        }

        $transactions = Transaction::with(['details.product'])
            ->where('user_id', Auth::id())
            ->latest()
            ->paginate(10);

        return view('public.history', compact('transactions'));
    }
}