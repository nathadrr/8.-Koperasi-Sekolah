<x-guest-layout>
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-12">

        <div class="mb-6">
            <h1 class="text-2xl sm:text-3xl font-extrabold text-blue-950">Keranjang Belanja</h1>
            <p class="text-sm text-slate-500 mt-1">Pilih metode pembayaran online (QRIS / Virtual Account) atau bayar tunai di koperasi.</p>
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

        <div id="midtrans-error" class="hidden mb-5 bg-rose-50 border border-rose-200 text-rose-800 px-4 py-3.5 rounded-2xl text-sm font-medium"></div>

        @if(count($cart) > 0)
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">

                <!-- Daftar Item Keranjang -->
                <div class="lg:col-span-8 space-y-3">
                    @foreach($cart as $id => $item)
                        <div class="bg-white p-4 sm:p-5 rounded-2xl border border-slate-200/80 shadow-sm flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                            <div class="flex items-center gap-3.5 min-w-0">
                                @if(!empty($item['image']))
                                    <img src="{{ $item['image'] }}" alt="{{ $item['name'] }}"
                                         class="w-16 h-16 rounded-xl object-cover border border-slate-200 shrink-0">
                                @else
                                    <div class="w-16 h-16 rounded-xl bg-slate-50 border border-slate-200/70 flex items-center justify-center text-slate-300 shrink-0">
                                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                                        </svg>
                                    </div>
                                @endif
                                <div class="min-w-0">
                                    <h3 class="text-sm font-bold text-slate-900 truncate">{{ $item['name'] }}</h3>
                                    <p class="text-xs font-semibold text-slate-500 mt-0.5">
                                        Rp {{ number_format($item['price'], 0, ',', '.') }} / unit
                                    </p>
                                    <p class="text-xs font-extrabold text-blue-950 mt-1 sm:hidden">
                                        Subtotal: Rp {{ number_format($item['price'] * $item['quantity'], 0, ',', '.') }}
                                    </p>
                                </div>
                            </div>

                            <!-- Kontrol Jumlah & Hapus -->
                            <div class="flex items-center justify-between sm:justify-end gap-3 pt-3 sm:pt-0 border-t sm:border-t-0 border-slate-100">
                                <div class="inline-flex items-center gap-1.5 bg-slate-50 border border-slate-200 rounded-xl p-1">
                                    <form action="{{ route('cart.update', $id) }}" method="POST" class="m-0">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="action" value="decrease">
                                        <button type="submit" class="w-7 h-7 rounded-lg bg-white border border-slate-200 font-bold text-xs text-slate-700 hover:bg-slate-100">-</button>
                                    </form>
                                    <span class="w-8 text-center text-xs font-extrabold text-blue-950">{{ $item['quantity'] }}</span>
                                    <form action="{{ route('cart.update', $id) }}" method="POST" class="m-0">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="action" value="increase">
                                        <button type="submit" class="w-7 h-7 rounded-lg bg-white border border-slate-200 font-bold text-xs text-slate-700 hover:bg-slate-100">+</button>
                                    </form>
                                </div>

                                <span class="hidden sm:inline-block text-sm font-extrabold text-blue-950 min-w-[100px] text-right">
                                    Rp {{ number_format($item['price'] * $item['quantity'], 0, ',', '.') }}
                                </span>

                                <form action="{{ route('cart.remove', $id) }}" method="POST" class="m-0">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="px-2.5 py-1.5 rounded-lg text-xs font-bold text-rose-600 hover:bg-rose-50 transition">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Ringkasan & Tombol Pembayaran -->
                <div class="lg:col-span-4">
                    <div class="bg-white p-6 rounded-2xl border border-slate-200/80 shadow-sm space-y-4">
                        <h2 class="text-base font-extrabold text-blue-950 border-b border-slate-100 pb-3">Ringkasan Belanja</h2>

                        <div class="space-y-2 text-sm">
                            <div class="flex justify-between text-slate-600">
                                <span>Total Item</span>
                                <span class="font-bold text-slate-900">{{ collect($cart)->sum('quantity') }} unit</span>
                            </div>
                            <div class="flex justify-between text-base font-extrabold text-blue-950 pt-2 border-t border-slate-100">
                                <span>Total Tagihan</span>
                                <span>Rp {{ number_format($total, 0, ',', '.') }}</span>
                            </div>
                        </div>

                        <!-- Opsi 1: Pop-Up Midtrans (QRIS / E-Wallet / VA) -->
                        <button type="button" id="pay-midtrans-btn"
                                class="w-full py-3.5 px-4 bg-blue-950 hover:bg-blue-900 text-white text-xs sm:text-sm font-extrabold rounded-xl transition shadow-sm border-b-2 border-amber-400">
                            Bayar Online (QRIS / Transfer)
                        </button>

                        <!-- Opsi 2: Bayar Tunai di Koperasi -->
                        <form action="{{ route('cart.checkout') }}" method="POST" class="m-0">
                            @csrf
                            <button type="submit"
                                    class="w-full py-3 px-4 bg-amber-400 hover:bg-amber-300 text-blue-950 text-xs sm:text-sm font-extrabold rounded-xl transition">
                                Pesan & Bayar Tunai di Koperasi
                            </button>
                        </form>

                        <a href="{{ route('explore') }}"
                           class="block w-full pt-1 text-center text-xs font-bold text-slate-600 hover:text-blue-950">
                            &larr; Lanjut Belanja
                        </a>
                    </div>
                </div>

            </div>
        @else
            <div class="bg-white rounded-3xl border border-slate-200/80 p-12 text-center shadow-sm">
                <h2 class="text-lg font-extrabold text-blue-950">Keranjang Belanja Kosong</h2>
                <p class="text-sm text-slate-500 mt-1 mb-6">Yuk pilih seragam, buku, atau alat tulis di katalog koperasi.</p>
                <a href="{{ route('explore') }}"
                   class="inline-block px-6 py-3 bg-blue-950 hover:bg-amber-400 text-white hover:text-blue-950 text-xs font-extrabold rounded-xl transition">
                    Jelajahi Katalog Barang
                </a>
            </div>
        @endif

    </div>

    <!-- Script Midtrans Snap Pop-Up -->
    @php
        $snapUrl = config('midtrans.is_production', env('MIDTRANS_IS_PRODUCTION', false))
            ? 'https://app.midtrans.com/snap/snap.js'
            : 'https://app.sandbox.midtrans.com/snap/snap.js';
        $clientKey = config('midtrans.client_key', env('MIDTRANS_CLIENT_KEY'));
    @endphp
    <script src="{{ $snapUrl }}" data-client-key="{{ $clientKey }}"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const payBtn = document.getElementById('pay-midtrans-btn');
            const errorBox = document.getElementById('midtrans-error');

            if (!payBtn) return;

            payBtn.addEventListener('click', async function () {
                errorBox.classList.add('hidden');
                payBtn.disabled = true;
                const originalText = payBtn.innerText;
                payBtn.innerText = 'Memuat Pop-Up Pembayaran...';

                try {
                    const response = await fetch("{{ route('midtrans.token') }}", {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                        }
                    });

                    const data = await response.json();

                    if (!response.ok || !data.snap_token) {
                        throw new Error(data.message || 'Gagal membuat token pembayaran Midtrans.');
                    }

                    window.snap.pay(data.snap_token, {
                        onSuccess: function () {
                            window.location.href = "{{ route('history.index') }}";
                        },
                        onPending: function () {
                            window.location.href = "{{ route('history.index') }}";
                        },
                        onError: function () {
                            window.location.href = "{{ route('history.index') }}";
                        },
                        onClose: function () {
                            // Jika pop-up ditutup sebelum selesai, pesanan sudah tercatat di Riwayat dan bisa dilanjutkan di sana
                            window.location.href = "{{ route('history.index') }}";
                        }
                    });
                } catch (err) {
                    errorBox.textContent = err.message;
                    errorBox.classList.remove('hidden');
                    payBtn.disabled = false;
                    payBtn.innerText = originalText;
                }
            });
        });
    </script>
</x-guest-layout>