@extends('layouts.app')

@section('title', 'Akun Saya')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <div class="flex flex-col md:flex-row gap-8">
        
        {{-- SIDEBAR NAV --}}
        <aside class="w-full md:w-64 space-y-1">
            <div class="pb-4 mb-4 border-b border-[#f3e7e7] dark:border-[#3a2626]">
                <h2 class="text-xs font-black uppercase tracking-widest text-[#9a4c4c] dark:text-[#ccaaaa]">Menu Akun</h2>
            </div>
            <a href="#" class="flex items-center px-4 py-3 text-sm font-bold uppercase tracking-tighter bg-primary text-white rounded-xl transition-all">Dashboard</a>
            <a href="#" class="flex items-center px-4 py-3 text-sm font-bold uppercase tracking-tighter text-[#9a4c4c] dark:text-[#ccaaaa] hover:bg-primary/10 dark:hover:bg-primary/20 transition-all rounded-xl">Pesanan Saya</a>
            <a href="{{ route('user.addresses.index') }}" class="flex items-center px-4 py-3 text-sm font-bold uppercase tracking-tighter text-[#9a4c4c] dark:text-[#ccaaaa] hover:bg-primary/10 dark:hover:bg-primary/20 transition-all rounded-xl">Alamat Pengiriman</a>
            <form method="POST" action="{{ route('logout') }}" class="block">
                @csrf
                <button type="submit" class="w-full flex items-center px-4 py-3 text-sm font-bold uppercase tracking-tighter text-red-600 dark:text-red-400 hover:bg-red-50 dark:hover:bg-red-950/20 transition-all rounded-xl mt-10">Keluar</button>
            </form>
        </aside>

        {{-- MAIN CONTENT --}}
        <div class="flex-1 space-y-8">
            
            {{-- WELCOME BANNER --}}
            <section class="bg-white dark:bg-[#2d1818] p-8 border border-[#f3e7e7] dark:border-[#3a2626] shadow-sm rounded-2xl relative overflow-hidden">
                <div class="relative z-10">
                    <h1 class="text-2xl font-black uppercase tracking-tighter text-[#1b0d0d] dark:text-white">Halo, {{ auth()->user()->name ?? 'Pelanggan Setia' }}!</h1>
                    <p class="text-sm text-[#9a4c4c] dark:text-gray-400 mt-1">Senang melihat Anda kembali. Cek status pesanan terbaru Anda di sini.</p>
                </div>
                <div class="absolute right-0 top-0 h-full w-32 bg-primary/5 -skew-x-12 translate-x-10"></div>
            </section>

            {{-- STATS GRID --}}
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div class="bg-white dark:bg-[#2d1818] p-6 border border-[#f3e7e7] dark:border-[#3a2626] rounded-2xl">
                    <p class="text-[10px] font-black uppercase tracking-[0.2em] text-[#9a4c4c] dark:text-[#ccaaaa]">Total Pesanan</p>
                    <p class="text-3xl font-black mt-2 text-[#1b0d0d] dark:text-white">12</p>
                </div>
                <div class="bg-white dark:bg-[#2d1818] p-6 border border-[#f3e7e7] dark:border-[#3a2626] rounded-2xl">
                    <p class="text-[10px] font-black uppercase tracking-[0.2em] text-[#9a4c4c] dark:text-[#ccaaaa]">Menunggu Pembayaran</p>
                    <p class="text-3xl font-black mt-2 text-primary">1</p>
                </div>
                <div class="bg-white dark:bg-[#2d1818] p-6 border border-[#f3e7e7] dark:border-[#3a2626] rounded-2xl">
                    <p class="text-[10px] font-black uppercase tracking-[0.2em] text-[#9a4c4c] dark:text-[#ccaaaa]">Point Reward</p>
                    <p class="text-3xl font-black mt-2 text-primary">2.500</p>
                </div>
            </div>

            {{-- RECENT ORDERS TABLE --}}
            <section class="bg-white dark:bg-[#2d1818] border border-[#f3e7e7] dark:border-[#3a2626] rounded-2xl overflow-hidden">
                <div class="p-6 border-b border-[#f3e7e7] dark:border-[#3a2626] flex justify-between items-center">
                    <h3 class="text-sm font-black uppercase tracking-widest text-[#1b0d0d] dark:text-white">Pesanan Terakhir</h3>
                    <a href="#" class="text-[10px] font-bold underline uppercase tracking-tighter text-primary hover:text-primary/80 transition-colors">Lihat Semua</a>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left">
                        <thead>
                            <tr class="bg-[#f8f6f6] dark:bg-[#3a2626] text-[10px] font-black uppercase tracking-widest text-[#9a4c4c] dark:text-[#ccaaaa]">
                                <th class="px-6 py-4">Order ID</th>
                                <th class="px-6 py-4">Tanggal</th>
                                <th class="px-6 py-4">Status</th>
                                <th class="px-6 py-4 text-right">Total</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#f3e7e7] dark:divide-[#3a2626] text-sm font-medium">
                            <tr>
                                <td class="px-6 py-4 font-bold text-[#1b0d0d] dark:text-white">#INV-99021</td>
                                <td class="px-6 py-4 text-[#9a4c4c] dark:text-gray-400">24 Des 2025</td>
                                <td class="px-6 py-4">
                                    <span class="px-2 py-1 bg-green-100 text-green-700 text-[10px] font-bold uppercase tracking-tighter rounded-lg">Dikirim</span>
                                </td>
                                <td class="px-6 py-4 text-right font-black text-primary">Rp 599.000</td>
                            </tr>
                            <tr>
                                <td class="px-6 py-4 font-bold text-[#1b0d0d] dark:text-white">#INV-98812</td>
                                <td class="px-6 py-4 text-[#9a4c4c] dark:text-gray-400">12 Des 2025</td>
                                <td class="px-6 py-4">
                                    <span class="px-2 py-1 bg-primary/10 text-primary text-[10px] font-bold uppercase tracking-tighter rounded-lg">Selesai</span>
                                </td>
                                <td class="px-6 py-4 text-right font-black text-primary">Rp 1.250.000</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </section>

        </div>
    </div>
</div>
@endsection