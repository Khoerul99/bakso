@extends('layouts.admin-bakso')

@section('title', 'Create New Category')
@section('pageTitle', 'Create New Category')

@section('breadcrumbs')
    <a class="hover:text-primary" href="{{ route('admin.products.index') }}">Menu Management</a>
    <span class="material-symbols-outlined text-xs">chevron_right</span>
    <a class="hover:text-primary" href="{{ route('admin.categories.index') }}">Categories</a>
@endsection

@section('content')
    <div class="max-w-4xl mx-auto w-full">
        <div class="mb-8 flex items-center gap-4">
            <a class="p-2 bg-white dark:bg-sidebar-dark rounded-xl border border-[#f3e7e7] dark:border-[#3a2626] text-[#5a3a3a] dark:text-gray-400 hover:text-primary transition-colors"
                href="{{ route('admin.categories.index') }}">
                <span class="material-symbols-outlined">arrow_back</span>
            </a>
            <div>
                <h2 class="text-2xl font-black dark:text-white">Category Information</h2>
                <p class="text-[#9a4c4c] dark:text-gray-500 text-sm">Fill in the details to create a new menu category.</p>
            </div>
        </div>

        <div class="bg-white dark:bg-sidebar-dark rounded-2xl border border-[#f3e7e7] dark:border-[#3a2626] shadow-sm overflow-hidden">
            <form class="p-8 space-y-6" method="POST" action="{{ route('admin.categories.store') }}" enctype="multipart/form-data">
                @csrf

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="space-y-2">
                        <label class="text-sm font-bold text-[#5a3a3a] dark:text-gray-300">Category Name</label>
                        <input class="form-input-custom" id="categoryName" name="name" placeholder="e.g. Signature Bakso" type="text"
                            value="{{ old('name') }}" required autofocus />

                        @error('name')
                            <p class="text-xs font-bold text-primary">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="space-y-2">
                        <label class="text-sm font-bold text-[#5a3a3a] dark:text-gray-300">Slug (Auto-generated)</label>
                        <div class="relative">
                            <input class="form-input-custom bg-gray-50 dark:bg-[#1a0b0b] opacity-70 cursor-not-allowed" id="categorySlug"
                                placeholder="signature-bakso" readonly type="text" value="{{ \Illuminate\Support\Str::slug(old('name', '')) }}" />
                            <span class="material-symbols-outlined absolute right-3 top-2.5 text-gray-400 text-sm">lock</span>
                        </div>
                        <p class="text-[11px] text-[#9a4c4c] dark:text-gray-500 font-medium">Slug dibuat otomatis dari nama kategori.</p>
                    </div>
                </div>

                <div class="space-y-2">
                    <label class="text-sm font-bold text-[#5a3a3a] dark:text-gray-300">Description</label>
                    <textarea class="form-input-custom resize-none" placeholder="Briefly describe the items in this category..." rows="4">{{ old('description') }}</textarea>
                    <p class="text-[11px] text-[#9a4c4c] dark:text-gray-500 font-medium">(Opsional) Saat ini belum disimpan ke database.</p>
                </div>

                <div class="pt-4">
                    <div class="space-y-3">
                        <label class="text-sm font-bold text-[#5a3a3a] dark:text-gray-300">Category Image</label>
                        <label
                            class="border-2 border-dashed border-[#f3e7e7] dark:border-[#3a2626] rounded-2xl p-6 flex flex-col items-center justify-center gap-3 bg-background-light/50 dark:bg-background-dark/50 hover:border-primary/50 transition-colors cursor-pointer group">
                            <input type="file" name="image" id="categoryImage" class="hidden" accept="image/jpeg,image/png,image/webp" />
                            <div class="w-12 h-12 rounded-full bg-orange-100 dark:bg-orange-900/30 flex items-center justify-center text-orange-600 group-hover:scale-110 transition-transform">
                                <span class="material-symbols-outlined">image</span>
                            </div>
                            <div class="text-center">
                                <p class="text-xs font-bold text-[#5a3a3a] dark:text-gray-300">Upload Image</p>
                                <p class="text-[10px] text-[#9a4c4c] dark:text-gray-500 mt-1">JPG, PNG, WebP (Max 2MB)</p>
                            </div>
                        </label>

                        <div id="categoryImagePreview" class="hidden">
                            <div class="flex items-center justify-between mt-4 mb-3">
                                <p class="text-sm font-bold text-[#5a3a3a] dark:text-gray-300">Preview</p>
                                <button type="button" id="clearCategoryImage"
                                    class="text-xs font-bold text-[#9a4c4c] dark:text-gray-500 hover:text-primary transition-colors">
                                    Clear
                                </button>
                            </div>

                            <div class="rounded-2xl border border-[#f3e7e7] dark:border-[#3a2626] bg-white dark:bg-[#2c1616] overflow-clip">
                                <div class="h-40 bg-background-light dark:bg-[#1a0b0b] border-b border-[#f3e7e7] dark:border-[#3a2626] overflow-hidden">
                                    <img id="categoryImagePreviewImg" alt="Category image preview" class="w-full h-full object-cover" />
                                </div>
                                <div class="p-4">
                                    <p id="categoryImagePreviewName" class="text-[11px] font-bold text-[#5a3a3a] dark:text-gray-200 truncate"></p>
                                    <p id="categoryImagePreviewSize" class="text-[10px] text-[#9a4c4c] dark:text-gray-500 font-medium mt-1"></p>
                                </div>
                            </div>
                        </div>

                        @error('image')
                            <p class="text-xs font-bold text-primary">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="flex items-center justify-between p-4 bg-background-light dark:bg-[#1a0b0b] rounded-xl border border-[#f3e7e7] dark:border-[#3a2626]">
                    <div class="flex items-center gap-3">
                        <div class="p-2 bg-green-100 dark:bg-green-900/30 text-green-600 rounded-lg">
                            <span class="material-symbols-outlined">visibility</span>
                        </div>
                        <div>
                            <p class="text-sm font-bold dark:text-white">Active Status</p>
                            <p class="text-[10px] text-[#9a4c4c] dark:text-gray-500">Enable this category to be visible on the store front.</p>
                        </div>
                    </div>
                    <label class="relative inline-flex items-center cursor-pointer">
                        <input checked class="sr-only peer" type="checkbox" name="is_active" value="1" />
                        <div
                            class="w-11 h-6 bg-gray-200 dark:bg-[#3a2626] peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-primary">
                        </div>
                    </label>
                </div>

                <div class="flex flex-col sm:flex-row gap-4 pt-6 border-t border-[#f3e7e7] dark:border-[#3a2626]">
                    <button
                        class="flex-1 bg-gradient-to-r from-primary to-secondary text-white font-bold py-4 rounded-xl shadow-lg shadow-primary/20 hover:shadow-primary/40 hover:-translate-y-0.5 transition-all flex items-center justify-center gap-2"
                        type="submit">
                        <span class="material-symbols-outlined">save</span>
                        Create Category
                    </button>
                    <a class="px-8 py-4 bg-background-light dark:bg-[#3a2626] text-[#5a3a3a] dark:text-gray-300 font-bold rounded-xl hover:bg-gray-200 dark:hover:bg-[#4a3636] transition-all text-center"
                        href="{{ route('admin.categories.index') }}">
                        Cancel
                    </a>
                </div>
            </form>
        </div>

        <div class="mt-8 grid grid-cols-1 md:grid-cols-3 gap-4">
            <div class="p-4 bg-orange-50 dark:bg-orange-900/10 rounded-xl border border-orange-100 dark:border-orange-900/20">
                <div class="flex items-center gap-2 text-orange-600 mb-2">
                    <span class="material-symbols-outlined text-sm">lightbulb</span>
                    <span class="text-xs font-bold uppercase tracking-wider">Quick Tip</span>
                </div>
                <p class="text-[11px] text-[#9a4c4c] dark:text-gray-400 font-medium">Clear names like &quot;Spicy Bakso&quot; help customers find what they want faster.</p>
            </div>
            <div class="p-4 bg-blue-50 dark:bg-blue-900/10 rounded-xl border border-blue-100 dark:border-blue-900/20">
                <div class="flex items-center gap-2 text-blue-600 mb-2">
                    <span class="material-symbols-outlined text-sm">info</span>
                    <span class="text-xs font-bold uppercase tracking-wider">SEO Friendly</span>
                </div>
                <p class="text-[11px] text-[#9a4c4c] dark:text-gray-400 font-medium">Slugs are automatically generated for search engine optimization.</p>
            </div>
            <div class="p-4 bg-purple-50 dark:bg-purple-900/10 rounded-xl border border-purple-100 dark:border-purple-900/20">
                <div class="flex items-center gap-2 text-purple-600 mb-2">
                    <span class="material-symbols-outlined text-sm">photo_size_select_actual</span>
                    <span class="text-xs font-bold uppercase tracking-wider">Visuals</span>
                </div>
                <p class="text-[11px] text-[#9a4c4c] dark:text-gray-400 font-medium">High quality banners increase category conversion by up to 30%.</p>
            </div>
        </div>
    </div>

    <script>
        (function () {
            const nameInput = document.getElementById('categoryName');
            const slugInput = document.getElementById('categorySlug');
            if (!nameInput || !slugInput) return;

            function slugify(value) {
                return String(value || '')
                    .toLowerCase()
                    .trim()
                    .replace(/[\s_]+/g, '-')
                    .replace(/[^a-z0-9-]/g, '')
                    .replace(/-+/g, '-')
                    .replace(/^-|-$/g, '');
            }

            function sync() {
                slugInput.value = slugify(nameInput.value);
            }

            nameInput.addEventListener('input', sync);
            sync();
        })();
    </script>

    <script>
        (function () {
            const fileInput = document.getElementById('categoryImage');
            const preview = document.getElementById('categoryImagePreview');
            const previewImg = document.getElementById('categoryImagePreviewImg');
            const previewName = document.getElementById('categoryImagePreviewName');
            const previewSize = document.getElementById('categoryImagePreviewSize');
            const clearButton = document.getElementById('clearCategoryImage');

            if (!fileInput || !preview || !previewImg || !previewName || !previewSize || !clearButton) return;

            function formatBytes(bytes) {
                if (!bytes && bytes !== 0) return '';
                const kb = bytes / 1024;
                if (kb < 1024) return kb.toFixed(0) + ' KB';
                return (kb / 1024).toFixed(1) + ' MB';
            }

            function render(file) {
                if (!file) {
                    preview.classList.add('hidden');
                    previewImg.removeAttribute('src');
                    previewName.textContent = '';
                    previewSize.textContent = '';
                    return;
                }

                preview.classList.remove('hidden');
                previewName.textContent = file.name;
                previewSize.textContent = formatBytes(file.size);

                const reader = new FileReader();
                reader.onload = (e) => {
                    previewImg.src = e.target?.result;
                };
                reader.readAsDataURL(file);
            }

            fileInput.addEventListener('change', function () {
                const file = fileInput.files && fileInput.files[0] ? fileInput.files[0] : null;
                render(file);
            });

            clearButton.addEventListener('click', function () {
                fileInput.value = '';
                render(null);
            });
        })();
    </script>
@endsection