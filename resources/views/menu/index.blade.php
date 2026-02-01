@extends('layouts.app')

@section('content')
    <main class="max-w-[1280px] mx-auto w-full flex flex-1 px-4 lg:px-20 py-8 gap-8">
        <!-- Side Navigation -->
        <aside class="hidden lg:flex flex-col w-64 shrink-0 gap-8">
            <div class="flex flex-col gap-4">
                <div>
                    <h1 class="text-lg font-bold">Categories</h1>
                    <p class="text-[#9a4c4c] dark:text-[#ccaaaa] text-xs">Choose your spicy level</p>
                </div>
                <nav class="flex flex-col gap-1">
                    <a class="flex items-center gap-3 px-4 py-3 rounded-xl font-semibold transition-all shadow-md shadow-primary/20 {{ request('category') ? 'hover:bg-white dark:hover:bg-[#3d2222] text-[#1b0d0d] dark:text-white' : 'bg-primary text-white' }}"
                        href="{{ request()->fullUrlWithQuery(['category' => null, 'page' => null]) }}">
                        <span class="material-symbols-outlined">category</span>
                        <span class="text-sm">All</span>
                    </a>

                    @foreach ($categories as $category)
                        <a class="flex items-center gap-3 px-4 py-3 rounded-xl font-medium transition-all {{ request('category') === $category->slug ? 'bg-primary text-white font-semibold shadow-md shadow-primary/20' : 'hover:bg-white dark:hover:bg-[#3d2222] text-[#1b0d0d] dark:text-white' }}"
                            href="{{ request()->fullUrlWithQuery(['category' => $category->slug, 'page' => null]) }}">
                            <span class="material-symbols-outlined">restaurant_menu</span>
                            <span class="text-sm">{{ $category->name }}</span>
                        </a>
                    @endforeach
                </nav>
            </div>
            <!-- Promo Card -->
            <div
                class="rounded-xl bg-gradient-to-br from-primary to-[#ff4d4d] p-5 text-white shadow-xl relative overflow-hidden">
                <div class="relative z-10">
                    <p class="text-xs font-bold uppercase tracking-widest opacity-80">Flash Deal</p>
                    <h3 class="text-xl font-extrabold mt-1">30% OFF</h3>
                    <p class="text-sm mt-1 mb-4">On all Spicy Bakso bowls today!</p>
                    <button
                        class="bg-white text-primary px-4 py-2 rounded-lg text-xs font-bold hover:bg-opacity-90 transition-colors">Order
                        Now</button>
                </div>
                <span
                    class="material-symbols-outlined absolute -right-4 -bottom-4 text-white/20 text-8xl">local_fire_department</span>
            </div>
        </aside>
        <!-- Main Content Area -->
        <div class="flex-1">
            <!-- Headline & Sort -->
            <div class="flex flex-col sm:flex-row sm:items-end justify-between mb-8 gap-4 px-2">
                <div>
                    <h1 class="text-3xl font-extrabold tracking-tight">{{ $activeCategory?->name ?? 'Our Menu' }}</h1>
                    <p class="text-[#9a4c4c] dark:text-[#ccaaaa] mt-1">Discover our authentic Indonesian meatball variations
                    </p>
                </div>
                <form method="GET" class="flex items-center gap-3">
                    @if (request('category'))
                        <input type="hidden" name="category" value="{{ request('category') }}" />
                    @endif

                    <label class="hidden sm:flex items-center min-w-48 h-10 max-w-64 relative">
                        <span class="material-symbols-outlined absolute left-3 text-[#9a4c4c]">search</span>
                        <input name="search"
                            class="form-input w-full rounded-xl border border-[#e7cfcf] dark:border-[#4d2d2d] bg-white dark:bg-[#3d2222] dark:text-white pl-10 text-sm focus:ring-2 focus:ring-primary/50"
                            placeholder="Search menu" value="{{ request('search') }}" />
                    </label>

                    <div class="flex flex-col min-w-44">
                        <label
                            class="text-[10px] uppercase font-bold text-[#9a4c4c] dark:text-[#ccaaaa] ml-1 mb-1 tracking-wider">Sort
                            By</label>
                        <select name="sort" onchange="this.form.submit()"
                            class="form-select bg-white dark:bg-[#3d2222] border-[#e7cfcf] dark:border-[#4d2d2d] rounded-xl text-sm py-2 px-3 focus:ring-primary focus:border-primary">
                            <option value="popularity" @selected(request('sort') === 'popularity' || !request('sort'))>Popularity</option>
                            <option value="price_asc" @selected(request('sort') === 'price_asc')>Price: Low to High</option>
                            <option value="price_desc" @selected(request('sort') === 'price_desc')>Price: High to Low</option>
                            <option value="newest" @selected(request('sort') === 'newest')>Newest First</option>
                        </select>
                    </div>
                </form>
            </div>
            <!-- Menu Grid -->
            <div class="grid grid-cols-2 md:grid-cols-2 xl:grid-cols-3 gap-4 md:gap-6">
                @forelse ($products as $product)
                    @php
                        $variant = $product->variants->sortBy('price')->first();
                        $image = $product->images->first()?->image;
                        $inStock = $variant && (int) $variant->stock > 0;
                    @endphp

                    <div
                        class="group bg-white dark:bg-[#2d1818] rounded-xl overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300 border border-[#f3e7e7] dark:border-[#3d2222]">
                        <a class="relative h-48 overflow-hidden block" href="{{ route('product.show', $product->slug) }}">
                            @if ($image)
                                <img class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500"
                                    alt="{{ $product->name }}" src="{{ asset('storage/'.$image) }}" />
                            @else
                                <div class="w-full h-full bg-gradient-to-br from-primary/10 to-secondary/10 flex items-center justify-center">
                                    <span class="material-symbols-outlined text-6xl text-primary/50">ramen_dining</span>
                                </div>
                            @endif

                            @if (!$inStock)
                                <div class="absolute top-3 left-3 bg-gray-900/80 text-white px-2 py-1 rounded-lg text-[10px] font-bold shadow-sm">
                                    SOLD OUT
                                </div>
                            @endif
                        </a>
                        <div class="p-5">
                            <div class="flex justify-between items-start mb-2 gap-3">
                                <a class="font-bold text-lg hover:text-primary transition-colors" href="{{ route('product.show', $product->slug) }}">
                                    {{ $product->name }}
                                </a>
                                <div class="flex text-yellow-500">
                                    <span class="material-symbols-outlined text-sm filled-icon">star</span>
                                    <span class="text-xs font-bold ml-1 text-[#1b0d0d] dark:text-white">4.8</span>
                                </div>
                            </div>
                            <p class="text-sm text-[#9a4c4c] dark:text-[#ccaaaa] line-clamp-2 mb-4">{{ $product->description }}</p>
                            <div class="flex items-center justify-between">
                                <span class="text-xl font-extrabold text-primary">Rp {{ number_format($variant?->price ?? 0, 0, ',', '.') }}</span>

                                @auth
                                    <form method="POST" action="{{ route('cart.add') }}">
                                        @csrf
                                        <input type="hidden" name="variant_id" value="{{ $variant?->id }}" />
                                        <input type="hidden" name="product_name" value="{{ $product->name }}" />
                                        <input type="hidden" name="price" value="{{ $variant?->price ?? 0 }}" />
                                        <input type="hidden" name="qty" value="1" />
                                        <button
                                            class="flex items-center gap-1 bg-primary text-white px-4 py-2 rounded-xl text-sm font-bold hover:brightness-110 active:scale-95 transition-all disabled:opacity-50 disabled:cursor-not-allowed"
                                            type="submit" @disabled(!$inStock)>
                                            <span class="material-symbols-outlined text-sm">add_shopping_cart</span>
                                            Add
                                        </button>
                                    </form>
                                @endauth

                                @guest
                                    <a href="{{ route('login') }}"
                                        class="flex items-center gap-1 bg-primary text-white px-4 py-2 rounded-xl text-sm font-bold hover:brightness-110 active:scale-95 transition-all">
                                        <span class="material-symbols-outlined text-sm">add_shopping_cart</span>
                                        Add
                                    </a>
                                @endguest
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full bg-white dark:bg-[#2d1818] rounded-xl p-8 border border-[#f3e7e7] dark:border-[#3d2222] text-center">
                        <p class="text-[#9a4c4c] dark:text-[#ccaaaa] font-medium">Tidak ada produk untuk filter ini.</p>
                        <a href="{{ route('menu.index') }}"
                            class="inline-flex mt-6 items-center justify-center h-11 px-6 rounded-xl bg-primary text-white font-bold shadow-lg shadow-primary/20 hover:bg-primary/90 transition-all">
                            Reset Filter
                        </a>
                    </div>
                @endforelse
            </div>
            <!-- Pagination/Load More -->
            @if ($products->hasPages())
                <div class="flex justify-center mt-12 pb-10 gap-3">
                    @if ($products->onFirstPage())
                        <span class="flex items-center gap-2 px-6 py-3 rounded-xl border-2 border-[#f3e7e7] dark:border-[#3d2222] text-[#9a4c4c] dark:text-[#ccaaaa] font-bold opacity-60 cursor-not-allowed">
                            <span class="material-symbols-outlined text-sm">chevron_left</span>
                            Previous
                        </span>
                    @else
                        <a href="{{ $products->previousPageUrl() }}"
                            class="flex items-center gap-2 px-6 py-3 rounded-xl border-2 border-primary text-primary font-bold hover:bg-primary hover:text-white transition-all">
                            <span class="material-symbols-outlined text-sm">chevron_left</span>
                            Previous
                        </a>
                    @endif

                    @if ($products->hasMorePages())
                        <a href="{{ $products->nextPageUrl() }}"
                            class="flex items-center gap-2 px-6 py-3 rounded-xl border-2 border-primary text-primary font-bold hover:bg-primary hover:text-white transition-all">
                            Next
                            <span class="material-symbols-outlined text-sm">chevron_right</span>
                        </a>
                    @else
                        <span class="flex items-center gap-2 px-6 py-3 rounded-xl border-2 border-[#f3e7e7] dark:border-[#3d2222] text-[#9a4c4c] dark:text-[#ccaaaa] font-bold opacity-60 cursor-not-allowed">
                            Next
                            <span class="material-symbols-outlined text-sm">chevron_right</span>
                        </span>
                    @endif
                </div>
            @endif
        </div>
    </main>
@endsection
