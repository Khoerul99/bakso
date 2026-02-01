@extends('layouts.app')

@section('title', 'Shopping Cart - Bakso Asri')

@section('content')
    @php
        $itemCount = collect($cart)->sum('qty');
        $subtotal = collect($cart)->sum(fn($i) => $i['price'] * $i['qty']);
    @endphp

    <main class="flex-1 max-w-[1200px] mx-auto w-full px-4 md:px-10 py-10">
        <div class="flex flex-col gap-4 mb-8">
            <a class="flex items-center text-primary text-sm font-bold gap-1 group" href="{{ route('menu.index') }}">
                <span class="material-symbols-outlined text-base">arrow_back</span>
                Continue Shopping
            </a>
            <h1 class="text-[#1b0d0d] dark:text-white text-3xl font-black">
                Shopping Cart
                <span class="text-[#9a4c4c] dark:text-gray-400 text-base font-semibold">({{ $itemCount }} item)</span>
            </h1>
        </div>

        @if (empty($cart) || $itemCount === 0)
            <div class="bg-white dark:bg-[#2d1a1a] rounded-2xl p-10 border border-[#f3e7e7] dark:border-[#3a2626] text-center">
                <p class="text-[#9a4c4c] dark:text-gray-400 font-medium">Keranjang Anda saat ini kosong.</p>
                <a href="{{ route('menu.index') }}"
                    class="inline-flex mt-8 items-center justify-center h-12 px-6 rounded-xl bg-primary text-white font-bold shadow-lg shadow-primary/20 hover:bg-primary/90 transition-all">
                    Lanjut Belanja
                </a>
            </div>
        @else
            <div class="flex flex-col lg:flex-row gap-8">
                <div class="flex-1 space-y-4">
                    @foreach ($cart as $item)
                        <div class="bg-white dark:bg-[#2d1a1a] rounded-2xl p-4 md:p-6 border border-[#f3e7e7] dark:border-[#3a2626] flex flex-col md:flex-row gap-6 shadow-sm">
                            <div class="w-full md:w-32 h-32 rounded-xl bg-center bg-cover flex-shrink-0 overflow-hidden bg-[#f3e7e7] dark:bg-[#3a2626]">
                                @if (!empty($item['image']))
                                    <img src="{{ asset('storage/' . $item['image']) }}" alt="{{ $item['product_name'] }}"
                                        class="w-full h-full object-cover">
                                @else
                                    <div class="w-full h-full flex items-center justify-center text-gray-400">
                                        <span class="material-symbols-outlined">image</span>
                                    </div>
                                @endif
                            </div>

                            <div class="flex-1 flex flex-col justify-between">
                                <div class="flex justify-between items-start gap-4">
                                    <div>
                                        <h3 class="text-lg font-bold text-[#1b0d0d] dark:text-white">{{ $item['product_name'] }}</h3>
                                        <div class="flex flex-wrap gap-2 mt-2">
                                            <span class="text-[10px] font-bold px-2 py-0.5 rounded-full bg-[#f3e7e7] text-[#9a4c4c] dark:bg-[#3a2626] dark:text-gray-300">
                                                Variant #{{ $item['variant_id'] }}
                                            </span>
                                        </div>
                                        <p class="text-sm font-semibold text-[#5a3a3a] dark:text-gray-400 mt-3">Rp {{ number_format($item['price']) }}</p>
                                    </div>

                                    <form action="{{ route('cart.remove', $item['variant_id']) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button class="text-gray-400 hover:text-primary transition-colors" type="submit" aria-label="Remove item">
                                            <span class="material-symbols-outlined">delete</span>
                                        </button>
                                    </form>
                                </div>

                                <div class="flex justify-between items-end mt-4">
                                    <form action="{{ route('cart.update') }}" method="POST"
                                        class="flex items-center gap-4 bg-gray-50 dark:bg-[#3a2626] rounded-xl px-3 py-1.5 border border-[#f3e7e7] dark:border-[#4a3636]">
                                        @csrf
                                        <input type="hidden" name="variant_id" value="{{ $item['variant_id'] }}">
                                        <button name="qty" value="{{ max(1, $item['qty'] - 1) }}"
                                            class="w-6 h-6 flex items-center justify-center text-gray-500 hover:text-primary" type="submit" aria-label="Decrease quantity">
                                            <span class="material-symbols-outlined text-sm">remove</span>
                                        </button>
                                        <span class="text-sm font-bold w-4 text-center">{{ $item['qty'] }}</span>
                                        <button name="qty" value="{{ $item['qty'] + 1 }}"
                                            class="w-6 h-6 flex items-center justify-center text-gray-500 hover:text-primary" type="submit" aria-label="Increase quantity">
                                            <span class="material-symbols-outlined text-sm">add</span>
                                        </button>
                                    </form>

                                    <div class="text-right">
                                        <span class="text-xl font-black text-primary">Rp {{ number_format($item['price'] * $item['qty']) }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="lg:w-96">
                    <div class="sticky top-24 space-y-6">
                        <div class="bg-white dark:bg-[#2d1a1a] rounded-2xl p-6 border border-[#f3e7e7] dark:border-[#3a2626] shadow-xl">
                            <h2 class="text-xl font-black mb-6">Order Summary</h2>

                            <div class="mb-6">
                                <label class="block text-xs font-bold text-[#9a4c4c] dark:text-gray-400 uppercase tracking-widest mb-2">Alamat Pengiriman</label>
                                <select id="addressSelector"
                                    class="w-full rounded-xl border border-[#f3e7e7] dark:border-[#3a2626] bg-[#f8f6f6] dark:bg-[#3a2626] text-sm focus:ring-primary focus:border-primary">
                                    <option value="">-- PILIH ALAMAT --</option>
                                    @foreach ($addresses as $addr)
                                        <option value="{{ $addr->id }}">
                                            {{ $addr->name }} ({{ $addr->city }})
                                        </option>
                                    @endforeach
                                </select>

                                <div class="mt-3 text-right">
                                    @php
                                        $routeAdd = auth()->user()->hasRole('admin')
                                            ? route('admin.addresses.create')
                                            : route('user.addresses.create');
                                    @endphp
                                    <a href="{{ $routeAdd }}" class="text-sm font-bold text-primary hover:text-red-700 transition-colors">+ Alamat Baru</a>
                                </div>
                            </div>

                            <div class="mb-6">
                                <label class="block text-xs font-bold text-[#9a4c4c] dark:text-gray-400 uppercase tracking-widest mb-2">Promo Code</label>
                                <div class="flex gap-2">
                                    <input class="flex-1 rounded-xl border-[#f3e7e7] dark:border-[#3a2626] bg-[#f8f6f6] dark:bg-[#3a2626] text-sm focus:ring-primary focus:border-primary" placeholder="Enter code" type="text" disabled />
                                    <button class="bg-primary/10 text-primary px-4 py-2 rounded-xl text-sm font-bold hover:bg-primary/20 transition-colors" type="button" disabled>
                                        Apply
                                    </button>
                                </div>
                                <p class="mt-2 text-xs text-gray-400">Promo code belum tersedia.</p>
                            </div>

                            <div class="space-y-4 pt-4 border-t border-[#f3e7e7] dark:border-[#3a2626]">
                                <div class="flex justify-between text-sm font-medium text-[#5a3a3a] dark:text-gray-400">
                                    <span>Items</span>
                                    <span class="text-[#1b0d0d] dark:text-white">{{ $itemCount }}</span>
                                </div>
                                <div class="flex justify-between text-sm font-medium text-[#5a3a3a] dark:text-gray-400">
                                    <span>Subtotal</span>
                                    <span class="text-[#1b0d0d] dark:text-white">Rp {{ number_format($subtotal) }}</span>
                                </div>
                                <div class="flex justify-between text-sm font-medium text-[#5a3a3a] dark:text-gray-400">
                                    <span>Delivery Fee</span>
                                    <span class="text-[#1b0d0d] dark:text-white text-xs italic">Dihitung saat checkout</span>
                                </div>
                                <div class="pt-4 border-t border-[#f3e7e7] dark:border-[#3a2626] flex justify-between items-center">
                                    <span class="text-lg font-black">Total</span>
                                    <span class="text-2xl font-black text-primary">Rp {{ number_format($subtotal) }}</span>
                                </div>
                            </div>

                            <button id="payButton" type="button"
                                class="w-full mt-8 bg-primary text-white py-4 rounded-xl font-extrabold text-lg shadow-xl shadow-primary/30 hover:scale-[1.02] transition-all flex items-center justify-center gap-2 disabled:opacity-50 disabled:cursor-not-allowed">
                                Proceed to Checkout
                                <span class="material-symbols-outlined">arrow_forward</span>
                            </button>

                            <div class="mt-6 flex flex-col items-center gap-3">
                                <div class="flex items-center gap-2 text-[10px] font-bold text-gray-400 uppercase">
                                    <span class="material-symbols-outlined text-sm">security</span>
                                    Secure Payment Guaranteed
                                </div>
                                <div class="flex gap-3 opacity-50 grayscale hover:grayscale-0 transition-all">
                                    <span class="material-symbols-outlined">credit_card</span>
                                    <span class="material-symbols-outlined">account_balance_wallet</span>
                                    <span class="material-symbols-outlined">payments</span>
                                </div>
                            </div>
                        </div>

                        <div class="bg-primary/5 dark:bg-primary/10 rounded-2xl p-4 border border-primary/10 flex gap-3">
                            <span class="material-symbols-outlined text-primary">info</span>
                            <div>
                                <p class="text-xs font-bold text-primary uppercase mb-1">Estimated Delivery</p>
                                <p class="text-sm font-medium text-[#5a3a3a] dark:text-gray-300">Your steaming hot Bakso will arrive in <span class="font-bold text-[#1b0d0d] dark:text-white">25-35 mins</span>.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endif
    </main>

    <button class="fixed bottom-6 right-6 w-12 h-12 bg-white dark:bg-[#3a2626] shadow-xl rounded-full flex items-center justify-center text-[#1b0d0d] dark:text-white border border-[#f3e7e7] dark:border-transparent z-50" onclick="document.documentElement.classList.toggle('dark')" type="button" aria-label="Toggle dark mode">
        <span class="material-symbols-outlined dark:hidden">dark_mode</span>
        <span class="material-symbols-outlined hidden dark:block">light_mode</span>
    </button>

    <script>
        document.getElementById('payButton')?.addEventListener('click', function(e) {
            e.preventDefault();
            const addressId = document.getElementById('addressSelector').value;

            if (!addressId) {
                alert('Mohon pilih alamat pengiriman terlebih dahulu!');
                return;
            }

            const btn = this;
            const originalText = btn.innerHTML;
            btn.innerHTML = `MEMPROSES...`;
            btn.disabled = true;
            btn.classList.add('opacity-75');

            fetch("{{ route('checkout.store') }}", {
                    method: "POST",
                    headers: {
                        "X-CSRF-TOKEN": "{{ csrf_token() }}",
                        "Content-Type": "application/json",
                        "Accept": "application/json"
                    },
                    body: JSON.stringify({
                        address_id: addressId
                    })
                })
                .then(async res => {
                    const data = await res.json();
                    if (!res.ok) throw new Error(data.error || 'Server Error');
                    return data;
                })
                .then(data => {
                    snap.pay(data.snap_token, {
                        onSuccess: function(result) {
                            window.location.href = '/';
                        },
                        onPending: function(result) {
                            alert("Menunggu pembayaran...");
                            location.reload();
                        },
                        onError: function(result) {
                            alert("Pembayaran gagal!");
                            resetButton();
                        },
                        onClose: function() {
                            resetButton();
                        }
                    });
                })
                .catch(err => {
                    alert(err.message);
                    resetButton();
                });

            function resetButton() {
                btn.innerHTML = originalText;
                btn.disabled = false;
                btn.classList.remove('opacity-75');
            }
        });
    </script>
@endsection
