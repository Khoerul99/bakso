@extends('layouts.admin-bakso')

@section('title', 'Admin Category Management')
@section('pageTitle', 'Categories')

@section('content')
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
            <h2 class="text-2xl font-black dark:text-white">Menu Categories</h2>
            <p class="text-sm text-[#9a4c4c] dark:text-gray-500">Organize your Bakso menu items into groups</p>
        </div>
        <a class="flex items-center gap-2 bg-primary text-white px-6 py-3 rounded-xl font-bold shadow-lg shadow-primary/20 hover:scale-105 transition-all"
            href="{{ route('admin.categories.create') }}">
            <span class="material-symbols-outlined">add</span>
            Add New Category
        </a>
    </div>

    @if (session('success'))
        <div class="rounded-2xl border border-[#f3e7e7] dark:border-[#3a2626] bg-white dark:bg-sidebar-dark p-4">
            <p class="text-sm font-semibold text-primary">{{ session('success') }}</p>
        </div>
    @endif

    <div class="bg-white dark:bg-sidebar-dark rounded-2xl border border-[#f3e7e7] dark:border-[#3a2626] shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead class="bg-background-light dark:bg-[#2c1616]">
                    <tr>
                        <th class="px-6 py-4 text-xs font-bold text-[#9a4c4c] dark:text-gray-400 uppercase tracking-widest">Category Name</th>
                        <th class="px-6 py-4 text-xs font-bold text-[#9a4c4c] dark:text-gray-400 uppercase tracking-widest text-center">Products</th>
                        <th class="px-6 py-4 text-xs font-bold text-[#9a4c4c] dark:text-gray-400 uppercase tracking-widest">Status</th>
                        <th class="px-6 py-4 text-xs font-bold text-[#9a4c4c] dark:text-gray-400 uppercase tracking-widest">Last Updated</th>
                        <th class="px-6 py-4"></th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-[#f3e7e7] dark:divide-[#3a2626]">
                    @forelse ($categories as $category)
                        <tr class="hover:bg-gray-50 dark:hover:bg-white/5 transition-colors group">
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-xl bg-red-100 dark:bg-red-900/30 text-primary flex items-center justify-center">
                                        <span class="material-symbols-outlined">category</span>
                                    </div>
                                    <div>
                                        <p class="text-sm font-bold dark:text-white">{{ $category->name }}</p>
                                        <p class="text-[10px] text-[#9a4c4c] dark:text-gray-500 uppercase font-bold">/{{ $category->slug }}</p>
                                    </div>
                                </div>
                            </td>

                            <td class="px-6 py-4 text-center">
                                <span class="text-sm font-bold dark:text-white bg-gray-100 dark:bg-[#3a2626] px-3 py-1 rounded-lg">{{ $category->products_count ?? $category->products()->count() }}</span>
                            </td>

                            <td class="px-6 py-4">
                                <span class="px-3 py-1 rounded-full text-[10px] font-black uppercase bg-green-100 dark:bg-green-900/30 text-green-600 border border-green-200 dark:border-green-800">Active</span>
                            </td>

                            <td class="px-6 py-4 text-sm text-[#5a3a3a] dark:text-gray-400">
                                {{ optional($category->updated_at)->format('M d, Y') }}
                            </td>

                            <td class="px-6 py-4 text-right">
                                <div class="flex justify-end gap-2 opacity-0 group-hover:opacity-100 transition-opacity">
                                    <a class="p-2 hover:bg-blue-50 dark:hover:bg-blue-900/10 text-blue-600 rounded-lg transition-colors"
                                        href="{{ route('admin.categories.edit', $category) }}" title="Edit">
                                        <span class="material-symbols-outlined text-xl">edit</span>
                                    </a>

                                    <form action="{{ route('admin.categories.destroy', $category) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button
                                            class="p-2 hover:bg-red-50 dark:hover:bg-red-900/10 text-red-600 rounded-lg transition-colors"
                                            title="Delete" type="submit" onclick="return confirm('Delete this category?')">
                                            <span class="material-symbols-outlined text-xl">delete</span>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td class="px-6 py-10 text-center text-sm text-[#9a4c4c] dark:text-gray-400" colspan="5">
                                No categories found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-6 bg-gray-50 dark:bg-[#2c1616] border-t border-[#f3e7e7] dark:border-[#3a2626] flex items-center justify-between">
            <p class="text-xs font-bold text-[#9a4c4c] dark:text-gray-500 uppercase tracking-wider">Showing {{ $categories->count() }} of {{ $categories->count() }} categories</p>
            <div class="flex gap-2">
                <button class="px-4 py-2 text-xs font-bold bg-white dark:bg-[#3a2626] border border-[#f3e7e7] dark:border-[#4a3636] rounded-lg opacity-50 cursor-not-allowed" type="button">Previous</button>
                <button class="px-4 py-2 text-xs font-bold bg-white dark:bg-[#3a2626] border border-[#f3e7e7] dark:border-[#4a3636] rounded-lg" type="button">Next</button>
            </div>
        </div>
    </div>
@endsection