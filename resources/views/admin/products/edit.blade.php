@extends('layouts.admin-bakso')

@section('title', 'Edit Product')
@section('pageTitle', 'Edit Product')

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

                <div class="mb-8 flex items-center gap-4">
                    <a class="p-2 bg-white dark:bg-sidebar-dark rounded-xl border border-[#f3e7e7] dark:border-[#3a2626] text-[#5a3a3a] dark:text-gray-400 hover:text-primary transition-colors"
                        href="{{ route('admin.products.index') }}">
                        <span class="material-symbols-outlined">arrow_back</span>
                    </a>
                    <div>
                        <h2 class="text-2xl font-black dark:text-white">Product Information</h2>
                        <p class="text-[#9a4c4c] dark:text-gray-500 text-sm">Update details, images, and variants.</p>
                    </div>
                </div>

                <form action="{{ route('admin.products.update', $product) }}" class="space-y-8" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="col-span-2">
                            <label class="block text-sm font-bold text-[#5a3a3a] dark:text-gray-300 mb-2">Product Name</label>
                            <input
                                class="w-full px-4 py-3 rounded-xl border-[#f3e7e7] dark:border-[#3a2626] bg-background-light dark:bg-[#2c1616] dark:text-white form-input-focus placeholder-[#9a4c4c]/40"
                                placeholder="e.g., Bakso Mercon Spesial" type="text" name="name" value="{{ old('name', $product->name) }}" required />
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
                                    <option value="{{ $category->id }}" @selected((string) old('category_id', $product->category_id) === (string) $category->id)>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('category_id')
                                <p class="mt-2 text-xs font-bold text-primary">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="md:col-span-2">
                            <label class="block text-sm font-bold text-[#5a3a3a] dark:text-gray-300 mb-2">Description</label>
                            <textarea
                                class="w-full px-4 py-3 rounded-xl border-[#f3e7e7] dark:border-[#3a2626] bg-background-light dark:bg-[#2c1616] dark:text-white form-input-focus placeholder-[#9a4c4c]/40"
                                placeholder="Tell customers about this delicious bakso..." rows="4" name="description" required>{{ old('description', $product->description) }}</textarea>
                            @error('description')
                                <p class="mt-2 text-xs font-bold text-primary">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div>
                        <div class="flex items-center justify-between mb-2">
                            <label class="block text-sm font-bold text-[#5a3a3a] dark:text-gray-300">Existing Images</label>
                            <p class="text-[11px] text-[#9a4c4c] dark:text-gray-500 font-medium">Check images to delete.</p>
                        </div>

                        @if ($product->images->count() > 0)
                            <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-4">
                                @foreach ($product->images as $img)
                                    <label class="rounded-2xl border border-[#f3e7e7] dark:border-[#3a2626] bg-white dark:bg-[#2c1616] overflow-clip cursor-pointer group">
                                        <div class="h-24 bg-background-light dark:bg-[#1a0b0b] border-b border-[#f3e7e7] dark:border-[#3a2626] overflow-hidden relative">
                                            <img alt="Product image" class="w-full h-full object-cover" src="{{ asset('storage/'.$img->image) }}" />
                                            <div class="absolute inset-0 bg-black/50 opacity-0 group-hover:opacity-100 transition-opacity"></div>
                                        </div>
                                        <div class="p-3 flex items-center justify-between gap-2">
                                            <div>
                                                <p class="text-[11px] font-bold text-[#5a3a3a] dark:text-gray-200">Delete</p>
                                                <p class="text-[10px] text-[#9a4c4c] dark:text-gray-500 font-medium">Mark this image</p>
                                            </div>
                                            <input type="checkbox" name="delete_images[]" value="{{ $img->id }}"
                                                class="w-5 h-5 accent-[#ec1313]" @checked(in_array((string) $img->id, (array) old('delete_images', []), true)) />
                                        </div>
                                    </label>
                                @endforeach
                            </div>
                        @else
                            <div class="rounded-2xl border border-[#f3e7e7] dark:border-[#3a2626] bg-background-light/50 dark:bg-[#2c1616]/30 px-5 py-4">
                                <p class="text-sm font-bold text-[#5a3a3a] dark:text-gray-300">No existing images</p>
                                <p class="text-[11px] text-[#9a4c4c] dark:text-gray-500 font-medium mt-1">You can upload new images below.</p>
                            </div>
                        @endif

                        @error('delete_images')
                            <p class="mt-2 text-xs font-bold text-primary">{{ $message }}</p>
                        @enderror
                        @error('delete_images.*')
                            <p class="mt-2 text-xs font-bold text-primary">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-[#5a3a3a] dark:text-gray-300 mb-2">Upload New Images</label>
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
                                <p class="text-sm font-bold text-[#5a3a3a] dark:text-gray-300">New Images Preview</p>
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

                    <div class="pt-8 border-t border-[#f3e7e7] dark:border-[#3a2626]">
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
                            <div class="col-span-3 text-[11px] font-bold text-[#9a4c4c] dark:text-gray-500">Price</div>
                            <div class="col-span-2 text-[11px] font-bold text-[#9a4c4c] dark:text-gray-500">Stock</div>
                            <div class="col-span-1 text-[11px] font-bold text-[#9a4c4c] dark:text-gray-500 text-center">Act</div>
                        </div>

                        <div id="variant-wrapper" class="space-y-3">
                            @foreach ($product->variants as $i => $v)
                                <div class="grid grid-cols-1 md:grid-cols-12 gap-3 p-4 rounded-2xl border border-[#f3e7e7] dark:border-[#3a2626] bg-background-light dark:bg-[#2c1616] variant-item">
                                    <div class="md:col-span-3">
                                        <label class="block md:hidden text-[11px] font-bold text-[#9a4c4c] dark:text-gray-500 mb-1">Color</label>
                                        <input name="variants[{{ $i }}][color]" value="{{ old('variants.'.$i.'.color', $v->color) }}"
                                            class="w-full px-4 py-3 rounded-xl border-[#f3e7e7] dark:border-[#3a2626] bg-white/70 dark:bg-[#1a0b0b] dark:text-white form-input-focus uppercase"
                                            placeholder="e.g. Spicy" />
                                    </div>
                                    <div class="md:col-span-3">
                                        <label class="block md:hidden text-[11px] font-bold text-[#9a4c4c] dark:text-gray-500 mb-1">Size</label>
                                        <input name="variants[{{ $i }}][size]" value="{{ old('variants.'.$i.'.size', $v->size) }}"
                                            class="w-full px-4 py-3 rounded-xl border-[#f3e7e7] dark:border-[#3a2626] bg-white/70 dark:bg-[#1a0b0b] dark:text-white form-input-focus uppercase"
                                            placeholder="e.g. Regular" />
                                    </div>
                                    <div class="md:col-span-3">
                                        <label class="block md:hidden text-[11px] font-bold text-[#9a4c4c] dark:text-gray-500 mb-1">Price</label>
                                        <input name="variants[{{ $i }}][price]" value="{{ old('variants.'.$i.'.price', $v->price) }}"
                                            class="w-full px-4 py-3 rounded-xl border-[#f3e7e7] dark:border-[#3a2626] bg-white/70 dark:bg-[#1a0b0b] dark:text-white form-input-focus"
                                            placeholder="0" step="1" type="number" min="0" />
                                    </div>
                                    <div class="md:col-span-2">
                                        <label class="block md:hidden text-[11px] font-bold text-[#9a4c4c] dark:text-gray-500 mb-1">Stock</label>
                                        <input name="variants[{{ $i }}][stock]" value="{{ old('variants.'.$i.'.stock', $v->stock) }}"
                                            class="w-full px-4 py-3 rounded-xl border-[#f3e7e7] dark:border-[#3a2626] bg-white/70 dark:bg-[#1a0b0b] dark:text-white form-input-focus"
                                            placeholder="0" step="1" type="number" min="0" />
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

                    <div class="flex items-center justify-end gap-4 pt-6 border-t border-[#f3e7e7] dark:border-[#3a2626]">
                        <a class="px-6 py-3 rounded-xl border border-[#f3e7e7] dark:border-[#3a2626] text-[#5a3a3a] dark:text-gray-400 font-bold hover:bg-gray-50 dark:hover:bg-white/5 transition-all"
                            href="{{ route('admin.products.index') }}">
                            Cancel
                        </a>
                        <button class="px-8 py-3 rounded-xl bg-primary text-white font-bold shadow-lg shadow-primary/30 hover:scale-[1.02] active:scale-[0.98] transition-all" type="submit">
                            Save Changes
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
        let variantIndex = {{ max(1, (int) $product->variants->count()) }};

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
                        <label class="block md:hidden text-[11px] font-bold text-[#9a4c4c] dark:text-gray-500 mb-1">Price</label>
                        <input name="variants[${variantIndex}][price]" value="" class="w-full px-4 py-3 rounded-xl border-[#f3e7e7] dark:border-[#3a2626] bg-white/70 dark:bg-[#1a0b0b] dark:text-white form-input-focus" placeholder="0" step="1" type="number" min="0" />
                    </div>
                    <div class="md:col-span-2">
                        <label class="block md:hidden text-[11px] font-bold text-[#9a4c4c] dark:text-gray-500 mb-1">Stock</label>
                        <input name="variants[${variantIndex}][stock]" value="" class="w-full px-4 py-3 rounded-xl border-[#f3e7e7] dark:border-[#3a2626] bg-white/70 dark:bg-[#1a0b0b] dark:text-white form-input-focus" placeholder="0" step="1" type="number" min="0" />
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
            const item = btn?.closest('.variant-item');
            if (!item) return;
            item.remove();
        }
    </script>
@endsection