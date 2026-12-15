<x-admin-layout>
    <div class="px-6 lg:px-8 pt-6 pb-10 space-y-6">

        <!-- Header -->
        <div class="bg-white p-6 rounded-2xl border border-slate-200/80 shadow-sm flex flex-col lg:flex-row lg:items-center justify-between gap-4">
            <div>
                <h1 class="text-xl font-extrabold text-blue-950">Ringkasan Penjualan & Transaksi</h1>
                <p class="text-sm text-slate-500 mt-1">Ringkasan dan daftar mengikuti filter yang dipilih. Pendapatan mencakup transaksi lunas dan selesai.</p>
            </div>

            <div class="flex flex-wrap items-center gap-2.5">
                <form action="{{ route('admin.transactions.syncPending') }}" method="POST" class="m-0">
                    @csrf
                    <button type="submit"
                            class="px-4 py-2.5 bg-blue-950 hover:bg-blue-900 text-white text-xs font-bold rounded-xl transition shadow-sm border-b-2 border-amber-400">
                        Sinkronkan Midtrans
                    </button>
                </form>

                <a href="{{ route('admin.reports.export', array_merge(['format' => 'csv'], request()->only(['search', 'status', 'date']))) }}"
                   class="px-4 py-2.5 bg-white hover:bg-slate-50 text-slate-700 border border-slate-200 text-xs font-bold rounded-xl transition shadow-sm">
                    Ekspor CSV
                </a>

                <a href="{{ route('admin.reports.export', array_merge(['format' => 'xlsx'], request()->only(['search', 'status', 'date']))) }}"
                   class="px-4 py-2.5 bg-amber-400 hover:bg-amber-300 text-blue-950 text-xs font-bold rounded-xl transition shadow-sm">
                    Ekspor XLSX
                </a>
            </div>
        </div>

        @if(session('success'))
            <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3.5 rounded-xl text-sm font-medium">
                {{ session('success') }}
            </div>
        @endif

        <!-- Kartu Ringkasan Statistik -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
            <div class="rounded-2xl border border-emerald-200/80 bg-emerald-50/70 p-6 shadow-sm">
                <p class="text-xs font-bold uppercase tracking-wider text-emerald-800">Pendapatan Dibayar</p>
                <p class="mt-2.5 text-2xl sm:text-3xl font-extrabold tracking-tight text-emerald-950">
                    Rp {{ number_format($totalRevenue ?? 0, 0, ',', '.') }}
                </p>
            </div>

            <div class="rounded-2xl border border-slate-200/80 bg-white p-6 shadow-sm">
                <p class="text-xs font-bold uppercase tracking-wider text-slate-500">Total Transaksi</p>
                <p class="mt-2.5 text-2xl sm:text-3xl font-extrabold tracking-tight text-blue-950">
                    {{ number_format($totalTransactions ?? 0, 0, ',', '.') }}
                </p>
            </div>

            <div class="rounded-2xl border border-amber-200/80 bg-amber-50/70 p-6 shadow-sm">
                <p class="text-xs font-bold uppercase tracking-wider text-amber-800">Menunggu Pembayaran</p>
                <p class="mt-2.5 text-2xl sm:text-3xl font-extrabold tracking-tight text-amber-950">
                    {{ number_format($pendingCount ?? 0, 0, ',', '.') }}
                </p>
            </div>

            <div class="rounded-2xl border border-blue-200/80 bg-blue-50/70 p-6 shadow-sm">
                <p class="text-xs font-bold uppercase tracking-wider text-blue-900">Transaksi Berhasil</p>
                <p class="mt-2.5 text-2xl sm:text-3xl font-extrabold tracking-tight text-blue-950">
                    {{ number_format($completedCount ?? 0, 0, ',', '.') }}
                </p>
            </div>
        </div>

        <!-- Bar Filter Transaksi -->
        <form action="{{ route('admin.reports') }}" method="GET"
              class="bg-white p-6 rounded-2xl border border-slate-200/80 shadow-sm flex flex-wrap items-end gap-4">
            <div class="flex-1 min-w-[200px]">
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Cari Pesanan / Pembeli</label>
                <input type="text" name="search" value="{{ request('search') }}"
                       placeholder="Kode transaksi atau nama siswa..."
                       class="w-full px-4 py-2.5 text-sm bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:ring-2 focus:ring-blue-900 outline-none transition">
            </div>

            <div class="w-full sm:w-48">
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Status</label>
                <select name="status"
                        class="w-full px-3.5 py-2.5 text-sm bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:ring-2 focus:ring-blue-900 outline-none font-medium">
                    <option value="">Semua Status</option>
                    <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Menunggu Pembayaran</option>
                    <option value="paid" {{ request('status') === 'paid' ? 'selected' : '' }}>Lunas / Berhasil</option>
                    <option value="cancelled" {{ request('status') === 'cancelled' ? 'selected' : '' }}>Dibatalkan</option>
                </select>
            </div>

            <div class="w-full sm:w-48">
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Tanggal</label>
                <input type="date" name="date" value="{{ request('date') }}"
                       class="w-full px-3.5 py-2.5 text-sm bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:ring-2 focus:ring-blue-900 outline-none">
            </div>

            <div class="flex items-center gap-2">
                <button type="submit"
                        class="px-5 py-2.5 bg-blue-950 hover:bg-blue-900 text-white text-xs font-bold rounded-xl transition shadow-sm border-b-2 border-amber-400">
                    Terapkan Filter
                </button>
                @if(request()->hasAny(['search', 'status', 'date']) && (request('search') || request('status') || request('date')))
                    <a href="{{ route('admin.reports') }}"
                       class="px-4 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold rounded-xl transition">
                        Reset
                    </a>
                @endif
            </div>
        </form>

        <!-- Tabel Daftar Transaksi -->
        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
            <div class="px-6 py-5 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                <div>
                    <h2 class="text-base font-extrabold text-blue-950">Daftar Transaksi</h2>
                    <p class="text-xs text-slate-500 mt-0.5">{{ $transactions->total() }} transaksi ditemukan</p>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-50 border-b border-slate-200 text-[11px] font-extrabold text-slate-500 uppercase tracking-wider">
                            <th class="py-4 px-6">Pesanan</th>
                            <th class="py-4 px-6">Pembeli</th>
                            <th class="py-4 px-6">Produk</th>
                            <th class="py-4 px-6">Total</th>
                            <th class="py-4 px-6">Status</th>
                            <th class="py-4 px-6 text-right">Ubah Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-sm">
                        @if($transactions->isNotEmpty())
                            @foreach($transactions as $trx)
                                <tr class="hover:bg-slate-50/70 transition">
                                    <td class="py-4 px-6">
                                        <p class="font-bold text-blue-950">{{ $trx->transaction_code ?? '#' . $trx->id }}</p>
                                        <p class="text-xs text-slate-400 mt-0.5">{{ $trx->created_at->format('d M Y, H:i') }}</p>
                                    </td>
                                    <td class="py-4 px-6">
                                        <p class="font-bold text-slate-900">{{ $trx->user->name ?? 'User' }}</p>
                                        <p class="text-xs text-slate-500">{{ $trx->user->email ?? '-' }}</p>
                                    </td>
                                    <td class="py-4 px-6">
                                        @if($trx->details->isNotEmpty())
                                            <ul class="space-y-1 text-xs text-slate-700">
                                                @foreach($trx->details as $detail)
                                                    <li>
                                                        <span class="font-semibold">{{ $detail->product->name ?? 'Produk' }}</span>
                                                        <span class="text-slate-400">({{ $detail->quantity }}x)</span>
                                                    </li>
                                                @endforeach
                                            </ul>
                                        @else
                                            <span class="text-xs text-slate-400">-</span>
                                        @endif
                                    </td>
                                    <td class="py-4 px-6 font-extrabold text-blue-950 whitespace-nowrap">
                                        Rp {{ number_format($trx->total_price, 0, ',', '.') }}
                                    </td>
                                    <td class="py-4 px-6 whitespace-nowrap">
                                        @php $st = $trx->status ?? 'pending'; @endphp
                                        @if(in_array($st, ['paid', 'completed', 'settlement']))
                                            <span class="px-3 py-1 bg-emerald-100 text-emerald-800 rounded-full text-xs font-bold">Lunas</span>
                                        @elseif($st === 'pending')
                                            <span class="px-3 py-1 bg-amber-100 text-amber-800 rounded-full text-xs font-bold">Pending</span>
                                        @else
                                            <span class="px-3 py-1 bg-rose-100 text-rose-800 rounded-full text-xs font-bold">{{ ucfirst($st) }}</span>
                                        @endif
                                    </td>
                                    <td class="py-4 px-6 text-right whitespace-nowrap">
                                        <form action="{{ route('admin.transactions.updateStatus', $trx->id) }}" method="POST" class="inline-flex items-center gap-2 m-0">
                                            @csrf
                                            @method('PATCH')
                                            <select name="status" onchange="this.form.submit()"
                                                    class="px-3 py-1.5 text-xs font-semibold bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-blue-900 outline-none">
                                                @if($st === 'completed')
                                                    <option value="" selected disabled>Status saat ini</option>
                                                @endif
                                                <option value="pending" {{ $st === 'pending' ? 'selected' : '' }}>Pending</option>
                                                <option value="paid" {{ $st === 'paid' ? 'selected' : '' }}>Lunas (Paid)</option>
                                                <option value="cancelled" {{ $st === 'cancelled' ? 'selected' : '' }}>Dibatalkan</option>
                                            </select>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        @else
                            <tr>
                                <td colspan="6" class="py-14 text-center text-sm text-slate-500">
                                    Belum ada transaksi untuk filter ini.
                                </td>
                            </tr>
                        @endif
                    </tbody>
                </table>
            </div>

            @if($transactions->hasPages())
                <div class="px-6 py-4 border-t border-slate-100">
                    {{ $transactions->links() }}
                </div>
            @endif
        </div>

    </div>
</x-admin-layout>