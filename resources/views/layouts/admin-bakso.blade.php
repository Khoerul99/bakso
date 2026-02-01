<!DOCTYPE html>
<html class="light" lang="en">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>@yield('title', 'Admin') - Bakso Asri</title>

    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet" />

    <script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        "primary": "#ec1313",
                        "secondary": "#f97316",
                        "background-light": "#f8f6f6",
                        "background-dark": "#1a0b0b",
                        "sidebar-light": "#ffffff",
                        "sidebar-dark": "#221010",
                    },
                    fontFamily: {
                        "display": ["Plus Jakarta Sans"],
                    },
                    borderRadius: {
                        "DEFAULT": "0.5rem",
                        "lg": "1rem",
                        "xl": "1.5rem",
                        "full": "9999px"
                    },
                },
            },
        }
    </script>

    <style type="text/tailwindcss">
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }

        .no-scrollbar::-webkit-scrollbar {
            display: none;
        }

        .form-input-custom {
            @apply w-full rounded-xl border-[#f3e7e7] dark:border-[#3a2626] bg-white dark:bg-[#2c1616] dark:text-white focus:ring-2 focus:ring-primary/50 focus:border-primary transition-all duration-200;
        }

        .form-input-focus {
            @apply focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all;
        }

        .chart-gradient {
            background: linear-gradient(180deg, rgba(236, 19, 19, 0.1) 0%, rgba(236, 19, 19, 0) 100%);
        }
    </style>
</head>

<body class="bg-background-light dark:bg-background-dark text-[#1b0d0d] dark:text-white transition-colors duration-300 overflow-hidden h-screen">
    <div class="flex h-full relative">
        {{-- Mobile Sidebar Overlay --}}
        <div id="sidebarOverlay"
            class="fixed inset-0 bg-black/50 hidden z-40 lg:hidden"
            onclick="document.getElementById('adminSidebar').classList.add('hidden'); document.getElementById('sidebarOverlay').classList.add('hidden');">
        </div>

        <aside id="adminSidebar"
            class="w-64 flex-shrink-0 bg-sidebar-light dark:bg-sidebar-dark border-r border-[#f3e7e7] dark:border-[#3a2626] hidden lg:flex flex-col fixed lg:relative h-full z-50 lg:z-auto left-0 top-0">
            <div class="p-6 flex items-center justify-between">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2 text-primary">
                    <span class="material-symbols-outlined text-3xl">ramen_dining</span>
                    <h2 class="text-[#1b0d0d] dark:text-white text-xl font-extrabold leading-tight tracking-tight">
                        Bakso<span class="text-primary">Indo</span>
                    </h2>
                </a>
                {{-- Close Button Mobile --}}
                <button class="lg:hidden p-2 text-[#1b0d0d] dark:text-white hover:bg-primary/10 rounded-lg transition-colors"
                    onclick="document.getElementById('adminSidebar').classList.add('hidden'); document.getElementById('sidebarOverlay').classList.add('hidden');">
                    <span class="material-symbols-outlined">close</span>
                </button>
            </div>

            <nav class="flex-1 px-4 space-y-1">
                <a class="flex items-center gap-3 px-4 py-3 rounded-xl font-semibold transition-all {{ request()->routeIs('admin.dashboard') ? 'bg-primary text-white font-bold' : 'text-[#5a3a3a] dark:text-gray-400 hover:bg-primary/5 hover:text-primary' }}"
                    href="{{ route('admin.dashboard') }}">
                    <span class="material-symbols-outlined">dashboard</span>
                    <span>Dashboard</span>
                </a>

                <a class="flex items-center gap-3 px-4 py-3 rounded-xl font-semibold transition-all {{ request()->routeIs('admin.products*') ? 'bg-primary text-white font-bold' : 'text-[#5a3a3a] dark:text-gray-400 hover:bg-primary/5 hover:text-primary' }}"
                    href="{{ route('admin.products.index') }}">
                    <span class="material-symbols-outlined">restaurant_menu</span>
                    <span>Products</span>
                </a>

                <a class="flex items-center gap-3 px-4 py-3 rounded-xl font-semibold transition-all {{ request()->routeIs('admin.categories*') ? 'bg-primary text-white font-bold' : 'text-[#5a3a3a] dark:text-gray-400 hover:bg-primary/5 hover:text-primary' }}"
                    href="{{ route('admin.categories.index') }}">
                    <span class="material-symbols-outlined">category</span>
                    <span>Categories</span>
                </a>

                <a class="flex items-center gap-3 px-4 py-3 rounded-xl text-[#5a3a3a] dark:text-gray-400 hover:bg-primary/5 hover:text-primary transition-all font-semibold"
                    href="#" aria-disabled="true">
                    <span class="material-symbols-outlined">shopping_bag</span>
                    <span>Orders</span>
                </a>

                <a class="flex items-center gap-3 px-4 py-3 rounded-xl text-[#5a3a3a] dark:text-gray-400 hover:bg-primary/5 hover:text-primary transition-all font-semibold"
                    href="#" aria-disabled="true">
                    <span class="material-symbols-outlined">group</span>
                    <span>Customers</span>
                </a>

                <a class="flex items-center gap-3 px-4 py-3 rounded-xl text-[#5a3a3a] dark:text-gray-400 hover:bg-primary/5 hover:text-primary transition-all font-semibold"
                    href="#" aria-disabled="true">
                    <span class="material-symbols-outlined">bar_chart</span>
                    <span>Reports</span>
                </a>

                <a class="flex items-center gap-3 px-4 py-3 rounded-xl text-[#5a3a3a] dark:text-gray-400 hover:bg-primary/5 hover:text-primary transition-all font-semibold"
                    href="#" aria-disabled="true">
                    <span class="material-symbols-outlined">settings</span>
                    <span>Settings</span>
                </a>
            </nav>

            <div class="p-4 border-t border-[#f3e7e7] dark:border-[#3a2626]">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                        class="w-full flex items-center gap-3 px-4 py-3 rounded-xl text-red-600 hover:bg-red-50 dark:hover:bg-red-900/10 font-bold transition-all">
                        <span class="material-symbols-outlined">logout</span>
                        <span>Logout</span>
                    </button>
                </form>
            </div>
        </aside>

        <main class="flex-1 flex flex-col overflow-y-auto">
            <header
                class="h-30 bg-white/80 dark:bg-background-dark/80 backdrop-blur-md border-b border-[#f3e7e7] dark:border-[#3a2626] px-6 sm:px-12 flex items-center justify-between sticky top-0 z-30">
                <div class="flex items-center gap-4">
                    <button class="lg:hidden p-2 hover:bg-gray-100 dark:hover:bg-white/10 rounded-lg" type="button"
                        id="sidebarToggle">
                        <span class="material-symbols-outlined">menu</span>
                    </button>
                    <div class="flex flex-col">
                        @hasSection('breadcrumbs')
                            <div class="flex items-center gap-2 text-xs text-[#9a4c4c] dark:text-gray-500 font-bold uppercase tracking-wider">
                                @yield('breadcrumbs')
                            </div>
                        @else
                            <p class="text-xs text-[#9a4c4c] dark:text-gray-500 font-bold uppercase tracking-wider">
                            </p>
                        @endif
                        <h1 class="text-xl font-bold dark:text-white">@yield('pageTitle', 'Admin')</h1>
                    </div>
                </div>

                <div class="flex items-center gap-6">
                    <div class="hidden md:flex items-center relative group">
                        <span class="material-symbols-outlined absolute left-3 text-[#9a4c4c]">search</span>
                        <input
                            class="form-input w-64 rounded-xl border-none bg-background-light dark:bg-[#3a2626] dark:text-white pl-10 text-sm focus:ring-2 focus:ring-primary/50"
                            placeholder="@yield('searchPlaceholder', 'Search...')" type="text" />
                    </div>

                    <button class="p-2 text-[#5a3a3a] dark:text-gray-400 hover:bg-primary/5 rounded-full relative"
                        type="button">
                        <span class="material-symbols-outlined">notifications</span>
                        <span class="absolute top-1.5 right-1.5 w-2 h-2 bg-primary rounded-full"></span>
                    </button>

                    <div class="flex items-center gap-3 pl-6 border-l border-[#f3e7e7] dark:border-[#3a2626]">
                        <div class="text-right hidden sm:block">
                            <p class="text-sm font-bold dark:text-white leading-none">{{ auth()->user()->name ?? 'Admin' }}</p>
                            <p class="text-[10px] text-[#9a4c4c] dark:text-gray-500 font-bold uppercase mt-1">
                                Store Manager
                            </p>
                        </div>
                        <div
                            class="w-10 h-10 rounded-xl bg-cover bg-center border border-[#f3e7e7] dark:border-[#3a2626]"
                            style="background-image: url('https://lh3.googleusercontent.com/aida-public/AB6AXuAxvL8Pqh5Mhfwx07S6zBWK4AVKNbmGnbEjsu1IwdsawrRslD5Y0-YNL7DeUPRNGhlxN485vaS9FzG-YcoDmzetaozFOyOGdb2unl-Eg4kBsJZZLTX1yJtmJmEMi3zSUB2dFdVzG_Yq6MBIn5BwYV2HZ_vBuuU3d7UvZuFs_OsR53Vt14g4c-hg_gJ3zhm90XHKy23hSAd_V8PwJgMfyvBtN8bK2fjNJMvN4Ji-O3tEey170unW_TuQ3aIj_Nq3x-ZlmK1yHoWz7hc')">
                        </div>
                    </div>
                </div>
            </header>

            <div class="p-4 sm:p-8 space-y-6">
                @yield('content')
            </div>
        </main>
    </div>

    <button
        class="fixed bottom-6 right-6 w-12 h-12 bg-white dark:bg-[#3a2626] shadow-2xl rounded-full flex items-center justify-center text-[#1b0d0d] dark:text-white border border-[#f3e7e7] dark:border-transparent z-50 hover:scale-110 transition-transform"
        onclick="document.documentElement.classList.toggle('dark')" type="button" aria-label="Toggle dark mode">
        <span class="material-symbols-outlined dark:hidden">dark_mode</span>
        <span class="material-symbols-outlined hidden dark:block">light_mode</span>
    </button>

    <script>
        (function () {
            const toggle = document.getElementById('sidebarToggle');
            const sidebar = document.getElementById('adminSidebar');
            const overlay = document.getElementById('sidebarOverlay');
            if (!toggle || !sidebar) return;

            toggle.addEventListener('click', function () {
                sidebar.classList.toggle('hidden');
                overlay.classList.toggle('hidden');
            });
        })();
    </script>
</body>

</html>
