@extends('layouts.app')

@section('content')
    <div class="max-w-3xl mx-auto px-4 py-12 text-[#1b0d0d] dark:text-white font-display">

        {{-- HEADER SECTION --}}
        <div class="mb-10 border-b-2 border-[#f3e7e7] dark:border-[#3a2626] pb-6">
            <span class="text-xs text-[#9a4c4c] dark:text-[#ccaaaa] block mb-2 uppercase font-bold tracking-wider">Manajemen Alamat</span>
            <h1 class="text-3xl md:text-4xl font-black uppercase tracking-tighter leading-none text-[#1b0d0d] dark:text-white">
                {{ isset($address) ? 'Edit Data Alamat' : 'Tambah Alamat Baru' }}
            </h1>
        </div>

        <form action="{{ isset($address) ? route('admin.addresses.update', $address->id) : route('admin.addresses.store') }}" method="POST">
            @csrf
            @if (isset($address))
                @method('PUT')
            @endif

            <div class="space-y-8">

                {{-- ROW 1: PERSONAL INFO --}}
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    {{-- Nama --}}
                    <div class="group">
                        <label class="block text-xs font-bold uppercase text-[#9a4c4c] dark:text-[#ccaaaa] mb-3 group-focus-within:text-primary transition-colors tracking-wider">
                            Nama Penerima <span class="text-primary">*</span>
                        </label>
                        <input type="text" 
                               name="name" 
                               value="{{ old('name', $address->name ?? '') }}"
                               class="w-full border-2 border-[#f3e7e7] dark:border-[#3a2626] bg-white dark:bg-[#2d1818] p-3 text-sm text-[#1b0d0d] dark:text-white focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary/30 transition-all rounded-xl placeholder-[#9a4c4c] dark:placeholder-[#ccaaaa]"
                               placeholder="Nama lengkap penerima" 
                               required>
                        @error('name')
                            <p class="text-xs text-red-600 dark:text-red-400 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Telepon --}}
                    <div class="group">
                        <label class="block text-xs font-bold uppercase text-[#9a4c4c] dark:text-[#ccaaaa] mb-3 group-focus-within:text-primary transition-colors tracking-wider">
                            No. Telepon <span class="text-primary">*</span>
                        </label>
                        <input type="text" 
                               name="phone" 
                               value="{{ old('phone', $address->phone ?? '') }}"
                               class="w-full border-2 border-[#f3e7e7] dark:border-[#3a2626] bg-white dark:bg-[#2d1818] p-3 text-sm text-[#1b0d0d] dark:text-white focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary/30 transition-all rounded-xl placeholder-[#9a4c4c] dark:placeholder-[#ccaaaa]"
                               placeholder="08..." 
                               required>
                        @error('phone')
                            <p class="text-xs text-red-600 dark:text-red-400 mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                {{-- ROW 2: ADDRESS --}}
                <div class="group">
                    <label class="block text-xs font-bold uppercase text-[#9a4c4c] dark:text-[#ccaaaa] mb-3 group-focus-within:text-primary transition-colors tracking-wider">
                        Alamat Lengkap <span class="text-primary">*</span>
                    </label>
                    <textarea name="address" 
                              rows="4"
                              class="w-full border-2 border-[#f3e7e7] dark:border-[#3a2626] bg-white dark:bg-[#2d1818] p-3 text-sm text-[#1b0d0d] dark:text-white focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary/30 transition-all rounded-xl placeholder-[#9a4c4c] dark:placeholder-[#ccaaaa]"
                              placeholder="Jalan, Nomor Rumah, RT/RW, Patokan..." 
                              required>{{ old('address', $address->address ?? '') }}</textarea>
                    <p class="text-[10px] text-[#9a4c4c] dark:text-[#ccaaaa] mt-2">* Tulis selengkap mungkin untuk memudahkan kurir menemukan lokasi Anda.</p>
                    @error('address')
                        <p class="text-xs text-red-600 dark:text-red-400 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- ROW 3: LOCATION DETAILS --}}
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    {{-- Kota --}}
                    <div class="group">
                        <label class="block text-xs font-bold uppercase text-[#9a4c4c] dark:text-[#ccaaaa] mb-3 group-focus-within:text-primary transition-colors tracking-wider">
                            Kota / Kabupaten <span class="text-primary">*</span>
                        </label>
                        <input type="text" 
                               name="city" 
                               value="{{ old('city', $address->city ?? '') }}"
                               class="w-full border-2 border-[#f3e7e7] dark:border-[#3a2626] bg-white dark:bg-[#2d1818] p-3 text-sm text-[#1b0d0d] dark:text-white focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary/30 transition-all rounded-xl placeholder-[#9a4c4c] dark:placeholder-[#ccaaaa]"
                               required>
                        @error('city')
                            <p class="text-xs text-red-600 dark:text-red-400 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Provinsi --}}
                    <div class="group">
                        <label class="block text-xs font-bold uppercase text-[#9a4c4c] dark:text-[#ccaaaa] mb-3 group-focus-within:text-primary transition-colors tracking-wider">
                            Provinsi <span class="text-primary">*</span>
                        </label>
                        <input type="text" 
                               name="province" 
                               value="{{ old('province', $address->province ?? '') }}"
                               class="w-full border-2 border-[#f3e7e7] dark:border-[#3a2626] bg-white dark:bg-[#2d1818] p-3 text-sm text-[#1b0d0d] dark:text-white focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary/30 transition-all rounded-xl placeholder-[#9a4c4c] dark:placeholder-[#ccaaaa]"
                               required>
                        @error('province')
                            <p class="text-xs text-red-600 dark:text-red-400 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Kode Pos --}}
                    <div class="group">
                        <label class="block text-xs font-bold uppercase text-[#9a4c4c] dark:text-[#ccaaaa] mb-3 group-focus-within:text-primary transition-colors tracking-wider">
                            Kode Pos <span class="text-primary">*</span>
                        </label>
                        <input type="text" 
                               name="postal_code"
                               value="{{ old('postal_code', $address->postal_code ?? '') }}"
                               class="w-full border-2 border-[#f3e7e7] dark:border-[#3a2626] bg-white dark:bg-[#2d1818] p-3 text-sm text-[#1b0d0d] dark:text-white focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary/30 transition-all rounded-xl placeholder-[#9a4c4c] dark:placeholder-[#ccaaaa]"
                               required>
                        @error('postal_code')
                            <p class="text-xs text-red-600 dark:text-red-400 mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            {{-- ACTION BUTTONS --}}
            <div class="mt-12 pt-6 border-t-2 border-[#f3e7e7] dark:border-[#3a2626] flex items-center justify-between gap-4">
                <a href="{{ route('admin.addresses.index') }}"
                   class="inline-flex items-center gap-2 text-xs font-bold uppercase tracking-widest text-[#9a4c4c] dark:text-[#ccaaaa] hover:text-primary dark:hover:text-primary transition-colors">
                    <span class="material-symbols-outlined text-sm">arrow_back</span>
                    Batalkan
                </a>

                <button type="submit"
                        class="bg-primary text-white px-8 py-4 text-xs font-bold uppercase tracking-widest hover:brightness-110 transition-all rounded-xl focus:ring-2 focus:ring-offset-2 focus:ring-primary/30 flex items-center gap-2">
                    <span class="material-symbols-outlined text-sm">edit</span>
                    {{ isset($address) ? 'Update Data' : 'Simpan Alamat' }}
                </button>
            </div>
        </form>
    </div>
@endsection
