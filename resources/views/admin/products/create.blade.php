@extends('layouts.admin-bakso')

@section('title', 'Create New Product')
@section('pageTitle', 'Create New Product')

@section('breadcrumbs')
    <a class="hover:text-primary" href="{{ route('admin.products.index') }}">Menu Management</a>
    <span class="material-symbols-outlined text-xs">chevron_right</span>
    <a class="hover:text-primary" href="{{ route('admin.products.index') }}">Products</a>
@endsection

@section('content')
    <div class="max-w-4xl mx-auto">
        <div class="bg-white dark:bg-sidebar-dark rounded-2xl border border-[#f3e7e7] dark:border-[#3a2626] shadow-sm overflow-clip">
            <div class="p-8">
                @if ($errors->has('error'))
                    <div class="mb-6 bg-red-50 dark:bg-red-900/10 border border-red-200 dark:border-red-900/30 text-red-700 dark:text-red-200 rounded-2xl px-5 py-4">
                        <p class="text-sm font-bold">{{ $errors->first('error') }}</p>
                    </div>
                @endif

                <form action="{{ route('admin.products.store') }}" class="space-y-8" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="col-span-2">
                            <label class="block text-sm font-bold text-[#5a3a3a] dark:text-gray-300 mb-2">Product Name</label>
                            <input
                                class="w-full px-4 py-3 rounded-xl border-[#f3e7e7] dark:border-[#3a2626] bg-background-light dark:bg-[#2c1616] dark:text-white form-input-focus placeholder-[#9a4c4c]/40"
                                placeholder="e.g., Bakso Mercon Spesial" type="text" name="name" value="{{ old('name') }}" required />
                            @error('name')
                                <p class="mt-2 text-xs font-bold text-primary">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-bold text-[#5a3a3a] dark:text-gray-300 mb-2">Category</label>
                            <select
                                class="w-full px-4 py-3 rounded-xl border-[#f3e7e7] dark:border-[#3a2626] bg-background-light dark:bg-[#2c1616] dark:text-white form-input-focus"
                                name="category_id" required>
                                <option value="">Select Category</option>
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}" @selected((string) old('category_id') === (string) $category->id)>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('category_id')
                                <p class="mt-2 text-xs font-bold text-primary">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="col-span-2">
                            <label class="block text-sm font-bold text-[#5a3a3a] dark:text-gray-300 mb-2">Description</label>
                            <textarea
                                class="w-full px-4 py-3 rounded-xl border-[#f3e7e7] dark:border-[#3a2626] bg-background-light dark:bg-[#2c1616] dark:text-white form-input-focus placeholder-[#9a4c4c]/40"
                                placeholder="Tell customers about this delicious bakso..." rows="4" name="description" required>{{ old('description') }}</textarea>
                            @error('description')
                                <p class="mt-2 text-xs font-bold text-primary">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-bold text-[#5a3a3a] dark:text-gray-300 mb-2">Status</label>
                            <div class="flex items-center gap-4 h-[50px]">
                                <label class="inline-flex items-center cursor-pointer">
                                    <input checked class="sr-only peer" type="checkbox" />
                                    <div class="relative w-11 h-6 bg-gray-200 peer-focus:outline-none rounded-full peer dark:bg-[#3a2626] peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-primary"></div>
                                    <span class="ms-3 text-sm font-medium text-[#5a3a3a] dark:text-gray-300">Available</span>
                                </label>
                            </div>
                            <p class="text-[11px] text-[#9a4c4c] dark:text-gray-500 font-medium">Status dihitung dari stok (stok 0 = inactive).</p>
                        </div>
                    </div>

                    @php
                        $variants = old('variants');
                        if (!is_array($variants) || count($variants) === 0) {
                            $variants = [
                                [
                                    'color' => '',
                                    'size' => '',
                                    'price' => old('variants.0.price', ''),
                                    'stock' => old('variants.0.stock', ''),
                                ],
                            ];
                        }
                    @endphp

                    <div class="pt-2">
                        <div class="flex items-center justify-between mb-4">
                            <div>
                                <h3 class="text-lg font-black dark:text-white">Variant Configuration</h3>
                                <p class="text-[11px] text-[#9a4c4c] dark:text-gray-500 font-medium mt-1">Minimal 1 variant diperlukan.</p>
                            </div>
                            <button type="button" onclick="addVariant()"
                                class="px-4 py-2 rounded-xl border border-[#f3e7e7] dark:border-[#3a2626] text-[#5a3a3a] dark:text-gray-300 font-bold hover:bg-gray-50 dark:hover:bg-white/5 transition-all text-xs">
                                + Add Row
                            </button>
                        </div>

                        <div class="hidden md:grid md:grid-cols-12 gap-2 mb-2 px-2">
                            <div class="col-span-3 text-[11px] font-bold text-[#9a4c4c] dark:text-gray-500">Color</div>
                            <div class="col-span-3 text-[11px] font-bold text-[#9a4c4c] dark:text-gray-500">Size</div>
                            <div class="col-span-3 text-[11px] font-bold text-[#9a4c4c] dark:text-gray-500">Price (Rp)</div>
                            <div class="col-span-2 text-[11px] font-bold text-[#9a4c4c] dark:text-gray-500">Stock</div>
                            <div class="col-span-1 text-[11px] font-bold text-[#9a4c4c] dark:text-gray-500 text-center">Act</div>
                        </div>

                        <div id="variant-wrapper" class="space-y-3">
                            @foreach ($variants as $i => $v)
                                <div class="grid grid-cols-1 md:grid-cols-12 gap-3 p-4 rounded-2xl border border-[#f3e7e7] dark:border-[#3a2626] bg-background-light dark:bg-[#2c1616] variant-item">
                                    <div class="md:col-span-3">
                                        <label class="block md:hidden text-[11px] font-bold text-[#9a4c4c] dark:text-gray-500 mb-1">Color</label>
                                        <input name="variants[{{ $i }}][color]" value="{{ $v['color'] ?? '' }}"
                                            class="w-full px-4 py-3 rounded-xl border-[#f3e7e7] dark:border-[#3a2626] bg-white/70 dark:bg-[#1a0b0b] dark:text-white form-input-focus uppercase"
                                            placeholder="e.g. Spicy" />
                                    </div>
                                    <div class="md:col-span-3">
                                        <label class="block md:hidden text-[11px] font-bold text-[#9a4c4c] dark:text-gray-500 mb-1">Size</label>
                                        <input name="variants[{{ $i }}][size]" value="{{ $v['size'] ?? '' }}"
                                            class="w-full px-4 py-3 rounded-xl border-[#f3e7e7] dark:border-[#3a2626] bg-white/70 dark:bg-[#1a0b0b] dark:text-white form-input-focus uppercase"
                                            placeholder="e.g. Regular" />
                                    </div>
                                    <div class="md:col-span-3">
                                        <label class="block md:hidden text-[11px] font-bold text-[#9a4c4c] dark:text-gray-500 mb-1">Price (Rp)</label>
                                        <div class="relative">
                                            <span class="absolute left-4 top-1/2 -translate-y-1/2 text-[#9a4c4c] font-bold">Rp</span>
                                            <input name="variants[{{ $i }}][price]" value="{{ $v['price'] ?? '' }}"
                                                class="w-full pl-12 pr-4 py-3 rounded-xl border-[#f3e7e7] dark:border-[#3a2626] bg-white/70 dark:bg-[#1a0b0b] dark:text-white form-input-focus"
                                                placeholder="0" step="1" type="number" min="0" required />
                                        </div>
                                    </div>
                                    <div class="md:col-span-2">
                                        <label class="block md:hidden text-[11px] font-bold text-[#9a4c4c] dark:text-gray-500 mb-1">Stock</label>
                                        <input name="variants[{{ $i }}][stock]" value="{{ $v['stock'] ?? '' }}"
                                            class="w-full px-4 py-3 rounded-xl border-[#f3e7e7] dark:border-[#3a2626] bg-white/70 dark:bg-[#1a0b0b] dark:text-white form-input-focus"
                                            placeholder="0" step="1" type="number" min="0" required />
                                    </div>
                                    <div class="md:col-span-1 flex md:justify-center">
                                        <button type="button" onclick="removeVariant(this)"
                                            class="w-full md:w-auto px-4 py-3 rounded-xl bg-background-light dark:bg-[#3a2626] text-[#5a3a3a] dark:text-gray-300 font-bold hover:bg-primary hover:text-white transition-all">
                                            <span class="material-symbols-outlined text-base">close</span>
                                        </button>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        @error('variants')
                            <p class="mt-2 text-xs font-bold text-primary">{{ $message }}</p>
                        @enderror
                        @error('variants.*.price')
                            <p class="mt-2 text-xs font-bold text-primary">{{ $message }}</p>
                        @enderror
                        @error('variants.*.stock')
                            <p class="mt-2 text-xs font-bold text-primary">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-[#5a3a3a] dark:text-gray-300 mb-2">Product Images</label>
                        <div class="mt-2 flex justify-center px-6 pt-5 pb-6 border-2 border-[#f3e7e7] dark:border-[#3a2626] border-dashed rounded-2xl bg-background-light/50 dark:bg-[#2c1616]/30 hover:bg-primary/5 transition-colors group">
                            <div class="space-y-2 text-center">
                                <div class="mx-auto h-12 w-12 text-[#9a4c4c] group-hover:text-primary transition-colors">
                                    <span class="material-symbols-outlined text-5xl">cloud_upload</span>
                                </div>
                                <div class="flex text-sm text-[#5a3a3a] dark:text-gray-400 justify-center">
                                    <label class="relative cursor-pointer rounded-md font-bold text-primary hover:underline focus-within:outline-none" for="file-upload">
                                        <span>Upload files</span>
                                        <input class="sr-only" id="file-upload" name="images[]" type="file" multiple accept="image/jpeg,image/png,image/webp" />
                                    </label>
                                    <p class="pl-1">or drag and drop</p>
                                </div>
                                <p class="text-xs text-[#9a4c4c] dark:text-gray-500 font-medium">PNG, JPG, WebP up to 5MB</p>
                            </div>
                        </div>

                        <div id="imagePreview" class="mt-4 hidden">
                            <div class="flex items-center justify-between mb-3">
                                <p class="text-sm font-bold text-[#5a3a3a] dark:text-gray-300">Preview</p>
                                <button type="button" id="clearImages"
                                    class="text-xs font-bold text-[#9a4c4c] dark:text-gray-500 hover:text-primary transition-colors">
                                    Clear
                                </button>
                            </div>
                            <div id="imagePreviewGrid" class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-4"></div>
                        </div>

                        @error('images')
                            <p class="mt-2 text-xs font-bold text-primary">{{ $message }}</p>
                        @enderror
                        @error('images.*')
                            <p class="mt-2 text-xs font-bold text-primary">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex items-center justify-end gap-4 pt-6 border-t border-[#f3e7e7] dark:border-[#3a2626]">
                        <a class="px-6 py-3 rounded-xl border border-[#f3e7e7] dark:border-[#3a2626] text-[#5a3a3a] dark:text-gray-400 font-bold hover:bg-gray-50 dark:hover:bg-white/5 transition-all"
                            href="{{ route('admin.products.index') }}">
                            Cancel
                        </a>
                        <button class="px-8 py-3 rounded-xl bg-primary text-white font-bold shadow-lg shadow-primary/30 hover:scale-[1.02] active:scale-[0.98] transition-all" type="submit">
                            Save Product
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        (function () {
            const fileInput = document.getElementById('file-upload');
            const preview = document.getElementById('imagePreview');
            const grid = document.getElementById('imagePreviewGrid');
            const clearButton = document.getElementById('clearImages');

            if (!fileInput || !preview || !grid || !clearButton) return;

            function formatBytes(bytes) {
                if (!bytes && bytes !== 0) return '';
                const kb = bytes / 1024;
                if (kb < 1024) return kb.toFixed(0) + ' KB';
                return (kb / 1024).toFixed(1) + ' MB';
            }

            function render(files) {
                grid.innerHTML = '';

                if (!files || files.length === 0) {
                    preview.classList.add('hidden');
                    return;
                }

                preview.classList.remove('hidden');

                Array.from(files).forEach((file) => {
                    const card = document.createElement('div');
                    card.className = 'rounded-2xl border border-[#f3e7e7] dark:border-[#3a2626] bg-white dark:bg-[#2c1616] overflow-clip';

                    const thumb = document.createElement('div');
                    thumb.className = 'h-24 bg-background-light dark:bg-[#1a0b0b] border-b border-[#f3e7e7] dark:border-[#3a2626] flex items-center justify-center overflow-hidden';

                    const img = document.createElement('img');
                    img.alt = file.name;
                    img.className = 'w-full h-full object-cover';

                    const meta = document.createElement('div');
                    meta.className = 'p-3';
                    meta.innerHTML = `
                        <p class="text-[11px] font-bold text-[#5a3a3a] dark:text-gray-200 truncate">${file.name}</p>
                        <p class="text-[10px] text-[#9a4c4c] dark:text-gray-500 font-medium mt-1">${formatBytes(file.size)}</p>
                    `;

                    thumb.appendChild(img);
                    card.appendChild(thumb);
                    card.appendChild(meta);
                    grid.appendChild(card);

                    const reader = new FileReader();
                    reader.onload = (e) => {
                        img.src = e.target?.result;
                    };
                    reader.readAsDataURL(file);
                });
            }

            fileInput.addEventListener('change', function () {
                render(fileInput.files);
            });

            clearButton.addEventListener('click', function () {
                fileInput.value = '';
                render([]);
            });
        })();
    </script>

    <script>
        let variantIndex = {{ is_array($variants) ? count($variants) : 1 }};

        function addVariant() {
            const wrapper = document.getElementById('variant-wrapper');
            if (!wrapper) return;

            const html = `
                <div class="grid grid-cols-1 md:grid-cols-12 gap-3 p-4 rounded-2xl border border-[#f3e7e7] dark:border-[#3a2626] bg-background-light dark:bg-[#2c1616] variant-item">
                    <div class="md:col-span-3">
                        <label class="block md:hidden text-[11px] font-bold text-[#9a4c4c] dark:text-gray-500 mb-1">Color</label>
                        <input name="variants[${variantIndex}][color]" value="" class="w-full px-4 py-3 rounded-xl border-[#f3e7e7] dark:border-[#3a2626] bg-white/70 dark:bg-[#1a0b0b] dark:text-white form-input-focus uppercase" placeholder="e.g. Spicy" />
                    </div>
                    <div class="md:col-span-3">
                        <label class="block md:hidden text-[11px] font-bold text-[#9a4c4c] dark:text-gray-500 mb-1">Size</label>
                        <input name="variants[${variantIndex}][size]" value="" class="w-full px-4 py-3 rounded-xl border-[#f3e7e7] dark:border-[#3a2626] bg-white/70 dark:bg-[#1a0b0b] dark:text-white form-input-focus uppercase" placeholder="e.g. Regular" />
                    </div>
                    <div class="md:col-span-3">
                        <label class="block md:hidden text-[11px] font-bold text-[#9a4c4c] dark:text-gray-500 mb-1">Price (Rp)</label>
                        <div class="relative">
                            <span class="absolute left-4 top-1/2 -translate-y-1/2 text-[#9a4c4c] font-bold">Rp</span>
                            <input name="variants[${variantIndex}][price]" value="" class="w-full pl-12 pr-4 py-3 rounded-xl border-[#f3e7e7] dark:border-[#3a2626] bg-white/70 dark:bg-[#1a0b0b] dark:text-white form-input-focus" placeholder="0" step="1" type="number" min="0" required />
                        </div>
                    </div>
                    <div class="md:col-span-2">
                        <label class="block md:hidden text-[11px] font-bold text-[#9a4c4c] dark:text-gray-500 mb-1">Stock</label>
                        <input name="variants[${variantIndex}][stock]" value="" class="w-full px-4 py-3 rounded-xl border-[#f3e7e7] dark:border-[#3a2626] bg-white/70 dark:bg-[#1a0b0b] dark:text-white form-input-focus" placeholder="0" step="1" type="number" min="0" required />
                    </div>
                    <div class="md:col-span-1 flex md:justify-center">
                        <button type="button" onclick="removeVariant(this)" class="w-full md:w-auto px-4 py-3 rounded-xl bg-background-light dark:bg-[#3a2626] text-[#5a3a3a] dark:text-gray-300 font-bold hover:bg-primary hover:text-white transition-all">
                            <span class="material-symbols-outlined text-base">close</span>
                        </button>
                    </div>
                </div>
            `;

            wrapper.insertAdjacentHTML('beforeend', html);
            variantIndex++;
        }

        function removeVariant(btn) {
            const wrapper = document.getElementById('variant-wrapper');
            const item = btn?.closest('.variant-item');
            if (!wrapper || !item) return;

            const items = wrapper.querySelectorAll('.variant-item');
            if (items.length <= 1) {
                return;
            }

            item.remove();
        }
    </script>
@endsection
