@extends('layouts.app')

@section('title', 'Register - Bakso Asri')

@section('content')
<div class="w-full">
    <div class="max-w-[1200px] mx-auto px-4 md:px-10 py-10">
        <div class="flex overflow-hidden rounded-3xl border border-[#f3e7e7] dark:border-[#3a2626] bg-white dark:bg-background-dark min-h-[80vh]">
            <div class="hidden lg:flex lg:w-1/2 relative overflow-hidden bg-primary items-center justify-center p-12">
                <div class="absolute inset-0 z-0">
                    <div class="absolute inset-0 bg-black/20 z-10"></div>
                    <div class="w-full h-full bg-cover bg-center" style='background-image: url("https://lh3.googleusercontent.com/aida-public/AB6AXuBAC-BrbZFY0QT9gOacEmx7FQXs_7vVdiF4n2WeE-17rEJ6CZuwHUrOcJhQMKAlYPBFOIK2KzJJZBLqqgKISN4PdTVqY12g-MctFOrjV9YzE-yhvHgMXvwRGJQS6PcWnWMtn-Kt0mmESghQpbLNYqNdiqQVvrSwt0bZcBiHExrkq90Dbs6oKTNUXnIzb4pB_BIzwYbZbM6fBqBVl8PAmsoQb3gIhPfHUUPGxs-6JFBUauOvyFju0Zpa8f2ei_XOj2SWn6PA-C3RqPs");'></div>
                </div>
                <div class="relative z-20 text-white max-w-lg">
                    <div class="flex items-center gap-2 mb-8">
                        <span class="material-symbols-outlined text-4xl">ramen_dining</span>
                        <h2 class="text-3xl font-extrabold tracking-tight italic">Bakso<span class="text-white opacity-80">Indo</span></h2>
                    </div>
                    <h1 class="text-5xl font-black leading-tight mb-6">Join the Bakso Revolution.</h1>
                    <p class="text-xl text-white/90 font-medium leading-relaxed mb-8">
                        Get exclusive access to secret recipes, member-only discounts, and the fastest delivery in town.
                    </p>
                    <div class="flex items-center gap-4">
                        <div class="flex -space-x-3">
                            <div class="w-12 h-12 rounded-full border-2 border-white/30 bg-cover bg-center" style='background-image: url("https://lh3.googleusercontent.com/aida-public/AB6AXuAxvL8Pqh5Mhfwx07S6zBWK4AVKNbmGnbEjsu1IwdsawrRslD5Y0-YNL7DeUPRNGhlxN485vaS9FzG-YcoDmzetaozFOyOGdb2unl-Eg4kBsJZZLTX1yJtmJmEMi3zSUB2dFdVzG_Yq6MBIn5BwYV2HZ_vBuuU3d7UvZuFs_OsR53Vt14g4c-hg_gJ3zhm90XHKy23hSAd_V8PwJgMfyvBtN8bK2fjNJMvN4Ji-O3tEey170unW_TuQ3aIj_Nq3x-ZlmK1yHoWz7hc");'></div>
                            <div class="w-12 h-12 rounded-full border-2 border-white/30 bg-cover bg-center" style='background-image: url("https://lh3.googleusercontent.com/aida-public/AB6AXuAq6kb2b8er9rssUjG3pZacV_BolkqM7wlB7iovf0r_KqoucBZRyxzSBtEa2UldeB0r6-lBrwRBW21T45tc9FBiQR3vqkyPLB16YVlYXQOEp4j_AFBYbYcdrA5yBK1C1_ZCiDuzloycDdasM1rc7L5HawVdHiBB09SUyErt_OictmYA1Pv9Vfqz6_7isAyLXtTusY1yJmuVnscr5-C6bcIP1DI4vhLTxkSVijGgttQWq0_uy8JNnoVcnTSvvCNDD_Yoe9S-FZhlUlA");'></div>
                            <div class="w-12 h-12 rounded-full border-2 border-white/30 bg-cover bg-center" style='background-image: url("https://lh3.googleusercontent.com/aida-public/AB6AXuARbr3D-21LWoJRPLs_9Np6SLSCwj6-Y2UTjDo6_APoNgh2m4HYoLErIYZViiJ8Jkvh_rR9rmYVjlbRl6NqkTC2RPBKvQlATauh4ix0zgSssciiwLH65Wird3luNYWF1NNXKINLj_mgPE5fqq9WDKC432dD_unk9_aJMJN5nSpHtxBXRYlxz9uEZY-5YYlF8SG6X6MC85sv-CnI5_C-iqqPE3YVUCYfOSaVVJQwvM-Bh2M4owoTyM0DP8CuVRXqFba3SZMf_qcspaQ");'></div>
                        </div>
                        <p class="text-sm font-semibold">Over 10,000 members enjoying fresh Bakso daily</p>
                    </div>
                </div>
            </div>

            <div class="w-full lg:w-1/2 flex items-center justify-center p-6 md:p-12 lg:p-20">
                <div class="w-full max-w-md">
                    <div class="lg:hidden flex items-center gap-2 text-primary mb-10">
                        <span class="material-symbols-outlined text-3xl">ramen_dining</span>
                        <h2 class="text-[#1b0d0d] dark:text-white text-xl font-extrabold tracking-tight">Bakso<span class="text-primary">Indo</span></h2>
                    </div>

                    <div class="mb-10">
                        <h2 class="text-3xl font-black text-[#1b0d0d] dark:text-white mb-2">Create Account</h2>
                        <p class="text-[#9a4c4c] dark:text-gray-400 font-medium">Please fill in your details to get started.</p>
                    </div>

                    @if ($errors->any())
                        <div class="mb-6 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-800 dark:border-red-900/40 dark:bg-red-900/20 dark:text-red-200">
                            {{ $errors->first() }}
                        </div>
                    @endif

                    <form method="POST" action="{{ route('register') }}" class="space-y-5">
                        @csrf

                        <div>
                            <label class="block text-sm font-bold text-[#1b0d0d] dark:text-gray-300 mb-2" for="fullname">Full Name</label>
                            <div class="relative">
                                <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-xl">person</span>
                                <input
                                    class="w-full h-12 pl-11 pr-4 rounded-xl border-none bg-[#f3e7e7] dark:bg-[#3a2626] dark:text-white text-sm focus:ring-2 focus:ring-primary/50"
                                    id="fullname"
                                    name="name"
                                    value="{{ old('name') }}"
                                    placeholder="John Doe"
                                    type="text"
                                    required
                                    autocomplete="name"
                                />
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-bold text-[#1b0d0d] dark:text-gray-300 mb-2" for="email">Email Address</label>
                            <div class="relative">
                                <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-xl">mail</span>
                                <input
                                    class="w-full h-12 pl-11 pr-4 rounded-xl border-none bg-[#f3e7e7] dark:bg-[#3a2626] dark:text-white text-sm focus:ring-2 focus:ring-primary/50"
                                    id="email"
                                    name="email"
                                    value="{{ old('email') }}"
                                    placeholder="hello@example.com"
                                    type="email"
                                    required
                                    autocomplete="username"
                                />
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-bold text-[#1b0d0d] dark:text-gray-300 mb-2" for="phone">Phone Number</label>
                            <div class="relative">
                                <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-xl">call</span>
                                <input
                                    class="w-full h-12 pl-11 pr-4 rounded-xl border-none bg-[#f3e7e7] dark:bg-[#3a2626] dark:text-white text-sm focus:ring-2 focus:ring-primary/50"
                                    id="phone"
                                    name="phone"
                                    value="{{ old('phone') }}"
                                    placeholder="+62 812 3456 7890"
                                    type="tel"
                                    autocomplete="tel"
                                />
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-bold text-[#1b0d0d] dark:text-gray-300 mb-2" for="password">Password</label>
                                <div class="relative">
                                    <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-xl">lock</span>
                                    <input
                                        class="w-full h-12 pl-11 pr-4 rounded-xl border-none bg-[#f3e7e7] dark:bg-[#3a2626] dark:text-white text-sm focus:ring-2 focus:ring-primary/50"
                                        id="password"
                                        name="password"
                                        placeholder="••••••••"
                                        type="password"
                                        required
                                        autocomplete="new-password"
                                    />
                                </div>
                            </div>

                            <div>
                                <label class="block text-sm font-bold text-[#1b0d0d] dark:text-gray-300 mb-2" for="confirm-password">Confirm Password</label>
                                <div class="relative">
                                    <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-xl">lock_reset</span>
                                    <input
                                        class="w-full h-12 pl-11 pr-4 rounded-xl border-none bg-[#f3e7e7] dark:bg-[#3a2626] dark:text-white text-sm focus:ring-2 focus:ring-primary/50"
                                        id="confirm-password"
                                        name="password_confirmation"
                                        placeholder="••••••••"
                                        type="password"
                                        required
                                        autocomplete="new-password"
                                    />
                                </div>
                            </div>
                        </div>

                        <div class="flex items-start gap-3 py-2">
                            <div class="flex items-center h-5">
                                <input class="w-5 h-5 rounded border-none bg-[#f3e7e7] dark:bg-[#3a2626] text-primary focus:ring-primary/50 transition-colors" id="terms" name="terms" type="checkbox" />
                            </div>
                            <label class="text-sm font-medium text-[#5a3a3a] dark:text-gray-400" for="terms">
                                I agree to the <a class="text-primary hover:underline font-bold" href="#">Terms &amp; Conditions</a> and Privacy Policy.
                            </label>
                        </div>

                        <button class="w-full bg-primary text-white h-14 rounded-xl font-bold text-lg shadow-xl shadow-primary/30 hover:bg-primary/90 hover:scale-[1.02] transition-all duration-300 mt-4" type="submit">
                            Create Account
                        </button>

                        <div class="relative py-4">
                            <div class="absolute inset-0 flex items-center">
                                <div class="w-full border-t border-[#f3e7e7] dark:border-[#3a2626]"></div>
                            </div>
                            <div class="relative flex justify-center text-xs uppercase">
                                <span class="bg-white dark:bg-background-dark px-2 text-gray-400 font-bold">Or register with</span>
                            </div>
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                            <button class="flex items-center justify-center h-12 rounded-xl border border-[#f3e7e7] dark:border-[#3a2626] bg-white dark:bg-background-dark hover:bg-gray-50 dark:hover:bg-[#3a2626] transition-colors gap-2 font-bold text-sm" type="button" onclick="window.location.href='#'">
                                <svg class="w-5 h-5" viewBox="0 0 24 24" aria-hidden="true">
                                    <path d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z" fill="#4285F4"></path>
                                    <path d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z" fill="#34A853"></path>
                                    <path d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z" fill="#FBBC05"></path>
                                    <path d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z" fill="#EA4335"></path>
                                </svg>
                                Google
                            </button>
                            <button class="flex items-center justify-center h-12 rounded-xl border border-[#f3e7e7] dark:border-[#3a2626] bg-white dark:bg-background-dark hover:bg-gray-50 dark:hover:bg-[#3a2626] transition-colors gap-2 font-bold text-sm" type="button" onclick="window.location.href='#'">
                                <span class="material-symbols-outlined text-blue-600">social_leaderboard</span>
                                Facebook
                            </button>
                        </div>

                        <p class="text-center text-[#5a3a3a] dark:text-gray-400 font-medium mt-8">
                            Already have an account?
                            <a class="text-primary font-bold hover:underline" href="{{ route('login') }}">Sign In</a>
                        </p>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<button class="fixed bottom-6 right-6 w-12 h-12 bg-white dark:bg-[#3a2626] shadow-xl rounded-full flex items-center justify-center text-[#1b0d0d] dark:text-white border border-[#f3e7e7] dark:border-transparent z-50 hover:scale-110 transition-transform" onclick="document.documentElement.classList.toggle('dark')" type="button" aria-label="Toggle dark mode">
    <span class="material-symbols-outlined dark:hidden">dark_mode</span>
    <span class="material-symbols-outlined hidden dark:block">light_mode</span>
</button>
@endsection