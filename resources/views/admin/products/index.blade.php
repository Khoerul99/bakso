@extends('layouts.admin-bakso')

@section('title', 'Admin Product Management')
@section('pageTitle', 'Product Management')

@section('content')
    <div class="space-y-6">
        @if (session('success'))
            <div class="bg-green-50 dark:bg-green-900/10 border border-green-200 dark:border-green-900/30 text-green-700 dark:text-green-200 rounded-2xl px-5 py-4">
                <p class="text-sm font-bold">{{ session('success') }}</p>
            </div>
        @endif
        @if (session('error'))
            <div class="bg-red-50 dark:bg-red-900/10 border border-red-200 dark:border-red-900/30 text-red-700 dark:text-red-200 rounded-2xl px-5 py-4">
                <p class="text-sm font-bold">{{ session('error') }}</p>
            </div>
        @endif

        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
            <form method="GET" action="{{ route('admin.products.index') }}" class="flex flex-col sm:flex-row gap-4 items-center flex-1">
                <div class="relative w-full sm:w-80 group">
                    <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-[#9a4c4c]">search</span>
                    <input
                        class="form-input w-full rounded-xl border-none bg-white dark:bg-[#3a2626] dark:text-white pl-10 text-sm focus:ring-2 focus:ring-primary/50 shadow-sm"
                        placeholder="Search products..." type="text" name="search" value="{{ request('search') }}" />
                </div>

                <select
                    class="form-select w-full sm:w-48 rounded-xl border-none bg-white dark:bg-[#3a2626] dark:text-white text-sm focus:ring-2 focus:ring-primary/50 shadow-sm"
                    name="category_id">
                    <option value="">All Categories</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" @selected((string) $category->id === (string) request('category_id'))>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>

                <button type="submit" class="hidden">Filter</button>
            </form>

            <a class="flex items-center justify-center gap-2 bg-primary text-white px-6 py-3 rounded-xl font-bold hover:bg-primary/90 transition-all shadow-lg shadow-primary/20"
                href="{{ route('admin.products.create') }}">
                <span class="material-symbols-outlined">add</span>
                <span>Add New Product</span>
            </a>
        </div>

        <div class="bg-white dark:bg-sidebar-dark rounded-2xl border border-[#f3e7e7] dark:border-[#3a2626] shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead class="bg-background-light dark:bg-[#2c1616]">
                        <tr>
                            <th class="px-6 py-4 text-xs font-bold text-[#9a4c4c] dark:text-gray-400 uppercase tracking-widest">Image</th>
                            <th class="px-6 py-4 text-xs font-bold text-[#9a4c4c] dark:text-gray-400 uppercase tracking-widest">Product Name</th>
                            <th class="px-6 py-4 text-xs font-bold text-[#9a4c4c] dark:text-gray-400 uppercase tracking-widest">Category</th>
                            <th class="px-6 py-4 text-xs font-bold text-[#9a4c4c] dark:text-gray-400 uppercase tracking-widest">Price</th>
                            <th class="px-6 py-4 text-xs font-bold text-[#9a4c4c] dark:text-gray-400 uppercase tracking-widest">Stock</th>
                            <th class="px-6 py-4 text-xs font-bold text-[#9a4c4c] dark:text-gray-400 uppercase tracking-widest">Status</th>
                            <th class="px-6 py-4 text-xs font-bold text-[#9a4c4c] dark:text-gray-400 uppercase tracking-widest text-right">Actions</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-[#f3e7e7] dark:divide-[#3a2626]">
                        @forelse ($products as $product)
                            @php
                                $firstImage = $product->images->first();
                                $imageUrl = $firstImage ? asset('storage/' . $firstImage->image) : null;
                                $minPrice = $product->variants->min('price');
                                $stockTotal = (int) $product->variants->sum('stock');
                                $isActive = $stockTotal > 0;
                            @endphp

                            <tr class="hover:bg-gray-50 dark:hover:bg-white/5 transition-colors {{ $isActive ? '' : 'opacity-75 bg-gray-50/50 dark:bg-white/5' }}">
                                <td class="px-6 py-4">
                                    @if ($imageUrl)
                                        <div class="w-14 h-14 rounded-xl bg-cover bg-center border border-[#f3e7e7] dark:border-[#3a2626] {{ $isActive ? '' : 'grayscale' }}"
                                            style="background-image: url('{{ $imageUrl }}')"></div>
                                    @else
                                        <div class="w-14 h-14 rounded-xl border border-[#f3e7e7] dark:border-[#3a2626] bg-gradient-to-br from-primary/10 to-orange-500/10 flex items-center justify-center {{ $isActive ? '' : 'grayscale' }}">
                                            <span class="material-symbols-outlined text-primary/60">image</span>
                                        </div>
                                    @endif
                                </td>

                                <td class="px-6 py-4">
                                    <span class="text-sm font-bold dark:text-white">{{ $product->name }}</span>
                                    <p class="text-[10px] text-[#9a4c4c] dark:text-gray-500 font-bold uppercase mt-1">SKU {{ substr(md5($product->id), 0, 8) }}</p>
                                </td>

                                <td class="px-6 py-4">
                                    <span class="px-3 py-1 rounded-lg text-[11px] font-bold bg-background-light dark:bg-[#2c1616] text-[#5a3a3a] dark:text-gray-300 uppercase">
                                        {{ $product->category->name ?? 'Uncategorized' }}
                                    </span>
                                </td>

                                <td class="px-6 py-4">
                                    <span class="text-sm font-black dark:text-white">
                                        {{ $minPrice !== null ? 'Rp ' . number_format($minPrice, 0, ',', '.') : '-' }}
                                    </span>
                                </td>

                                <td class="px-6 py-4 text-sm {{ $isActive ? 'text-[#5a3a3a] dark:text-gray-400 font-medium' : 'text-red-500 font-bold' }}">
                                    {{ $stockTotal }} units
                                </td>

                                <td class="px-6 py-4">
                                    @if ($isActive)
                                        <div class="flex items-center gap-1.5 text-green-500">
                                            <div class="w-1.5 h-1.5 rounded-full bg-green-500"></div>
                                            <span class="text-[10px] font-black uppercase">Active</span>
                                        </div>
                                    @else
                                        <div class="flex items-center gap-1.5 text-gray-400">
                                            <div class="w-1.5 h-1.5 rounded-full bg-gray-400"></div>
                                            <span class="text-[10px] font-black uppercase">Inactive</span>
                                        </div>
                                    @endif
                                </td>

                                <td class="px-6 py-4 text-right">
                                    <div class="flex items-center justify-end gap-2">
                                        <a class="p-2 hover:bg-blue-50 dark:hover:bg-blue-900/20 text-blue-600 rounded-lg transition-colors"
                                            title="Edit" href="{{ route('admin.products.edit', $product) }}">
                                            <span class="material-symbols-outlined text-xl">edit</span>
                                        </a>

                                        <form method="POST" action="{{ route('admin.products.destroy', $product) }}" class="inline"
                                            onsubmit="return confirm('Hapus produk ini?');">
                                            @csrf
                                            @method('DELETE')
                                            <button class="p-2 hover:bg-red-50 dark:hover:bg-red-900/20 text-red-600 rounded-lg transition-colors"
                                                title="Delete" type="submit">
                                                <span class="material-symbols-outlined text-xl">delete</span>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-6 py-10 text-center text-sm text-[#9a4c4c] dark:text-gray-500">
                                    No products found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="p-6 border-t border-[#f3e7e7] dark:border-[#3a2626] flex items-center justify-between">
                <p class="text-sm text-[#9a4c4c] dark:text-gray-500 font-medium">
                    @if ($products->total() > 0)
                        Showing <span class="font-bold">{{ $products->firstItem() }}</span> to <span class="font-bold">{{ $products->lastItem() }}</span> of <span class="font-bold">{{ $products->total() }}</span> products
                    @else
                        Showing <span class="font-bold">0</span> products
                    @endif
                </p>

                <div class="flex gap-2">
                    @php
                        $current = $products->currentPage();
                        $last = $products->lastPage();
                        $start = max(1, $current - 1);
                        $end = min($last, $current + 1);
                    @endphp

                    <a class="px-4 py-2 rounded-lg border border-[#f3e7e7] dark:border-[#3a2626] text-sm font-bold hover:bg-gray-50 dark:hover:bg-white/10 transition-colors {{ $products->onFirstPage() ? 'pointer-events-none opacity-50' : '' }}"
                        href="{{ $products->previousPageUrl() ?? '#' }}">Previous</a>

                    @for ($page = $start; $page <= $end; $page++)
                        <a class="px-4 py-2 rounded-lg {{ $page === $current ? 'bg-primary text-white text-sm font-bold shadow-lg shadow-primary/20' : 'border border-[#f3e7e7] dark:border-[#3a2626] text-sm font-bold hover:bg-gray-50 dark:hover:bg-white/10 transition-colors' }}"
                            href="{{ $products->url($page) }}">
                            {{ $page }}
                        </a>
                    @endfor

                    <a class="px-4 py-2 rounded-lg border border-[#f3e7e7] dark:border-[#3a2626] text-sm font-bold hover:bg-gray-50 dark:hover:bg-white/10 transition-colors {{ $products->hasMorePages() ? '' : 'pointer-events-none opacity-50' }}"
                        href="{{ $products->nextPageUrl() ?? '#' }}">Next</a>
                </div>
            </div>
        </div>
    </div>
@endsection