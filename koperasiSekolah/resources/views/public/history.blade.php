<x-guest-layout>
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-12">

        <div class="mb-6">
            <h1 class="text-2xl sm:text-3xl font-extrabold text-blue-950">Riwayat Belanja Saya</h1>
            <p class="text-sm text-slate-500 mt-1">Pantau status pesanan, bayar via QRIS/Transfer, atau tunjukkan kode transaksi di koperasi.</p>
        </div>

        @if(session('success'))
            <div class="mb-5 bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3.5 rounded-2xl text-sm font-medium">
                {{ session('success') }}
            </div>
        @endif
        @if(session('error'))
            <div class="mb-5 bg-rose-50 border border-rose-200 text-rose-800 px-4 py-3.5 rounded-2xl text-sm font-medium">
                {{ session('error') }}
            </div>
        @endif

        <div class="space-y-4">
            @forelse($transactions as $trx)
                <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-5 sm:p-6">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-4 border-b border-slate-100">
                        <div>
                            <span class="text-xs font-extrabold text-blue-950 bg-blue-50 px-3 py-1 rounded-lg">
                                {{ $trx->transaction_code ?? '#' . $trx->id }}
                            </span>
                            <p class="text-xs text-slate-400 mt-1.5">{{ $trx->created_at->format('d M Y, H:i') }} WIB</p>
                        </div>

                        <div>
                            @php $st = $trx->status ?? 'pending'; @endphp
                            @if(in_array($st, ['paid', 'completed']))
                                <span class="inline-block px-3.5 py-1 bg-emerald-100 text-emerald-800 rounded-full text-xs font-extrabold">
                                    Lunas / Selesai
                                </span>
                            @elseif($st === 'pending')
                                <span class="inline-block px-3.5 py-1 bg-amber-100 text-amber-900 rounded-full text-xs font-extrabold">
                                    Menunggu Pembayaran
                                </span>
                            @else
                                <span class="inline-block px-3.5 py-1 bg-rose-100 text-rose-800 rounded-full text-xs font-extrabold">
                                    Dibatalkan
                                </span>
                            @endif
                        </div>
                    </div>

                    <div class="py-4 space-y-2">
                        @foreach($trx->details as $detail)
                            @php
                                $itemPrice = $detail->unit_price ?? $detail->price ?? ($detail->product->price ?? 0);
                            @endphp
                            <div class="flex items-center justify-between text-xs sm:text-sm">
                                <span class="text-slate-700 font-medium">
                                    {{ $detail->product->name ?? 'Produk' }}
                                    <span class="text-slate-400 font-bold">({{ $detail->quantity }}x)</span>
                                </span>
                                <span class="font-bold text-slate-900">
                                    Rp {{ number_format($itemPrice * $detail->quantity, 0, ',', '.') }}
                                </span>
                            </div>
                        @endforeach
                    </div>

                    <div class="pt-4 border-t border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                        <div>
                            <span class="text-[11px] uppercase font-bold text-slate-400 block">Total Pembayaran</span>
                            <span class="text-base sm:text-lg font-extrabold text-blue-950">
                                Rp {{ number_format($trx->total_price, 0, ',', '.') }}
                            </span>
                        </div>

                        @if($st === 'pending')
                            <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2.5">
                                <button type="button"
                                        onclick="retryMidtrans('{{ route('midtrans.retry', $trx->id) }}', this)"
                                        class="px-4 py-2.5 bg-blue-950 hover:bg-blue-900 text-white text-xs font-extrabold rounded-xl transition shadow-sm border-b-2 border-amber-400">
                                    Bayar Online (QRIS)
                                </button>
                                <span class="text-xs font-semibold text-amber-800 bg-amber-50 border border-amber-200/80 px-3 py-2 rounded-xl text-center">
                                    Atau tunai di koperasi: <strong>{{ $trx->transaction_code ?? '#' . $trx->id }}</strong>
                                </span>
                            </div>
                        @endif
                    </div>
                </div>
            @empty
                <div class="bg-white rounded-3xl border border-slate-200/80 p-12 text-center shadow-sm">
                    <h2 class="text-lg font-extrabold text-blue-950">Belum Ada Riwayat Transaksi</h2>
                    <p class="text-sm text-slate-500 mt-1 mb-6">Pesanan yang kamu buat akan otomatis tercatat di halaman ini.</p>
                    <a href="{{ route('explore') }}"
                       class="inline-block px-6 py-3 bg-blue-950 hover:bg-amber-400 text-white hover:text-blue-950 text-xs font-extrabold rounded-xl transition">
                        Mulai Belanja
                    </a>
                </div>
            @endforelse
        </div>

        @if($transactions->hasPages())
            <div class="mt-8">
                {{ $transactions->links() }}
            </div>
        @endif

    </div>

    @php
        $snapUrl = config('midtrans.is_production', env('MIDTRANS_IS_PRODUCTION', false))
            ? 'https://app.midtrans.com/snap/snap.js'
            : 'https://app.sandbox.midtrans.com/snap/snap.js';
        $clientKey = config('midtrans.client_key', env('MIDTRANS_CLIENT_KEY'));
    @endphp
    <script src="{{ $snapUrl }}" data-client-key="{{ $clientKey }}"></script>
    <script>
        async function retryMidtrans(url, btn) {
            const originalText = btn.innerText;
            btn.disabled = true;
            btn.innerText = 'Memuat...';

            try {
                const res = await fetch(url, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    }
                });
                const data = await res.json();

                if (!res.ok || !data.snap_token) {
                    throw new Error(data.message || 'Gagal membuka pop-up pembayaran.');
                }

                window.snap.pay(data.snap_token, {
                    onSuccess: () => window.location.reload(),
                    onPending: () => window.location.reload(),
                    onError: () => window.location.reload(),
                    onClose: () => {
                        btn.disabled = false;
                        btn.innerText = originalText;
                    }
                });
            } catch (e) {
                alert(e.message);
                btn.disabled = false;
                btn.innerText = originalText;
            }
        }
    </script>
</x-guest-layout>