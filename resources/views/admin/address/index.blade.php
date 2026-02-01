@extends('layouts.app')

@section('content')
    <div class="max-w-5xl mx-auto px-4 py-12 font-display text-[#1b0d0d] dark:text-white">

        {{-- HEADER SECTION --}}
        <div class="flex flex-col md:flex-row justify-between items-start md:items-end mb-10 border-b-2 border-[#f3e7e7] dark:border-[#3a2626] pb-6 gap-4">
            <div>
                <span class="text-xs text-[#9a4c4c] dark:text-[#ccaaaa] block mb-1 uppercase font-bold">Manajemen Alamat</span>
                <h1 class="text-3xl md:text-4xl font-black uppercase tracking-tighter leading-none text-[#1b0d0d] dark:text-white">
                    Buku Alamat
                </h1>
            </div>

            <a href="{{ route('admin.addresses.create') }}"
                class="group relative inline-flex items-center justify-center gap-2 px-6 py-3 text-xs font-bold text-white transition-all duration-200 bg-primary hover:brightness-110 rounded-xl uppercase tracking-widest focus:outline-none">
                <span class="material-symbols-outlined text-lg">add</span>
                Tambah Alamat
            </a>
        </div>

        {{-- NOTIFICATION --}}
        @if (session('success'))
            <div class="mb-8 p-4 bg-green-100/20 border border-green-500/30 rounded-xl flex items-center justify-between backdrop-blur-sm">
                <span class="text-sm font-bold text-green-700 dark:text-green-400 uppercase tracking-wide">
                    <span class="material-symbols-outlined align-text-bottom text-sm mr-2">check_circle</span>
                    {{ session('success') }}
                </span>
                <button onclick="this.parentElement.remove()" class="text-xs font-bold text-green-600 hover:text-green-700 dark:text-green-400">✕</button>
            </div>
        @endif

        {{-- ADDRESS GRID --}}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            @forelse($addresses as $address)
                <div class="group bg-white dark:bg-[#2d1818] border-2 border-[#f3e7e7] dark:border-[#3a2626] p-6 rounded-2xl hover:border-primary/50 dark:hover:border-primary/50 transition-all duration-300 hover:shadow-lg">

                    <div class="flex justify-between items-start mb-4">
                        <h3 class="text-lg font-black uppercase tracking-wide text-[#1b0d0d] dark:text-white">
                            {{ $address->name }}
                        </h3>
                        <span class="text-[10px] text-[#9a4c4c] dark:text-[#ccaaaa] border border-[#f3e7e7] dark:border-[#3a2626] px-2 py-1 rounded-lg">
                            ID: {{ substr(md5($address->id), 0, 4) }}
                        </span>
                    </div>

                    {{-- Address Details --}}
                    <div class="space-y-3 mb-6">
                        <div>
                            <p class="text-xs font-bold uppercase text-[#9a4c4c] dark:text-[#ccaaaa] mb-1 tracking-wider">Nomor Telepon</p>
                            <p class="text-sm font-semibold text-[#1b0d0d] dark:text-white">{{ $address->phone }}</p>
                        </div>

                        <div>
                            <p class="text-xs font-bold uppercase text-[#9a4c4c] dark:text-[#ccaaaa] mb-1 tracking-wider">Alamat Pengiriman</p>
                            <p class="text-sm text-[#5a3a3a] dark:text-gray-400 leading-relaxed">
                                {{ $address->address }}<br>
                                <span class="text-xs">{{ $address->city }}, {{ $address->province }} {{ $address->postal_code }}</span>
                            </p>
                        </div>
                    </div>

                    {{-- Action Buttons --}}
                    <div class="pt-4 border-t border-[#f3e7e7] dark:border-[#3a2626] flex items-center gap-4">
                        <a href="{{ route('admin.addresses.edit', $address->id) }}"
                            class="flex items-center gap-1 text-xs font-bold uppercase tracking-widest text-primary hover:text-primary/80 transition-colors">
                            <span class="material-symbols-outlined text-sm">edit</span>
                            Edit
                        </a>

                        <form action="{{ route('admin.addresses.destroy', $address->id) }}" method="POST" onsubmit="return confirm('Hapus alamat ini permanen?')" class="inline">
                            @csrf @method('DELETE')
                            <button type="submit" class="flex items-center gap-1 text-xs font-bold uppercase tracking-widest text-red-600 dark:text-red-400 hover:text-red-700 dark:hover:text-red-300 transition-colors">
                                <span class="material-symbols-outlined text-sm">delete</span>
                                Hapus
                            </button>
                        </form>
                    </div>
                </div>
            @empty
                {{-- Empty State --}}
                <div class="col-span-1 md:col-span-2 py-16 text-center border-2 border-dashed border-[#f3e7e7] dark:border-[#3a2626] bg-[#f8f6f6] dark:bg-[#2d1818]/50 rounded-2xl">
                    <span class="material-symbols-outlined text-6xl text-primary/20 mx-auto block mb-4">location_on</span>
                    <h3 class="text-xl font-bold text-[#1b0d0d] dark:text-white uppercase tracking-tight mb-2">Belum ada alamat tersimpan</h3>
                    <p class="text-[#9a4c4c] dark:text-gray-400 text-sm mb-6">Tambahkan alamat pengiriman untuk mempercepat proses checkout.</p>

                    <a href="{{ route('admin.addresses.create') }}"
                        class="inline-flex items-center gap-2 bg-primary text-white px-6 py-3 rounded-xl text-sm font-bold uppercase tracking-widest hover:brightness-110 transition-all">
                        <span class="material-symbols-outlined">add</span>
                        Buat Alamat Baru
                    </a>
                </div>
            @endforelse
        </div>

        {{-- Back Link --}}
        <div class="mt-12">
            <a href="{{ route('home') }}" class="inline-flex items-center gap-2 text-[10px] font-bold uppercase tracking-widest text-[#9a4c4c] dark:text-[#ccaaaa] hover:text-primary dark:hover:text-primary transition-colors">
                <span class="material-symbols-outlined text-sm">arrow_back</span>
                Kembali ke Beranda
            </a>
        </div>

    </div>
@endsection
