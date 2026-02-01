@extends('layouts.app')

@section('content')
    <main class="flex-1">
        <!-- Breadcrumb -->
        <nav class="max-w-[1200px] mx-auto px-4 md:px-10 py-6 flex items-center gap-2 text-sm text-[#9a4c4c] dark:text-gray-400">
            <a class="hover:text-primary transition-colors" href="{{ route('home') }}">Home</a>
            <span class="material-symbols-outlined text-xs">chevron_right</span>
            <a class="hover:text-primary transition-colors" href="{{ route('menu.index', ['category' => $product->category->slug]) }}">{{ $product->category->name }}</a>
            <span class="material-symbols-outlined text-xs">chevron_right</span>
            <span class="font-bold text-[#1b0d0d] dark:text-white">{{ $product->name }}</span>
        </nav>

        <div class="max-w-[1200px] mx-auto px-4 md:px-10 pb-16">
            <div class="flex flex-col lg:flex-row gap-12">
                <!-- Product Gallery (Left) -->
                <div class="lg:w-1/2 space-y-4">
                    <div class="aspect-square bg-white dark:bg-[#3a2626] rounded-3xl overflow-hidden shadow-sm border border-[#f3e7e7] dark:border-[#3a2626]">
                        <div id="mainImage" class="w-full h-full bg-center bg-no-repeat bg-cover"
                            style='background-image: url("{{ asset('storage/' . ($product->images->first()?->image ?? '')) }}");'></div>
                    </div>
                    <div class="flex gap-4 overflow-x-auto no-scrollbar py-2">
                        @foreach ($product->images as $image)
                            <div class="w-24 h-24 shrink-0 rounded-2xl border-2 bg-center bg-cover cursor-pointer transition-all {{ $loop->first ? 'border-primary' : 'border-[#f3e7e7] dark:border-[#3a2626] opacity-60 hover:opacity-100' }}"
                                style='background-image: url("{{ asset('storage/' . $image->image) }}")'
                                onclick="document.getElementById('mainImage').style.backgroundImage = 'url({{ asset('storage/' . $image->image) }})'; document.querySelectorAll('.product-thumb').forEach(el => el.classList.remove('border-primary', '!opacity-100')); this.classList.add('border-primary', '!opacity-100');"
                                class="product-thumb {{ $loop->first ? 'border-primary !opacity-100' : '' }}">
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- Product Info (Right) -->
                <div class="lg:w-1/2 flex flex-col">
                    <div class="mb-2 inline-flex items-center gap-2 bg-primary/10 text-primary px-3 py-1 rounded-full w-fit">
                        <span class="material-symbols-outlined text-sm">local_fire_department</span>
                        <span class="text-[10px] font-bold uppercase tracking-wider">Best Seller</span>
                    </div>
                    <h1 class="text-[#1b0d0d] dark:text-white text-4xl md:text-5xl font-black mb-4">{{ $product->name }}</h1>
                    <div class="flex items-center gap-6 mb-6">
                        <div class="flex items-center gap-1 text-orange-500">
                            <span class="material-symbols-outlined fill-1">star</span>
                            <span class="text-[#1b0d0d] dark:text-white font-bold text-lg">4.8</span>
                        </div>
                        <div class="h-4 w-px bg-[#f3e7e7] dark:border-[#3a2626]"></div>
                        <a class="text-[#9a4c4c] dark:text-gray-400 text-sm font-semibold hover:text-primary" href="#">248 Reviews</a>
                    </div>

                    @php
                        $minPrice = $product->variants->min('price');
                    @endphp
                    <div id="priceDisplay" class="text-3xl font-black text-primary mb-6">Rp {{ number_format($minPrice, 0, ',', '.') }}</div>
                    <p class="text-[#5a3a3a] dark:text-gray-400 leading-relaxed mb-8">
                        {{ $product->description }}
                    </p>

                    <form method="POST" action="{{ route('cart.add') }}" class="space-y-8 mb-10">
                        @csrf
                        <input type="hidden" name="product_name" value="{{ $product->name }}">
                        <input type="hidden" id="selectedPrice" name="price" value="{{ $minPrice }}">

                        <!-- Variant Selection -->
                        <div>
                            <h3 class="text-sm font-black uppercase tracking-widest text-[#1b0d0d] dark:text-white mb-4">Pilih Variant</h3>
                            <div class="flex flex-wrap gap-3">
                                @foreach ($product->variants as $variant)
                                    <label class="cursor-pointer">
                                        <input type="radio" name="variant_id" value="{{ $variant->id }}"
                                            data-price="{{ $variant->price }}"
                                            onchange="document.getElementById('selectedPrice').value = this.getAttribute('data-price'); document.getElementById('priceDisplay').innerText = 'Rp ' + Number(this.getAttribute('data-price')).toLocaleString('id-ID');"
                                            class="peer hidden" {{ $loop->first ? 'checked' : '' }} />
                                        <div class="px-6 py-2 rounded-xl border-2 border-[#f3e7e7] dark:border-[#3a2626] peer-checked:border-primary peer-checked:bg-primary peer-checked:text-white text-sm font-bold transition-all text-[#1b0d0d] dark:text-white">
                                            {{ $variant->color ?? 'Default' }} {{ $variant->size ?? '' }}
                                            @if ((int)$variant->stock <= 0)
                                                <span class="text-xs block">Habis</span>
                                            @endif
                                        </div>
                                    </label>
                                @endforeach
                            </div>
                        </div>

                        <!-- Quantity & Add to Cart -->
                        <div class="flex flex-col sm:flex-row gap-4 mt-auto">
                            <div class="flex items-center justify-between border-2 border-[#f3e7e7] dark:border-[#3a2626] rounded-xl px-4 py-3 min-w-[140px]">
                                <button type="button" class="text-primary hover:scale-125 transition-transform" onclick="document.querySelector('input[name=qty]').stepDown()">
                                    <span class="material-symbols-outlined">remove</span>
                                </button>
                                <input type="number" name="qty" value="1" min="1" class="w-12 text-center border-none focus:ring-0 font-bold text-lg bg-transparent text-[#1b0d0d] dark:text-white" />
                                <button type="button" class="text-primary hover:scale-125 transition-transform" onclick="document.querySelector('input[name=qty]').stepUp()">
                                    <span class="material-symbols-outlined">add</span>
                                </button>
                            </div>
                            <button type="submit" class="flex-1 bg-primary text-white text-lg font-bold py-4 px-8 rounded-xl shadow-xl shadow-primary/30 hover:scale-[1.02] transition-transform flex items-center justify-center gap-3">
                                <span class="material-symbols-outlined">shopping_bag</span>
                                Add to Cart
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Related Products Section -->
        <section class="bg-white dark:bg-[#1b0d0d] py-16 mt-8">
            <div class="max-w-[1200px] mx-auto px-4 md:px-10">
                <div class="flex justify-between items-end mb-8">
                    <div>
                        <h2 class="text-[#1b0d0d] dark:text-white text-3xl font-black leading-tight tracking-tight">You might also like</h2>
                        <p class="text-[#9a4c4c] font-medium">Complete your feast with these favorites</p>
                    </div>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                    @php
                        $relatedProducts = \App\Models\Product::where('category_id', $product->category_id)
                            ->where('id', '!=', $product->id)
                            ->with(['images', 'variants'])
                            ->take(4)
                            ->get();
                    @endphp

                    @forelse ($relatedProducts as $related)
                        @php
                            $relatedVariant = $related->variants->sortBy('price')->first();
                            $relatedImage = $related->images->first()?->image;
                        @endphp

                        <div class="group bg-background-light dark:bg-background-dark/50 rounded-2xl overflow-hidden border border-[#f3e7e7] dark:border-[#3a2626] hover:shadow-xl transition-all">
                            <a href="{{ route('product.show', $related->slug) }}" class="relative overflow-hidden h-48 block group-hover:scale-110 transition-transform duration-500">
                                @if ($relatedImage)
                                    <div class="w-full h-full bg-center bg-no-repeat bg-cover"
                                        style='background-image: url("{{ asset('storage/' . $relatedImage) }}");'></div>
                                @else
                                    <div class="w-full h-full bg-gradient-to-br from-primary/10 to-secondary/10 flex items-center justify-center">
                                        <span class="material-symbols-outlined text-6xl text-primary/50">ramen_dining</span>
                                    </div>
                                @endif
                            </a>
                            <div class="p-5">
                                <a href="{{ route('product.show', $related->slug) }}" class="text-[#1b0d0d] dark:text-white font-bold mb-1 hover:text-primary transition-colors block">{{ $related->name }}</a>
                                <p class="text-[#9a4c4c] dark:text-gray-400 text-xs mb-3">{{ Str::limit($related->description, 50) }}</p>
                                <div class="flex justify-between items-center">
                                    <span class="text-primary font-black">Rp {{ number_format($relatedVariant?->price ?? 0, 0, ',', '.') }}</span>
                                    @auth
                                        <form method="POST" action="{{ route('cart.add') }}" class="inline">
                                            @csrf
                                            <input type="hidden" name="variant_id" value="{{ $relatedVariant?->id }}" />
                                            <input type="hidden" name="product_name" value="{{ $related->name }}" />
                                            <input type="hidden" name="price" value="{{ $relatedVariant?->price ?? 0 }}" />
                                            <input type="hidden" name="qty" value="1" />
                                            <button type="submit" class="p-2 bg-white dark:bg-[#3a2626] text-primary rounded-lg shadow-sm border border-[#f3e7e7] dark:border-transparent hover:bg-primary hover:text-white transition-colors" @disabled(!$relatedVariant || (int)$relatedVariant->stock <= 0)>
                                                <span class="material-symbols-outlined text-xl">add</span>
                                            </button>
                                        </form>
                                    @endauth
                                    @guest
                                        <a href="{{ route('login') }}" class="p-2 bg-white dark:bg-[#3a2626] text-primary rounded-lg shadow-sm border border-[#f3e7e7] dark:border-transparent hover:bg-primary hover:text-white transition-colors">
                                            <span class="material-symbols-outlined text-xl">add</span>
                                        </a>
                                    @endguest
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="col-span-full text-center py-8">
                            <p class="text-[#9a4c4c] dark:text-gray-400 font-medium">No related products found.</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </section>
    </main>
@endsection
