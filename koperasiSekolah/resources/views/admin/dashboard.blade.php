<x-admin-layout>
    <div class="px-6 lg:px-8 pt-6 pb-10 space-y-6">

        <!-- Header Dashboard -->
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 bg-white p-6 rounded-2xl border border-slate-200/80 shadow-sm">
            <div>
                <h1 class="text-xl font-extrabold text-blue-950">Dashboard Koperasi</h1>
                <p class="text-sm text-slate-500 mt-1">Ringkasan kondisi katalog, stok barang, dan transaksi koperasi.</p>
            </div>

            <div class="flex flex-wrap items-center gap-2.5">
                <form action="{{ route('admin.transactions.syncPending') }}" method="POST" class="m-0">
                    @csrf
                    <button type="submit" class="px-4 py-2.5 bg-blue-950 hover:bg-blue-900 text-white text-xs font-bold rounded-xl transition shadow-sm border-b-2 border-amber-400">
                        Sinkronkan Midtrans
                    </button>
                </form>

                <a href="{{ route('admin.reports.export', 'csv') }}" class="px-4 py-2.5 bg-white hover:bg-slate-50 text-slate-700 border border-slate-200 text-xs font-bold rounded-xl transition shadow-sm">
                    Ekspor CSV
                </a>

                <a href="{{ route('admin.reports.export', 'xlsx') }}" class="px-4 py-2.5 bg-amber-400 hover:bg-amber-300 text-blue-950 text-xs font-bold rounded-xl transition shadow-sm">
                    Ekspor XLSX
                </a>
            </div>
        </div>

        @if(session('success'))
            <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 rounded-xl text-sm font-medium">
                {{ session('success') }}
            </div>
        @endif

        <!-- Kartu Statistik Utama -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
            <!-- Total Produk -->
            <div class="bg-white p-6 rounded-2xl border border-slate-200/80 shadow-sm flex flex-col justify-between">
                <div>
                    <p class="text-xs font-bold text-slate-500 uppercase tracking-wider">Total Produk</p>
                    <p class="text-3xl font-extrabold text-blue-950 mt-2">{{ $stats['products'] ?? 0 }}</p>
                </div>
                <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between">
                    <a href="{{ route('admin.inventory.index') }}" class="text-xs font-bold text-blue-900 hover:text-amber-600 transition">
                        Kelola produk &rarr;
                    </a>
                    @if(($stats['lowStock'] ?? 0) > 0)
                        <span class="text-[11px] font-bold text-rose-600 bg-rose-50 px-2 py-0.5 rounded-md">
                            {{ $stats['lowStock'] }} menipis
                        </span>
                    @endif
                </div>
            </div>

            <!-- Kategori -->
            <div class="bg-white p-6 rounded-2xl border border-slate-200/80 shadow-sm flex flex-col justify-between">
                <div>
                    <p class="text-xs font-bold text-slate-500 uppercase tracking-wider">Kategori</p>
                    <p class="text-3xl font-extrabold text-blue-950 mt-2">{{ $stats['categories'] ?? 0 }}</p>
                </div>
                <div class="mt-4 pt-3 border-t border-slate-100">
                    <a href="{{ route('admin.categories.index') }}" class="text-xs font-bold text-blue-900 hover:text-amber-600 transition">
                        Kelola kategori &rarr;
                    </a>
                </div>
            </div>

            <!-- Menunggu Pembayaran -->
            <div class="bg-amber-50/70 p-6 rounded-2xl border border-amber-200/80 shadow-sm flex flex-col justify-between">
                <div>
                    <p class="text-xs font-bold text-amber-800 uppercase tracking-wider">Menunggu Pembayaran</p>
                    <p class="text-3xl font-extrabold text-amber-900 mt-2">{{ $stats['pending'] ?? 0 }}</p>
                </div>
                <div class="mt-4 pt-3 border-t border-amber-200/60">
                    <a href="{{ route('admin.reports', ['status' => 'pending']) }}" class="text-xs font-bold text-amber-800 hover:underline">
                        Lihat transaksi &rarr;
                    </a>
                </div>
            </div>

            <!-- Pendapatan Dibayar -->
            <div class="bg-emerald-50/70 p-6 rounded-2xl border border-emerald-200/80 shadow-sm flex flex-col justify-between">
                <div>
                    <p class="text-xs font-bold text-emerald-800 uppercase tracking-wider">Pendapatan Dibayar</p>
                    <p class="text-2xl sm:text-3xl font-extrabold text-emerald-900 mt-2">
                        Rp {{ number_format($stats['revenue'] ?? 0, 0, ',', '.') }}
                    </p>
                </div>
                <div class="mt-4 pt-3 border-t border-emerald-200/60">
                    <span class="text-xs font-medium text-emerald-700">Dari transaksi lunas dan selesai</span>
                </div>
            </div>
        </div>

        <!-- Grafik Bulanan -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- Pendapatan per Bulan -->
            <div class="bg-white p-6 rounded-2xl border border-slate-200/80 shadow-sm flex flex-col justify-between">
                <div class="mb-6">
                    <h2 class="text-base font-extrabold text-blue-950">Pendapatan per Bulan</h2>
                    <p class="text-xs text-slate-500 mt-0.5">Pendapatan dari pesanan yang dibuat selama enam bulan terakhir.</p>
                </div>

                <div class="grid grid-cols-6 gap-3 items-end h-52 pt-6">
                    @foreach($monthlySales ?? [] as $item)
                        @php
                            $heightPercent = $maxMonthlyRevenue > 0 ? round(($item['revenue'] / $maxMonthlyRevenue) * 100) : 0;
                            $barHeight = $item['revenue'] > 0 ? max(12, $heightPercent) : 6;
                        @endphp
                        <div class="flex flex-col items-center h-full justify-end">
                            <span class="text-[11px] font-bold text-slate-600 mb-2 text-center">
                                Rp {{ number_format($item['revenue'], 0, ',', '.') }}
                            </span>
                            <div class="w-full max-w-[44px] bg-slate-100 rounded-xl h-36 flex items-end overflow-hidden p-1">
                                <div class="w-full rounded-lg transition-all duration-500 {{ $item['revenue'] > 0 ? 'bg-blue-950 border-t-2 border-amber-400' : 'bg-slate-200' }}"
                                     style="height: {{ $barHeight }}%">
                                </div>
                            </div>
                            <span class="text-[11px] font-semibold text-slate-500 mt-2.5">{{ $item['label'] }}</span>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Jumlah Transaksi per Status -->
            <div class="bg-white p-6 rounded-2xl border border-slate-200/80 shadow-sm">
                <div class="mb-6">
                    <h2 class="text-base font-extrabold text-blue-950">Jumlah Transaksi per Bulan</h2>
                    <p class="text-xs text-slate-500 mt-0.5">Jumlah pesanan bulanan berdasarkan status terakhir yang tercatat.</p>
                </div>

                <div class="space-y-4">
                    @foreach($monthlySales ?? [] as $item)
                        @php
                            $txPercent = $maxMonthlyTransactions > 0 ? round(($item['total'] / $maxMonthlyTransactions) * 100) : 0;
                        @endphp
                        <div>
                            <div class="flex items-center justify-between text-xs mb-1.5">
                                <span class="font-bold text-slate-700">{{ $item['label'] }}</span>
                                <span class="font-semibold text-slate-500">{{ $item['total'] }} transaksi</span>
                            </div>
                            <div class="w-full h-2.5 bg-slate-100 rounded-full overflow-hidden">
                                <div class="h-full bg-amber-400 rounded-full transition-all duration-500" style="width: {{ $txPercent }}%"></div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Transaksi Terbaru -->
        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
                <div>
                    <h2 class="text-base font-extrabold text-blue-950">Transaksi Terbaru</h2>
                    <p class="text-xs text-slate-500">5 pesanan terakhir yang masuk ke koperasi.</p>
                </div>
                <a href="{{ route('admin.reports') }}" class="text-xs font-bold text-blue-900 hover:text-amber-600 transition">
                    Semua Transaksi &rarr;
                </a>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-50 border-b border-slate-200 text-[11px] font-extrabold text-slate-500 uppercase tracking-wider">
                            <th class="py-3.5 px-6">Kode / ID</th>
                            <th class="py-3.5 px-6">Pembeli</th>
                            <th class="py-3.5 px-6">Total</th>
                            <th class="py-3.5 px-6">Status</th>
                            <th class="py-3.5 px-6 text-right">Waktu</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-sm">
                        @forelse($recentTransactions ?? [] as $trx)
                            <tr class="hover:bg-slate-50/70 transition">
                                <td class="py-3.5 px-6 font-bold text-blue-950">
                                    {{ $trx->transaction_code ?? '#' . $trx->id }}
                                </td>
                                <td class="py-3.5 px-6 text-slate-700 font-medium">
                                    {{ $trx->user->name ?? 'User' }}
                                </td>
                                <td class="py-3.5 px-6 font-extrabold text-slate-900">
                                    Rp {{ number_format($trx->total_price, 0, ',', '.') }}
                                </td>
                                <td class="py-3.5 px-6">
                                    @php $st = $trx->payment_status ?? 'pending'; @endphp
                                    @if(in_array($st, ['paid', 'completed', 'settlement']))
                                        <span class="px-2.5 py-1 bg-emerald-100 text-emerald-800 rounded-full text-xs font-bold">Lunas</span>
                                    @elseif($st === 'pending')
                                        <span class="px-2.5 py-1 bg-amber-100 text-amber-800 rounded-full text-xs font-bold">Pending</span>
                                    @else
                                        <span class="px-2.5 py-1 bg-rose-100 text-rose-800 rounded-full text-xs font-bold">{{ ucfirst($st) }}</span>
                                    @endif
                                </td>
                                <td class="py-3.5 px-6 text-right text-xs text-slate-500">
                                    {{ $trx->created_at->format('d M Y, H:i') }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-10 text-center text-sm text-slate-500">
                                    Belum ada data transaksi masuk.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</x-admin-layout>