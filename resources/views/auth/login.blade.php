@extends('layouts.app')

@section('title', 'Sign In - Bakso Asri')

@section('content')
<div class="w-full">
    <div class="max-w-[1200px] mx-auto px-4 md:px-10 py-10">
        <div class="flex flex-col md:flex-row min-h-[80vh] overflow-hidden rounded-3xl border border-[#f3e7e7] dark:border-[#3a2626] bg-white dark:bg-background-dark">
    <div class="hidden md:block md:w-1/2 relative overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-r from-black/60 to-transparent z-10"></div>
        <div class="absolute inset-0 bg-center bg-cover scale-105" style='background-image: url("https://lh3.googleusercontent.com/aida-public/AB6AXuBAC-BrbZFY0QT9gOacEmx7FQXs_7vVdiF4n2WeE-17rEJ6CZuwHUrOcJhQMKAlYPBFOIK2KzJJZBLqqgKISN4PdTVqY12g-MctFOrjV9YzE-yhvHgMXvwRGJQS6PcWnWMtn-Kt0mmESghQpbLNYqNdiqQVvrSwt0bZcBiHExrkq90Dbs6oKTNUXnIzb4pB_BIzwYbZbM6fBqBVl8PAmsoQb3gIhPfHUUPGxs-6JFBUauOvyFju0Zpa8f2ei_XOj2SWn6PA-C3RqPs");'>
        </div>
        <div class="absolute bottom-12 left-12 z-20 max-w-md">
            <div class="flex items-center gap-2 text-white mb-6">
                <span class="material-symbols-outlined text-4xl">ramen_dining</span>
                <h1 class="text-3xl font-extrabold tracking-tight">Bakso<span class="text-primary">Indo</span></h1>
            </div>
            <h2 class="text-white text-5xl font-black leading-tight mb-4">The Best Taste of Jakarta.</h2>
            <p class="text-white/80 text-lg font-medium">Join our community of 10k+ food lovers and get exclusive access to our secret menu items.</p>
        </div>
    </div>

    <div class="w-full md:w-1/2 flex items-center justify-center p-6 md:p-16 lg:p-24">
        <div class="w-full max-w-md space-y-8">
            <div class="flex md:hidden items-center justify-center gap-2 text-primary mb-8">
                <span class="material-symbols-outlined text-4xl">ramen_dining</span>
                <h2 class="text-[#1b0d0d] dark:text-white text-2xl font-extrabold">Bakso<span class="text-primary">Indo</span></h2>
            </div>

            <div class="text-left">
                <h2 class="text-3xl font-black text-[#1b0d0d] dark:text-white mb-2">Welcome Back</h2>
                <p class="text-[#9a4c4c] dark:text-gray-400 font-medium">Please enter your details to sign in.</p>
            </div>

            @if ($errors->any())
                <div class="rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-800 dark:border-red-900/40 dark:bg-red-900/20 dark:text-red-200">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}" class="space-y-6">
                @csrf

                <div>
                    <label class="block text-sm font-bold text-[#1b0d0d] dark:text-white mb-2" for="email">Email Address</label>
                    <div class="relative">
                        <span class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-gray-400">mail</span>
                        <input
                            class="block w-full h-14 pl-12 pr-4 bg-[#f3e7e7] dark:bg-[#3a2626] border-none rounded-xl text-sm focus:ring-2 focus:ring-primary/50 transition-all dark:text-white"
                            id="email"
                            name="email"
                            value="{{ old('email') }}"
                            placeholder="name@example.com"
                            type="email"
                            required
                            autofocus
                            autocomplete="username"
                        />
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-bold text-[#1b0d0d] dark:text-white mb-2" for="password">Password</label>
                    <div class="relative">
                        <span class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-gray-400">lock</span>
                        <input
                            class="block w-full h-14 pl-12 pr-12 bg-[#f3e7e7] dark:bg-[#3a2626] border-none rounded-xl text-sm focus:ring-2 focus:ring-primary/50 transition-all dark:text-white"
                            id="password"
                            name="password"
                            placeholder="••••••••"
                            type="password"
                            required
                            autocomplete="current-password"
                        />
                        <button class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-400 hover:text-primary" type="button" id="toggle-password" aria-label="Toggle password visibility">
                            <span class="material-symbols-outlined" id="toggle-password-icon">visibility</span>
                        </button>
                    </div>
                </div>

                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <input class="h-4 w-4 text-primary focus:ring-primary border-gray-300 rounded cursor-pointer" id="remember" name="remember" type="checkbox" {{ old('remember') ? 'checked' : '' }} />
                        <label class="ml-2 block text-sm font-semibold text-[#1b0d0d] dark:text-gray-300 cursor-pointer" for="remember">
                            Remember me
                        </label>
                    </div>

                    @if (Route::has('password.request'))
                        <a class="text-sm font-bold text-primary hover:text-red-700 transition-colors" href="{{ route('password.request') }}">Forgot Password?</a>
                    @endif
                </div>

                <button class="w-full h-14 bg-primary text-white text-lg font-bold rounded-xl shadow-xl shadow-primary/30 hover:bg-primary/90 hover:scale-[1.02] active:scale-95 transition-all" type="submit">
                    Sign In
                </button>
            </form>

            <div class="relative">
                <div class="absolute inset-0 flex items-center">
                    <div class="w-full border-t border-[#f3e7e7] dark:border-[#3a2626]"></div>
                </div>
                <div class="relative flex justify-center text-sm">
                    <span class="px-4 bg-white dark:bg-background-dark text-gray-500 font-medium">Or continue with</span>
                </div>
            </div>

            <button class="w-full h-14 bg-white dark:bg-[#3a2626] border-2 border-[#f3e7e7] dark:border-transparent flex items-center justify-center gap-3 rounded-xl hover:bg-gray-50 dark:hover:bg-[#4a3434] transition-all group" type="button" onclick="window.location.href='#'">
                <svg class="w-5 h-5" viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z" fill="#4285F4"></path>
                    <path d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z" fill="#34A853"></path>
                    <path d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l3.66-2.84z" fill="#FBBC05"></path>
                    <path d="M12 5.38c1.62 0 3.06.56 4.21 1.66l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z" fill="#EA4335"></path>
                </svg>
                <span class="text-[#1b0d0d] dark:text-white font-bold text-sm">Sign in with Google</span>
            </button>

            <p class="text-center text-[#9a4c4c] dark:text-gray-400 text-sm font-medium">
                Don't have an account?
                @if (Route::has('register'))
                    <a class="text-primary font-bold hover:underline" href="{{ route('register') }}">Register here</a>
                @else
                    <span class="text-primary font-bold">Register here</span>
                @endif
            </p>
        </div>
    </div>
</div>
        </div>
    </div>
</div>

<button class="fixed bottom-6 right-6 w-12 h-12 bg-white dark:bg-[#3a2626] shadow-xl rounded-full flex items-center justify-center text-[#1b0d0d] dark:text-white border border-[#f3e7e7] dark:border-transparent z-50" onclick="document.documentElement.classList.toggle('dark')" type="button" aria-label="Toggle dark mode">
    <span class="material-symbols-outlined dark:hidden">dark_mode</span>
    <span class="material-symbols-outlined hidden dark:block">light_mode</span>
</button>

<script>
    (function () {
        const toggleButton = document.getElementById('toggle-password');
        const passwordInput = document.getElementById('password');
        const icon = document.getElementById('toggle-password-icon');

        if (!toggleButton || !passwordInput || !icon) return;

        toggleButton.addEventListener('click', function () {
            const isPassword = passwordInput.type === 'password';
            passwordInput.type = isPassword ? 'text' : 'password';
            icon.textContent = isPassword ? 'visibility_off' : 'visibility';
        });
    })();
</script>
@endsection