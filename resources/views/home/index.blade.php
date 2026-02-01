@extends('layouts.app')

@section('content')
    <main class="flex-1">
        <!-- Hero Section -->
        <div class="max-w-[1200px] mx-auto px-4 md:px-10 py-10">
            <div class="flex flex-col gap-10 lg:flex-row items-center">
                <div class="flex flex-col gap-6 lg:w-1/2 order-1 lg:order-1">
                    <div class="inline-flex items-center gap-2 bg-primary/10 text-primary px-3 py-1 rounded-full w-fit">
                        <span class="material-symbols-outlined text-sm">local_fire_department</span>
                        <span class="text-xs font-bold uppercase tracking-wider">Most authentic in town</span>
                    </div>
                    <h1 class="text-[#1b0d0d] dark:text-white text-4xl font-black leading-tight tracking-tight md:text-6xl">
                        Authentic Indonesian <span class="text-primary text-gradient bg-clip-text">Bakso</span>,
                        Delivered to You.
                    </h1>
                    <p class="text-[#5a3a3a] dark:text-gray-400 text-lg font-medium leading-relaxed max-w-lg">
                        Experience the bold flavors of traditional Indonesian meatballs made with premium beef and
                        secret spices since 1995.
                    </p>
                    <div class="flex flex-col sm:flex-row gap-4">
                        <a href="{{ route('menu.index') }}"
                            class="flex-1 sm:flex-none min-w-[180px] inline-flex items-center justify-center rounded-xl h-14 px-8 bg-primary text-white text-lg font-bold shadow-xl shadow-primary/30 hover:scale-105 transition-transform">
                            Order Now
                        </a>
                        <a href="{{ route('menu.index') }}"
                            class="flex-1 sm:flex-none min-w-[180px] inline-flex items-center justify-center rounded-xl h-14 px-8 bg-white dark:bg-background-dark border-2 border-[#f3e7e7] dark:border-[#3a2626] text-[#1b0d0d] dark:text-white text-lg font-bold hover:bg-gray-50 transition-colors">
                            View Menu
                        </a>
                    </div>
                    <div class="flex items-center gap-4 pt-4 border-t border-[#f3e7e7] dark:border-[#3a2626]">
                        <div class="flex -space-x-3">
                            <div class="w-10 h-10 rounded-full border-2 border-white bg-cover" data-alt="User avatar 1"
                                style='background-image: url("https://lh3.googleusercontent.com/aida-public/AB6AXuAxvL8Pqh5Mhfwx07S6zBWK4AVKNbmGnbEjsu1IwdsawrRslD5Y0-YNL7DeUPRNGhlxN485vaS9FzG-YcoDmzetaozFOyOGdb2unl-Eg4kBsJZZLTX1yJtmJmEMi3zSUB2dFdVzG_Yq6MBIn5BwYV2HZ_vBuuU3d7UvZuFs_OsR53Vt14g4c-hg_gJ3zhm90XHKy23hSAd_V8PwJgMfyvBtN8bK2fjNJMvN4Ji-O3tEey170unW_TuQ3aIj_Nq3x-ZlmK1yHoWz7hc");'>
                            </div>
                            <div class="w-10 h-10 rounded-full border-2 border-white bg-cover" data-alt="User avatar 2"
                                style='background-image: url("https://lh3.googleusercontent.com/aida-public/AB6AXuAq6kb2b8er9rssUjG3pZacV_BolkqM7wlB7iovf0r_KqoucBZRyxzSBtEa2UldeB0r6-lBrwRBW21T45tc9FBiQR3vqkyPLB16YVlYXQOEp4j_AFBYbYcdrA5yBK1C1_ZCiDuzloycDdasM1rc7L5HawVdHiBB09SUyErt_OictmYA1Pv9Vfqz6_7isAyLXtTusY1yJmuVnscr5-C6bcIP1DI4vhLTxkSVijGgttQWq0_uy8JNnoVcnTSvvCNDD_Yoe9S-FZhlUlA");'>
                            </div>
                            <div class="w-10 h-10 rounded-full border-2 border-white bg-cover" data-alt="User avatar 3"
                                style='background-image: url("https://lh3.googleusercontent.com/aida-public/AB6AXuARbr3D-21LWoJRPLs_9Np6SLSCwj6-Y2UTjDo6_APoNgh2m4HYoLErIYZViiJ8Jkvh_rR9rmYVjlbRl6NqkTC2RPBKvQlATauh4ix0zgSssciiwLH65Wird3luNYWF1NNXKINLj_mgPE5fqq9WDKC432dD_unk9_aJMJN5nSpHtxBXRYlxz9uEZY-5YYlF8SG6X6MC85sv-CnI5_C-iqqPE3YVUCYfOSaVVJQwvM-Bh2M4owoTyM0DP8CuVRXqFba3SZMf_qcspaQ");'>
                            </div>
                        </div>
                        <p class="text-sm font-semibold text-[#1b0d0d] dark:text-gray-300"><span
                                class="text-primary">10k+</span> Happy Foodies</p>
                    </div>
                </div>
                <div class="w-full lg:w-1/2 order-2 lg:order-2">
                    <div class="relative">
                        <div class="absolute -inset-4 bg-primary/10 rounded-full blur-3xl opacity-50"></div>
                        <div class="w-full aspect-square bg-center bg-no-repeat bg-cover rounded-3xl shadow-2xl relative z-10"
                            data-alt="Delicious steaming bowl of Indonesian Bakso with noodles and greens"
                            style='background-image: url("https://lh3.googleusercontent.com/aida-public/AB6AXuBAC-BrbZFY0QT9gOacEmx7FQXs_7vVdiF4n2WeE-17rEJ6CZuwHUrOcJhQMKAlYPBFOIK2KzJJZBLqqgKISN4PdTVqY12g-MctFOrjV9YzE-yhvHgMXvwRGJQS6PcWnWMtn-Kt0mmESghQpbLNYqNdiqQVvrSwt0bZcBiHExrkq90Dbs6oKTNUXnIzb4pB_BIzwYbZbM6fBqBVl8PAmsoQb3gIhPfHUUPGxs-6JFBUauOvyFju0Zpa8f2ei_XOj2SWn6PA-C3RqPs");'>
                        </div>
                        <div
                            class="absolute -bottom-6 -left-6 bg-white dark:bg-background-dark p-4 rounded-2xl shadow-xl z-20 flex items-center gap-3 animate-bounce-slow">
                            <div class="bg-orange-100 p-2 rounded-lg">
                                <span class="material-symbols-outlined text-orange-600">star_rate</span>
                            </div>
                            <div>
                                <p class="text-xs text-gray-500 font-bold uppercase">Average Rating</p>
                                <p class="text-lg font-black dark:text-white">4.9 / 5.0</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Categories -->
        <div class="max-w-[1200px] mx-auto px-4 md:px-10 py-10">
            <div class="mb-6">
                <h2 class="text-3xl font-black tracking-tight text-[#1b0d0d] dark:text-white">Kategori Menu</h2>
                <p class="text-[#9a4c4c] dark:text-gray-400 mt-1">Jelajahi berbagai pilihan bakso kami</p>
            </div>
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
                <div class="group">
                    <a href="{{ route('menu.index') }}"
                        class="relative rounded-2xl overflow-hidden border-2 border-[#f3e7e7] dark:border-[#3a2626] hover:border-primary/50 transition-all aspect-square flex items-center justify-center bg-gradient-to-br from-primary/20 to-primary/5 dark:from-primary/10 dark:to-primary/5 hover:shadow-lg block">
                        <span class="material-symbols-outlined text-7xl text-primary group-hover:scale-110 transition-transform duration-300">category</span>
                    </a>
                    <p class="text-center font-bold text-[#1b0d0d] dark:text-white mt-3 text-sm">Semua</p>
                </div>

                @foreach ($categories as $category)
                    <div class="group">
                        <a href="{{ route('menu.index', ['category' => $category->slug]) }}"
                            class="relative rounded-2xl overflow-hidden border-2 border-[#f3e7e7] dark:border-[#3a2626] hover:border-primary/50 transition-all aspect-square hover:shadow-lg block">
                            @if($category->image)
                                <div class="absolute inset-0 bg-center bg-cover group-hover:scale-110 transition-transform duration-300"
                                    style="background-image: url('{{ asset('storage/' . $category->image) }}')"></div>
                            @else
                                <div class="absolute inset-0 bg-gradient-to-br from-primary/20 to-primary/5 flex items-center justify-center">
                                    <span class="material-symbols-outlined text-7xl text-primary/40">ramen_dining</span>
                                </div>
                            @endif
                        </a>
                        <p class="text-center font-bold text-[#1b0d0d] dark:text-white mt-3 text-sm line-clamp-2">{{ $category->name }}</p>
                    </div>
                @endforeach
            </div>
        </div>
        <!-- Featured Section -->
        <section class="max-w-[1200px] mx-auto px-4 md:px-10 py-10">
            <div class="flex justify-between items-end mb-8">
                <div>
                    <h2 class="text-[#1b0d0d] dark:text-white text-3xl font-black leading-tight tracking-tight">
                        Featured Menu</h2>
                    <p class="text-[#9a4c4c] font-medium">Our best-selling bowls this week</p>
                </div>
                <a class="text-primary font-bold text-sm flex items-center gap-1 group" href="{{ route('menu.index') }}">
                    See All
                    <span
                        class="material-symbols-outlined text-base transition-transform group-hover:translate-x-1">arrow_forward</span>
                </a>
            </div>
            <div class="grid grid-cols-2 sm:grid-cols-2 lg:grid-cols-3 gap-4 md:gap-8">
                @forelse ($products->getCollection()->take(6) as $product)
                    @php
                        $variant = $product->variants->sortBy('price')->first();
                        $image = $product->images->first()?->image;
                    @endphp

                    <div
                        class="group flex flex-col bg-white dark:bg-background-dark/50 rounded-2xl overflow-hidden border border-[#f3e7e7] dark:border-[#3a2626] hover:shadow-2xl transition-all duration-300">
                        <a class="relative overflow-hidden h-64 block" href="{{ route('product.show', $product->slug) }}">
                            @if ($image)
                                <div class="w-full h-full bg-center bg-no-repeat bg-cover group-hover:scale-110 transition-transform duration-500"
                                    style='background-image: url("{{ asset('storage/'.$image) }}");'>
                                </div>
                            @else
                                <div class="w-full h-full bg-gradient-to-br from-primary/10 to-secondary/10 flex items-center justify-center">
                                    <span class="material-symbols-outlined text-6xl text-primary/50">ramen_dining</span>
                                </div>
                            @endif
                        </a>
                        <div class="p-6">
                            <div class="flex justify-between items-start mb-2 gap-3">
                                <a class="text-[#1b0d0d] dark:text-white text-xl font-bold hover:text-primary transition-colors"
                                    href="{{ route('product.show', $product->slug) }}">
                                    {{ $product->name }}
                                </a>
                                <span class="text-primary font-black text-xl">
                                    Rp {{ number_format($variant?->price ?? 0) }}
                                </span>
                            </div>
                            <p class="text-[#9a4c4c] dark:text-gray-400 text-sm font-medium mb-4 line-clamp-2">
                                {{ $product->description }}
                            </p>
                            <div class="flex items-center justify-between mt-auto">
                                <div class="flex items-center gap-1 text-orange-500">
                                    <span class="material-symbols-outlined text-lg fill-1">star</span>
                                    <span class="text-[#1b0d0d] dark:text-white font-bold">4.8</span>
                                    <span class="text-gray-400 text-xs">(—)</span>
                                </div>

                                @auth
                                    <form method="POST" action="{{ route('cart.add') }}">
                                        @csrf
                                        <input type="hidden" name="variant_id" value="{{ $variant?->id }}">
                                        <input type="hidden" name="product_name" value="{{ $product->name }}">
                                        <input type="hidden" name="price" value="{{ $variant?->price ?? 0 }}">
                                        <input type="hidden" name="qty" value="1">
                                        <button
                                            class="bg-[#f3e7e7] dark:bg-[#3a2626] hover:bg-primary hover:text-white text-primary p-3 rounded-xl transition-all disabled:opacity-50 disabled:cursor-not-allowed"
                                            type="submit" @disabled(!$variant || (int) ($variant->stock ?? 0) <= 0)>
                                            <span class="material-symbols-outlined">add_shopping_cart</span>
                                        </button>
                                    </form>
                                @endauth

                                @guest
                                    <a href="{{ route('login') }}"
                                        class="bg-[#f3e7e7] dark:bg-[#3a2626] hover:bg-primary hover:text-white text-primary p-3 rounded-xl transition-all">
                                        <span class="material-symbols-outlined">add_shopping_cart</span>
                                    </a>
                                @endguest
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full bg-white dark:bg-background-dark/50 rounded-2xl p-10 border border-[#f3e7e7] dark:border-[#3a2626] text-center">
                        <p class="text-[#9a4c4c] dark:text-gray-400 font-medium">Belum ada produk.</p>
                        <a href="{{ route('admin.products.create') }}"
                            class="inline-flex mt-6 items-center justify-center h-11 px-6 rounded-xl bg-primary text-white font-bold shadow-lg shadow-primary/20 hover:bg-primary/90 transition-all">
                            Tambah Produk
                        </a>
                    </div>
                @endforelse
            </div>
        </section>
        <!-- Newsletter/CTA Section -->
        <div class="max-w-[1200px] mx-auto px-4 md:px-10 py-16">
            <div
                class="bg-primary rounded-[2.5rem] p-8 md:p-16 flex flex-col items-center text-center text-white relative overflow-hidden shadow-2xl shadow-primary/40">
                <div class="absolute top-0 right-0 p-10 opacity-10">
                    <span class="material-symbols-outlined text-[200px]">ramen_dining</span>
                </div>
                <h2 class="text-3xl md:text-5xl font-black mb-6 z-10">Hungry for some Bakso?</h2>
                <p class="text-white/80 text-lg mb-10 max-w-2xl z-10 font-medium">Join our secret club and get 20%
                    off your first order. We deliver hot bowls of goodness right to your porch!</p>
                <div class="flex flex-col sm:flex-row w-full max-w-md gap-4 z-10">
                    <input class="flex-1 rounded-xl border-none h-14 px-6 text-[#1b0d0d] focus:ring-4 focus:ring-white/30"
                        placeholder="Your email address" type="email" />
                    <button
                        class="bg-white text-primary px-8 h-14 rounded-xl font-bold hover:scale-105 transition-transform">Get
                        Coupon</button>
                </div>
            </div>
        </div>
    </main>
@endsection
