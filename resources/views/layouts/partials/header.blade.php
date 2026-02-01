
<header
    class="sticky top-0 z-50 bg-background-light/80 dark:bg-background-dark/80 backdrop-blur-md border-b border-solid border-[#f3e7e7] dark:border-[#3a2626] px-4 md:px-40 py-3">
    @php
        $cartCount = collect(session('cart', []))->sum('qty');
    @endphp
    <div class="flex items-center justify-between max-w-[1200px] mx-auto">
        <div class="flex items-center gap-8">
            <div class="flex items-center gap-2 text-primary">
                <span class="material-symbols-outlined text-3xl">ramen_dining</span>
                <h2 class="text-[#1b0d0d] dark:text-white text-xl font-extrabold leading-tight tracking-tight">
                    Bakso<span class="text-primary"> Asri</span></h2>
            </div>
            <nav class="hidden md:flex items-center gap-8">
                <a class="text-[#1b0d0d] dark:text-gray-300 text-sm font-semibold hover:text-primary transition-colors"
                    href="{{ route('home') }}">Home</a>                
                <a class="text-[#1b0d0d] dark:text-gray-300 text-sm font-semibold hover:text-primary transition-colors"
                    href="{{ route('menu.index') }}">Menu</a>
                <a class="text-[#1b0d0d] dark:text-gray-300 text-sm font-semibold hover:text-primary transition-colors"
                    href="{{ route('about.index') }}">About</a>
                <a class="text-[#1b0d0d] dark:text-gray-300 text-sm font-semibold hover:text-primary transition-colors"
                    href="{{ route('contact.index') }}">Contact</a>
            </nav>
        </div>
        <div class="flex flex-1 justify-end gap-4 items-center">
            <label class="hidden lg:flex items-center min-w-40 h-10 max-w-64 relative">
                <span class="material-symbols-outlined absolute left-3 text-[#9a4c4c]">search</span>
                <input
                    class="form-input w-full rounded-xl border-none bg-[#f3e7e7] dark:bg-[#3a2626] dark:text-white pl-10 text-sm focus:ring-2 focus:ring-primary/50"
                    placeholder="Search your favorite Bakso" value="" />
            </label>
            <button
                class="relative p-2 text-[#1b0d0d] dark:text-white hover:bg-primary/10 rounded-full transition-colors"
                type="button"
                onclick="window.location.href='{{ auth()->check() ? route('cart.index') : route('login') }}'">
                <span class="material-symbols-outlined">shopping_cart</span>
                @if ($cartCount > 0)
                    <span class="absolute top-0 right-0 bg-primary text-white text-[10px] font-bold px-1.5 py-0.5 rounded-full">{{ $cartCount }}</span>
                @endif
            </button>

            @guest
                <a href="{{ route('login') }}"
                    class="hidden sm:flex min-w-[100px] cursor-pointer items-center justify-center rounded-xl h-10 px-4 bg-primary text-white text-sm font-bold shadow-lg shadow-primary/20 hover:bg-primary/90 transition-all">
                    Sign In
                </a>
            @endguest

            @auth
                <div class="relative group hidden sm:flex">
                    <!-- User Icon Button -->
                    <button class="flex items-center gap-2 px-3 py-2 rounded-xl hover:bg-primary/10 transition-colors" type="button">
                        @if(auth()->user()->avatar)
                            <img src="{{ asset('storage/' . auth()->user()->avatar) }}" alt="{{ auth()->user()->name }}" class="w-8 h-8 rounded-full object-cover">
                        @else
                            <div class="w-8 h-8 rounded-full bg-primary/20 flex items-center justify-center">
                                <span class="material-symbols-outlined text-sm text-primary">person</span>
                            </div>
                        @endif
                        <span class="material-symbols-outlined text-[#1b0d0d] dark:text-white">expand_more</span>
                    </button>

                    <!-- Dropdown Menu -->
                    <div class="absolute right-0 mt-2 w-64 bg-white dark:bg-[#3a2626] rounded-xl shadow-lg border border-[#f3e7e7] dark:border-[#4a3232] opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 pt-0 overflow-hidden">
                        <!-- Header with user info -->
                        <div class="bg-primary/10 dark:bg-primary/20 px-4 py-3 border-b border-[#f3e7e7] dark:border-[#4a3232]">
                            <p class="text-sm font-bold text-[#1b0d0d] dark:text-white">{{ auth()->user()->name }}</p>
                            <p class="text-xs text-gray-600 dark:text-gray-400">{{ auth()->user()->email }}</p>
                        </div>

                        <!-- Menu Items -->
                        <div class="py-2">
                            @if(auth()->user()->hasRole('admin'))
                                <a href="{{ route('admin.dashboard') }}" class="block px-4 py-2 text-sm text-[#1b0d0d] dark:text-white hover:bg-primary/10 dark:hover:bg-primary/20 transition-colors">
                                    <span class="material-symbols-outlined align-text-bottom text-sm mr-2">dashboard</span>
                                    Go to Dashboard
                                </a>
                            @else
                                <a href="/user/dashboard" class="block px-4 py-2 text-sm text-[#1b0d0d] dark:text-white hover:bg-primary/10 dark:hover:bg-primary/20 transition-colors">
                                    <span class="material-symbols-outlined align-text-bottom text-sm mr-2">dashboard</span>
                                    Go to Dashboard
                                </a>
                            @endif
                        </div>

                        <!-- Divider -->
                        <div class="border-t border-[#f3e7e7] dark:border-[#4a3232]"></div>

                        <!-- Logout -->
                        <form method="POST" action="{{ route('logout') }}" class="block">
                            @csrf
                            <button type="submit" class="w-full text-left px-4 py-2 text-sm text-red-600 dark:text-red-400 hover:bg-red-50 dark:hover:bg-red-950/20 transition-colors">
                                <span class="material-symbols-outlined align-text-bottom text-sm mr-2">logout</span>
                                Logout
                            </button>
                        </form>
                    </div>
                </div>
            @endauth

            <!-- Hamburger Menu Mobile -->
            <div class="md:hidden relative group">
                <button class="p-2 text-[#1b0d0d] dark:text-white hover:bg-primary/10 rounded-xl transition-colors" type="button">
                    <span class="material-symbols-outlined">menu</span>
                </button>

                <!-- Mobile Menu Dropdown -->
                <div class="absolute right-0 mt-2 w-56 bg-white dark:bg-[#3a2626] rounded-xl shadow-lg border border-[#f3e7e7] dark:border-[#4a3232] opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 overflow-hidden z-50">
                    <!-- Navigation Links -->
                    <div class="py-2">
                        <a href="{{ route('home') }}" class="block px-4 py-2 text-sm text-[#1b0d0d] dark:text-white hover:bg-primary/10 dark:hover:bg-primary/20 transition-colors">
                            <span class="material-symbols-outlined align-text-bottom text-sm mr-2">home</span>
                            Home
                        </a>
                        <a href="{{ route('menu.index') }}" class="block px-4 py-2 text-sm text-[#1b0d0d] dark:text-white hover:bg-primary/10 dark:hover:bg-primary/20 transition-colors">
                            <span class="material-symbols-outlined align-text-bottom text-sm mr-2">restaurant_menu</span>
                            Menu
                        </a>
                        <a href="{{ route('about.index') }}" class="block px-4 py-2 text-sm text-[#1b0d0d] dark:text-white hover:bg-primary/10 dark:hover:bg-primary/20 transition-colors">
                            <span class="material-symbols-outlined align-text-bottom text-sm mr-2">info</span>
                            About
                        </a>
                        <a href="{{ route('contact.index') }}" class="block px-4 py-2 text-sm text-[#1b0d0d] dark:text-white hover:bg-primary/10 dark:hover:bg-primary/20 transition-colors">
                            <span class="material-symbols-outlined align-text-bottom text-sm mr-2">mail</span>
                            Contact
                        </a>
                    </div>

                    <div class="border-t border-[#f3e7e7] dark:border-[#4a3232]"></div>

                    <!-- Auth Section -->
                    @guest
                        <div class="py-2">
                            <a href="{{ route('login') }}" class="block px-4 py-2 text-sm text-primary font-semibold hover:bg-primary/10 transition-colors">
                                <span class="material-symbols-outlined align-text-bottom text-sm mr-2">login</span>
                                Sign In
                            </a>
                        </div>
                    @endguest

                    @auth
                        <div class="px-4 py-3 bg-primary/10 dark:bg-primary/20">
                            <p class="text-xs font-bold text-[#1b0d0d] dark:text-white">{{ auth()->user()->name }}</p>
                            <p class="text-xs text-gray-600 dark:text-gray-400">{{ auth()->user()->email }}</p>
                        </div>

                        <div class="py-2">
                            @if(auth()->user()->hasRole('admin'))
                                <a href="{{ route('admin.dashboard') }}" class="block px-4 py-2 text-sm text-[#1b0d0d] dark:text-white hover:bg-primary/10 dark:hover:bg-primary/20 transition-colors">
                                    <span class="material-symbols-outlined align-text-bottom text-sm mr-2">dashboard</span>
                                    Dashboard
                                </a>
                            @else
                                <a href="/user/dashboard" class="block px-4 py-2 text-sm text-[#1b0d0d] dark:text-white hover:bg-primary/10 dark:hover:bg-primary/20 transition-colors">
                                    <span class="material-symbols-outlined align-text-bottom text-sm mr-2">dashboard</span>
                                    Dashboard
                                </a>
                            @endif
                        </div>

                        <div class="border-t border-[#f3e7e7] dark:border-[#4a3232]"></div>

                        <form method="POST" action="{{ route('logout') }}" class="block">
                            @csrf
                            <button type="submit" class="w-full text-left px-4 py-2 text-sm text-red-600 dark:text-red-400 hover:bg-red-50 dark:hover:bg-red-950/20 transition-colors">
                                <span class="material-symbols-outlined align-text-bottom text-sm mr-2">logout</span>
                                Logout
                            </button>
                        </form>
                    @endauth
                </div>
            </div>
        </div>
    </div>
</header>

