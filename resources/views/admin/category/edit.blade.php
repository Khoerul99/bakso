@extends('layouts.admin-bakso')

@section('title', 'Edit Category')
@section('pageTitle', 'Edit Category')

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
                <p class="text-[#9a4c4c] dark:text-gray-500 text-sm">Update the details for this category.</p>
            </div>
        </div>

        <div class="bg-white dark:bg-sidebar-dark rounded-2xl border border-[#f3e7e7] dark:border-[#3a2626] shadow-sm overflow-hidden">
            <form class="p-8 space-y-6" method="POST" action="{{ route('admin.categories.update', $category) }}" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="space-y-2">
                        <label class="text-sm font-bold text-[#5a3a3a] dark:text-gray-300">Category Name</label>
                        <input class="form-input-custom" id="categoryName" name="name" placeholder="e.g. Signature Bakso" type="text"
                            value="{{ old('name', $category->name) }}" required autofocus />

                        @error('name')
                            <p class="text-xs font-bold text-primary">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="space-y-2">
                        <label class="text-sm font-bold text-[#5a3a3a] dark:text-gray-300">Slug (Auto-generated)</label>
                        <div class="relative">
                            <input class="form-input-custom bg-gray-50 dark:bg-[#1a0b0b] opacity-70 cursor-not-allowed" id="categorySlug"
                                placeholder="signature-bakso" readonly type="text" value="{{ old('slug', $category->slug) }}" />
                            <span class="material-symbols-outlined absolute right-3 top-2.5 text-gray-400 text-sm">lock</span>
                        </div>
                        <p class="text-[11px] text-[#9a4c4c] dark:text-gray-500 font-medium">Slug dibuat otomatis dari nama kategori.</p>
                    </div>
                </div>

                <div class="pt-4">
                    <div class="space-y-3">
                        <label class="text-sm font-bold text-[#5a3a3a] dark:text-gray-300">Category Image</label>

                        @if ($category->image)
                            <div class="rounded-2xl border border-[#f3e7e7] dark:border-[#3a2626] bg-white dark:bg-[#2c1616] overflow-clip">
                                <div class="h-40 bg-background-light dark:bg-[#1a0b0b] border-b border-[#f3e7e7] dark:border-[#3a2626] overflow-hidden">
                                    <img alt="Current category image" class="w-full h-full object-cover" src="{{ asset('storage/'.$category->image) }}" />
                                </div>
                                <div class="p-4">
                                    <p class="text-[11px] font-bold text-[#5a3a3a] dark:text-gray-200">Current Image</p>
                                    <p class="text-[10px] text-[#9a4c4c] dark:text-gray-500 font-medium mt-1">Upload a new image below to replace it.</p>
                                </div>
                            </div>
                        @endif

                        <label
                            class="border-2 border-dashed border-[#f3e7e7] dark:border-[#3a2626] rounded-2xl p-6 flex flex-col items-center justify-center gap-3 bg-background-light/50 dark:bg-background-dark/50 hover:border-primary/50 transition-colors cursor-pointer group">
                            <input type="file" name="image" id="categoryImage" class="hidden" accept="image/jpeg,image/png,image/webp" />
                            <div class="w-12 h-12 rounded-full bg-orange-100 dark:bg-orange-900/30 flex items-center justify-center text-orange-600 group-hover:scale-110 transition-transform">
                                <span class="material-symbols-outlined">image</span>
                            </div>
                            <div class="text-center">
                                <p class="text-xs font-bold text-[#5a3a3a] dark:text-gray-300">Upload New Image</p>
                                <p class="text-[10px] text-[#9a4c4c] dark:text-gray-500 mt-1">JPG, PNG, WebP (Max 2MB)</p>
                            </div>
                        </label>

                        <div id="categoryImagePreview" class="hidden">
                            <div class="flex items-center justify-between mt-4 mb-3">
                                <p class="text-sm font-bold text-[#5a3a3a] dark:text-gray-300">New Image Preview</p>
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

                <div class="flex flex-col sm:flex-row gap-4 pt-6 border-t border-[#f3e7e7] dark:border-[#3a2626]">
                    <button
                        class="flex-1 bg-gradient-to-r from-primary to-secondary text-white font-bold py-4 rounded-xl shadow-lg shadow-primary/20 hover:shadow-primary/40 hover:-translate-y-0.5 transition-all flex items-center justify-center gap-2"
                        type="submit">
                        <span class="material-symbols-outlined">save</span>
                        Save Changes
                    </button>
                    <a class="px-8 py-4 bg-background-light dark:bg-[#3a2626] text-[#5a3a3a] dark:text-gray-300 font-bold rounded-xl hover:bg-gray-200 dark:hover:bg-[#4a3636] transition-all text-center"
                        href="{{ route('admin.categories.index') }}">
                        Cancel
                    </a>
                </div>
            </form>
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
