@extends('layouts.admin-bakso')

@section('title', 'Admin Dashboard Overview')
@section('pageTitle', 'Admin Dashboard')
@section('searchPlaceholder', 'Search orders, menu...')

@section('content')
    <div class="space-y-8">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <div class="bg-white dark:bg-sidebar-dark p-6 rounded-2xl border border-[#f3e7e7] dark:border-[#3a2626] shadow-sm">
                <div class="flex justify-between items-start mb-4">
                    <div class="p-3 bg-green-100 dark:bg-green-900/30 text-green-600 rounded-xl">
                        <span class="material-symbols-outlined">payments</span>
                    </div>
                    <div class="flex items-center gap-1 text-green-500 text-xs font-bold">
                        <span class="material-symbols-outlined text-xs">trending_up</span>
                        +12.5%
                    </div>
                </div>
                <p class="text-[#9a4c4c] dark:text-gray-500 text-sm font-bold">Total Revenue</p>
                <h3 class="text-2xl font-black dark:text-white mt-1">$24,592.00</h3>
            </div>

            <div class="bg-white dark:bg-sidebar-dark p-6 rounded-2xl border border-[#f3e7e7] dark:border-[#3a2626] shadow-sm">
                <div class="flex justify-between items-start mb-4">
                    <div class="p-3 bg-blue-100 dark:bg-blue-900/30 text-blue-600 rounded-xl">
                        <span class="material-symbols-outlined">shopping_cart</span>
                    </div>
                    <div class="flex items-center gap-1 text-green-500 text-xs font-bold">
                        <span class="material-symbols-outlined text-xs">trending_up</span>
                        +8.2%
                    </div>
                </div>
                <p class="text-[#9a4c4c] dark:text-gray-500 text-sm font-bold">Total Orders</p>
                <h3 class="text-2xl font-black dark:text-white mt-1">1,284</h3>
            </div>

            <div class="bg-white dark:bg-sidebar-dark p-6 rounded-2xl border border-[#f3e7e7] dark:border-[#3a2626] shadow-sm">
                <div class="flex justify-between items-start mb-4">
                    <div class="p-3 bg-purple-100 dark:bg-purple-900/30 text-purple-600 rounded-xl">
                        <span class="material-symbols-outlined">person_add</span>
                    </div>
                    <div class="flex items-center gap-1 text-red-500 text-xs font-bold">
                        <span class="material-symbols-outlined text-xs">trending_down</span>
                        -2.4%
                    </div>
                </div>
                <p class="text-[#9a4c4c] dark:text-gray-500 text-sm font-bold">New Customers</p>
                <h3 class="text-2xl font-black dark:text-white mt-1">156</h3>
            </div>

            <div class="bg-white dark:bg-sidebar-dark p-6 rounded-2xl border border-[#f3e7e7] dark:border-[#3a2626] shadow-sm overflow-hidden relative">
                <div class="flex justify-between items-start mb-4">
                    <div class="p-3 bg-orange-100 dark:bg-orange-900/30 text-orange-600 rounded-xl">
                        <span class="material-symbols-outlined">star</span>
                    </div>
                </div>
                <p class="text-[#9a4c4c] dark:text-gray-500 text-sm font-bold">Top Selling</p>
                <h3 class="text-xl font-black dark:text-white mt-1">Bakso Mercon</h3>
                <div class="absolute -right-2 -bottom-2 opacity-10">
                    <span class="material-symbols-outlined text-7xl">ramen_dining</span>
                </div>
            </div>
        </div>

        <div class="bg-white dark:bg-sidebar-dark rounded-2xl border border-[#f3e7e7] dark:border-[#3a2626] shadow-sm p-8">
            <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-8">
                <div>
                    <h2 class="text-xl font-bold dark:text-white">Sales Overview</h2>
                    <p class="text-sm text-[#9a4c4c] dark:text-gray-500">Revenue performance over the last 7 days</p>
                </div>
                <div class="flex gap-2">
                    <button class="px-4 py-2 rounded-lg bg-background-light dark:bg-[#3a2626] text-sm font-bold hover:bg-primary hover:text-white transition-colors" type="button">
                        Weekly
                    </button>
                    <button class="px-4 py-2 rounded-lg bg-primary text-white text-sm font-bold shadow-lg shadow-primary/20" type="button">
                        Monthly
                    </button>
                </div>
            </div>

            <div class="h-64 w-full relative">
                <div class="absolute inset-0 flex items-end justify-between px-4 pb-8">
                    <div class="flex-1 flex flex-col justify-end items-center h-full gap-2 group">
                        <div class="w-4/5 bg-gradient-to-t from-primary/20 to-primary rounded-t-lg h-[40%] group-hover:h-[45%] transition-all duration-300"></div>
                        <span class="text-[10px] font-bold text-[#9a4c4c]">MON</span>
                    </div>
                    <div class="flex-1 flex flex-col justify-end items-center h-full gap-2 group">
                        <div class="w-4/5 bg-gradient-to-t from-orange-500/20 to-orange-500 rounded-t-lg h-[60%] group-hover:h-[65%] transition-all duration-300"></div>
                        <span class="text-[10px] font-bold text-[#9a4c4c]">TUE</span>
                    </div>
                    <div class="flex-1 flex flex-col justify-end items-center h-full gap-2 group">
                        <div class="w-4/5 bg-gradient-to-t from-primary/20 to-primary rounded-t-lg h-[55%] group-hover:h-[60%] transition-all duration-300"></div>
                        <span class="text-[10px] font-bold text-[#9a4c4c]">WED</span>
                    </div>
                    <div class="flex-1 flex flex-col justify-end items-center h-full gap-2 group">
                        <div class="w-4/5 bg-gradient-to-t from-orange-500/20 to-orange-500 rounded-t-lg h-[85%] group-hover:h-[90%] transition-all duration-300"></div>
                        <span class="text-[10px] font-bold text-[#9a4c4c]">THU</span>
                    </div>
                    <div class="flex-1 flex flex-col justify-end items-center h-full gap-2 group">
                        <div class="w-4/5 bg-gradient-to-t from-primary/20 to-primary rounded-t-lg h-[45%] group-hover:h-[50%] transition-all duration-300"></div>
                        <span class="text-[10px] font-bold text-[#9a4c4c]">FRI</span>
                    </div>
                    <div class="flex-1 flex flex-col justify-end items-center h-full gap-2 group">
                        <div class="w-4/5 bg-gradient-to-t from-orange-500/20 to-orange-500 rounded-t-lg h-[95%] group-hover:h-[100%] transition-all duration-300"></div>
                        <span class="text-[10px] font-bold text-[#9a4c4c]">SAT</span>
                    </div>
                    <div class="flex-1 flex flex-col justify-end items-center h-full gap-2 group">
                        <div class="w-4/5 bg-gradient-to-t from-primary/20 to-primary rounded-t-lg h-[75%] group-hover:h-[80%] transition-all duration-300"></div>
                        <span class="text-[10px] font-bold text-[#9a4c4c]">SUN</span>
                    </div>
                </div>

                <div class="absolute inset-0 flex flex-col justify-between pointer-events-none pb-8">
                    <div class="border-t border-[#f3e7e7] dark:border-[#3a2626] w-full"></div>
                    <div class="border-t border-[#f3e7e7] dark:border-[#3a2626] w-full"></div>
                    <div class="border-t border-[#f3e7e7] dark:border-[#3a2626] w-full"></div>
                    <div class="border-t border-[#f3e7e7] dark:border-[#3a2626] w-full"></div>
                </div>
            </div>
        </div>

        <div class="bg-white dark:bg-sidebar-dark rounded-2xl border border-[#f3e7e7] dark:border-[#3a2626] shadow-sm overflow-hidden">
            <div class="p-6 border-b border-[#f3e7e7] dark:border-[#3a2626] flex justify-between items-center">
                <h2 class="text-xl font-bold dark:text-white">Recent Orders</h2>
                <button class="text-primary font-bold text-sm hover:underline" type="button">View All Orders</button>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead class="bg-background-light dark:bg-[#2c1616]">
                        <tr>
                            <th class="px-6 py-4 text-xs font-bold text-[#9a4c4c] dark:text-gray-400 uppercase tracking-widest">Order ID</th>
                            <th class="px-6 py-4 text-xs font-bold text-[#9a4c4c] dark:text-gray-400 uppercase tracking-widest">Customer</th>
                            <th class="px-6 py-4 text-xs font-bold text-[#9a4c4c] dark:text-gray-400 uppercase tracking-widest">Date</th>
                            <th class="px-6 py-4 text-xs font-bold text-[#9a4c4c] dark:text-gray-400 uppercase tracking-widest">Amount</th>
                            <th class="px-6 py-4 text-xs font-bold text-[#9a4c4c] dark:text-gray-400 uppercase tracking-widest">Status</th>
                            <th class="px-6 py-4"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#f3e7e7] dark:divide-[#3a2626]">
                        <tr class="hover:bg-gray-50 dark:hover:bg-white/5 transition-colors">
                            <td class="px-6 py-4 text-sm font-bold dark:text-white">#ORD-2541</td>
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-8 h-8 rounded-full bg-cover" style="background-image: url('https://lh3.googleusercontent.com/aida-public/AB6AXuAq6kb2b8er9rssUjG3pZacV_BolkqM7wlB7iovf0r_KqoucBZRyxzSBtEa2UldeB0r6-lBrwRBW21T45tc9FBiQR3vqkyPLB16YVlYXQOEp4j_AFBYbYcdrA5yBK1C1_ZCiDuzloycDdasM1rc7L5HawVdHiBB09SUyErt_OictmYA1Pv9Vfqz6_7isAyLXtTusY1yJmuVnscr5-C6bcIP1DI4vhLTxkSVijGgttQWq0_uy8JNnoVcnTSvvCNDD_Yoe9S-FZhlUlA')"></div>
                                    <span class="text-sm font-medium dark:text-gray-300">Budi Santoso</span>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-sm text-[#5a3a3a] dark:text-gray-400">Oct 24, 2023</td>
                            <td class="px-6 py-4 text-sm font-bold dark:text-white">$12.50</td>
                            <td class="px-6 py-4">
                                <span class="px-3 py-1 rounded-full text-[10px] font-black uppercase bg-green-100 dark:bg-green-900/30 text-green-600">Completed</span>
                            </td>
                            <td class="px-6 py-4 text-right">
                                <button class="p-2 hover:bg-gray-100 dark:hover:bg-white/10 rounded-lg text-[#9a4c4c]" type="button">
                                    <span class="material-symbols-outlined text-xl">more_vert</span>
                                </button>
                            </td>
                        </tr>

                        <tr class="hover:bg-gray-50 dark:hover:bg-white/5 transition-colors">
                            <td class="px-6 py-4 text-sm font-bold dark:text-white">#ORD-2542</td>
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-8 h-8 rounded-full bg-cover" style="background-image: url('https://lh3.googleusercontent.com/aida-public/AB6AXuARbr3D-21LWoJRPLs_9Np6SLSCwj6-Y2UTjDo6_APoNgh2m4HYoLErIYZViiJ8Jkvh_rR9rmYVjlbRl6NqkTC2RPBKvQlATauh4ix0zgSssciiwLH65Wird3luNYWF1NNXKINLj_mgPE5fqq9WDKC432dD_unk9_aJMJN5nSpHtxBXRYlxz9uEZY-5YYlF8SG6X6MC85sv-CnI5_C-iqqPE3YVUCYfOSaVVJQwvM-Bh2M4owoTyM0DP8CuVRXqFba3SZMf_qcspaQ')"></div>
                                    <span class="text-sm font-medium dark:text-gray-300">Siti Aminah</span>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-sm text-[#5a3a3a] dark:text-gray-400">Oct 24, 2023</td>
                            <td class="px-6 py-4 text-sm font-bold dark:text-white">$8.00</td>
                            <td class="px-6 py-4">
                                <span class="px-3 py-1 rounded-full text-[10px] font-black uppercase bg-orange-100 dark:bg-orange-900/30 text-orange-600">Processing</span>
                            </td>
                            <td class="px-6 py-4 text-right">
                                <button class="p-2 hover:bg-gray-100 dark:hover:bg-white/10 rounded-lg text-[#9a4c4c]" type="button">
                                    <span class="material-symbols-outlined text-xl">more_vert</span>
                                </button>
                            </td>
                        </tr>

                        <tr class="hover:bg-gray-50 dark:hover:bg-white/5 transition-colors">
                            <td class="px-6 py-4 text-sm font-bold dark:text-white">#ORD-2543</td>
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-8 h-8 rounded-full bg-cover" style="background-image: url('https://lh3.googleusercontent.com/aida-public/AB6AXuAxvL8Pqh5Mhfwx07S6zBWK4AVKNbmGnbEjsu1IwdsawrRslD5Y0-YNL7DeUPRNGhlxN485vaS9FzG-YcoDmzetaozFOyOGdb2unl-Eg4kBsJZZLTX1yJtmJmEMi3zSUB2dFdVzG_Yq6MBIn5BwYV2HZ_vBuuU3d7UvZuFs_OsR53Vt14g4c-hg_gJ3zhm90XHKy23hSAd_V8PwJgMfyvBtN8bK2fjNJMvN4Ji-O3tEey170unW_TuQ3aIj_Nq3x-ZlmK1yHoWz7hc')"></div>
                                    <span class="text-sm font-medium dark:text-gray-300">Andi Wijaya</span>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-sm text-[#5a3a3a] dark:text-gray-400">Oct 24, 2023</td>
                            <td class="px-6 py-4 text-sm font-bold dark:text-white">$15.75</td>
                            <td class="px-6 py-4">
                                <span class="px-3 py-1 rounded-full text-[10px] font-black uppercase bg-yellow-100 dark:bg-yellow-900/30 text-yellow-600">Pending</span>
                            </td>
                            <td class="px-6 py-4 text-right">
                                <button class="p-2 hover:bg-gray-100 dark:hover:bg-white/10 rounded-lg text-[#9a4c4c]" type="button">
                                    <span class="material-symbols-outlined text-xl">more_vert</span>
                                </button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection