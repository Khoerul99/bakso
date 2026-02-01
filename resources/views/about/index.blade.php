@extends('layouts.app')
@section('content')
    <main class="flex-1">
        <section class="max-w-[1200px] mx-auto px-4 md:px-10 py-16 md:py-24">
            <div class="flex flex-col lg:flex-row items-center gap-12 lg:gap-20">
                <div class="lg:w-1/2 order-2 lg:order-1">
                    <div class="relative">
                        <div class="absolute -top-6 -left-6 w-32 h-32 bg-primary/10 rounded-full blur-2xl"></div>
                        <div class="w-full aspect-[4/5] rounded-[2.5rem] overflow-hidden shadow-2xl relative z-10">
                            <div class="w-full h-full bg-center bg-cover"
                                style='background-image: url("https://lh3.googleusercontent.com/aida-public/AB6AXuDkqMh1AE_iPekUfHgmUBPuvvGrwudhJ6HhFQweXCxwyUJdyoANYmU7xHZeVYdc7Zh65SdabvVfAUDkBc0GuRZiKJ5_U-byYo59lkofMg2tSHkNuk_V1HurKIeCrmy1OKdepBnkFTLn8LnXvIgJW4ZMxPMK9SK9c85LW9TkUUabZzWQV6fnPfeCk6zN3Yc-uu4y-rC94Fi9OoW1PwTyzT_5jAYMdmIK-FKVHIQFT8A1RMroxEEoxMwGuvYisBL_xDl0NljD0ZDDza8");'>
                            </div>
                        </div>
                        <div
                            class="absolute -bottom-8 -right-8 bg-white dark:bg-[#3a2626] p-6 rounded-2xl shadow-xl z-20 border border-[#f3e7e7] dark:border-[#4a3434]">
                            <p class="text-primary text-4xl font-black italic">Est. 1995</p>
                            <p class="text-[#5a3a3a] dark:text-gray-300 font-bold uppercase tracking-widest text-xs mt-1">
                                Heritage &amp; Legacy</p>
                        </div>
                    </div>
                </div>
                <div class="lg:w-1/2 order-1 lg:order-2">
                    <h2 class="text-primary font-bold uppercase tracking-widest text-sm mb-4">Our Journey</h2>
                    <h1 class="text-[#1b0d0d] dark:text-white text-4xl md:text-5xl font-black leading-tight mb-6">
                        A Heritage of Flavor and Tradition.
                    </h1>
                    <div class="space-y-6 text-[#5a3a3a] dark:text-gray-400 text-lg leading-relaxed">
                        <p>
                            It all started in a small roadside stall in the heart of Solo, Central Java. Our founder, Pak
                            Budi, dedicated his life to perfecting the art of the Indonesian meatball—finding the exact
                            balance of premium beef, garlic, and secret spices.
                        </p>
                        <p>
                            Today, Bakso Asri brings that same passion to modern tables. We haven't changed the recipe since
                            1995 because we believe true authenticity is timeless. Every bowl we serve is a piece of
                            Indonesian history, crafted with love and served with a smile.
                        </p>
                    </div>
                    <div class="mt-10 flex gap-8 border-t border-[#f3e7e7] dark:border-[#3a2626] pt-10">
                        <div>
                            <p class="text-3xl font-black text-[#1b0d0d] dark:text-white">28+</p>
                            <p class="text-sm text-[#9a4c4c] font-medium uppercase tracking-wider">Years of Mastery</p>
                        </div>
                        <div>
                            <p class="text-3xl font-black text-[#1b0d0d] dark:text-white">50+</p>
                            <p class="text-sm text-[#9a4c4c] font-medium uppercase tracking-wider">Secret Spices</p>
                        </div>
                        <div>
                            <p class="text-3xl font-black text-[#1b0d0d] dark:text-white">1M+</p>
                            <p class="text-sm text-[#9a4c4c] font-medium uppercase tracking-wider">Bowls Served</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <section class="bg-white/50 dark:bg-[#1b0d0d]/30 py-20">
            <div class="max-w-[1200px] mx-auto px-4 md:px-10">
                <div class="text-center mb-16">
                    <h2 class="text-[#1b0d0d] dark:text-white text-3xl md:text-4xl font-black mb-4">Our Values</h2>
                    <p class="text-[#9a4c4c] dark:text-gray-400 font-medium">What makes every Bakso Asri bowl special</p>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    <div
                        class="bg-white dark:bg-[#3a2626] p-8 rounded-[2rem] border border-[#f3e7e7] dark:border-transparent hover:shadow-xl transition-all duration-300 group text-center">
                        <div
                            class="w-16 h-16 bg-primary/10 rounded-2xl flex items-center justify-center text-primary mb-6 mx-auto group-hover:scale-110 transition-transform">
                            <span class="material-symbols-outlined text-3xl">verified</span>
                        </div>
                        <h3 class="text-xl font-bold mb-4 dark:text-white">Authenticity</h3>
                        <p class="text-[#5a3a3a] dark:text-gray-400 text-sm leading-relaxed">
                            No shortcuts. We stick to traditional recipes and artisanal techniques passed down through
                            generations.
                        </p>
                    </div>
                    <div
                        class="bg-white dark:bg-[#3a2626] p-8 rounded-[2rem] border border-[#f3e7e7] dark:border-transparent hover:shadow-xl transition-all duration-300 group text-center">
                        <div
                            class="w-16 h-16 bg-orange-100 dark:bg-orange-900/30 rounded-2xl flex items-center justify-center text-orange-600 mb-6 mx-auto group-hover:scale-110 transition-transform">
                            <span class="material-symbols-outlined text-3xl">workspace_premium</span>
                        </div>
                        <h3 class="text-xl font-bold mb-4 dark:text-white">Premium Quality</h3>
                        <p class="text-[#5a3a3a] dark:text-gray-400 text-sm leading-relaxed">
                            We only use the finest grass-fed beef and farm-fresh ingredients. Quality is the core of every
                            bite.
                        </p>
                    </div>
                    <div
                        class="bg-white dark:bg-[#3a2626] p-8 rounded-[2rem] border border-[#f3e7e7] dark:border-transparent hover:shadow-xl transition-all duration-300 group text-center">
                        <div
                            class="w-16 h-16 bg-blue-100 dark:bg-blue-900/30 rounded-2xl flex items-center justify-center text-blue-600 mb-6 mx-auto group-hover:scale-110 transition-transform">
                            <span class="material-symbols-outlined text-3xl">groups</span>
                        </div>
                        <h3 class="text-xl font-bold mb-4 dark:text-white">Community</h3>
                        <p class="text-[#5a3a3a] dark:text-gray-400 text-sm leading-relaxed">
                            Food is about bringing people together. We support local farmers and treat every customer like
                            family.
                        </p>
                    </div>
                </div>
            </div>
        </section>
        <section class="max-w-[1200px] mx-auto px-4 md:px-10 py-24">
            <div class="flex flex-col md:flex-row justify-between items-end mb-12">
                <div class="max-w-xl">
                    <h2 class="text-[#1b0d0d] dark:text-white text-3xl md:text-4xl font-black mb-4">The Masters in Our
                        Kitchen</h2>
                    <p class="text-[#9a4c4c] dark:text-gray-400 font-medium">Meet the artisans who craft your favorite bowls
                        with precision and passion.</p>
                </div>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
                <div class="flex flex-col items-center text-center">
                    <div
                        class="w-48 h-48 rounded-full overflow-hidden mb-6 border-4 border-white dark:border-[#3a2626] shadow-lg">
                        <div class="w-full h-full bg-center bg-cover"
                            style='background-image: url("https://lh3.googleusercontent.com/aida-public/AB6AXuAxvL8Pqh5Mhfwx07S6zBWK4AVKNbmGnbEjsu1IwdsawrRslD5Y0-YNL7DeUPRNGhlxN485vaS9FzG-YcoDmzetaozFOyOGdb2unl-Eg4kBsJZZLTX1yJtmJmEMi3zSUB2dFdVzG_Yq6MBIn5BwYV2HZ_vBuuU3d7UvZuFs_OsR53Vt14g4c-hg_gJ3zhm90XHKy23hSAd_V8PwJgMfyvBtN8bK2fjNJMvN4Ji-O3tEey170unW_TuQ3aIj_Nq3x-ZlmK1yHoWz7hc");'>
                        </div>
                    </div>
                    <h4 class="text-lg font-bold dark:text-white">Ahmad Santoso</h4>
                    <p class="text-primary text-sm font-semibold mb-3">Head Chef</p>
                    <p class="text-[#5a3a3a] dark:text-gray-400 text-sm italic px-4">"Bakso is an art form. Every spice must
                        be in perfect harmony."</p>
                </div>
                <div class="flex flex-col items-center text-center">
                    <div
                        class="w-48 h-48 rounded-full overflow-hidden mb-6 border-4 border-white dark:border-[#3a2626] shadow-lg">
                        <div class="w-full h-full bg-center bg-cover"
                            style='background-image: url("https://lh3.googleusercontent.com/aida-public/AB6AXuAq6kb2b8er9rssUjG3pZacV_BolkqM7wlB7iovf0r_KqoucBZRyxzSBtEa2UldeB0r6-lBrwRBW21T45tc9FBiQR3vqkyPLB16YVlYXQOEp4j_AFBYbYcdrA5yBK1C1_ZCiDuzloycDdasM1rc7L5HawVdHiBB09SUyErt_OictmYA1Pv9Vfqz6_7isAyLXtTusY1yJmuVnscr5-C6bcIP1DI4vhLTxkSVijGgttQWq0_uy8JNnoVcnTSvvCNDD_Yoe9S-FZhlUlA");'>
                        </div>
                    </div>
                    <h4 class="text-lg font-bold dark:text-white">Siti Aminah</h4>
                    <p class="text-primary text-sm font-semibold mb-3">Quality Control</p>
                    <p class="text-[#5a3a3a] dark:text-gray-400 text-sm italic px-4">"I ensure every single meatball meets
                        the Bakso Asri gold standard."</p>
                </div>
                <div class="flex flex-col items-center text-center">
                    <div
                        class="w-48 h-48 rounded-full overflow-hidden mb-6 border-4 border-white dark:border-[#3a2626] shadow-lg">
                        <div class="w-full h-full bg-center bg-cover"
                            style='background-image: url("https://lh3.googleusercontent.com/aida-public/AB6AXuARbr3D-21LWoJRPLs_9Np6SLSCwj6-Y2UTjDo6_APoNgh2m4HYoLErIYZViiJ8Jkvh_rR9rmYVjlbRl6NqkTC2RPBKvQlATauh4ix0zgSssciiwLH65Wird3luNYWF1NNXKINLj_mgPE5fqq9WDKC432dD_unk9_aJMJN5nSpHtxBXRYlxz9uEZY-5YYlF8SG6X6MC85sv-CnI5_C-iqqPE3YVUCYfOSaVVJQwvM-Bh2M4owoTyM0DP8CuVRXqFba3SZMf_qcspaQ");'>
                        </div>
                    </div>
                    <h4 class="text-lg font-bold dark:text-white">Budi Raharjo</h4>
                    <p class="text-primary text-sm font-semibold mb-3">Founder &amp; Visionary</p>
                    <p class="text-[#5a3a3a] dark:text-gray-400 text-sm italic px-4">"Starting from a stall, dreaming of
                        feeding the world."</p>
                </div>
                <div class="flex flex-col items-center text-center">
                    <div
                        class="w-48 h-48 rounded-full overflow-hidden mb-6 border-4 border-white dark:border-[#3a2626] shadow-lg">
                        <div class="w-full h-full bg-center bg-cover"
                            style='background-image: url("https://lh3.googleusercontent.com/aida-public/AB6AXuBAC-BrbZFY0QT9gOacEmx7FQXs_7vVdiF4n2WeE-17rEJ6CZuwHUrOcJhQMKAlYPBFOIK2KzJJZBLqqgKISN4PdTVqY12g-MctFOrjV9YzE-yhvHgMXvwRGJQS6PcWnWMtn-Kt0mmESghQpbLNYqNdiqQVvrSwt0bZcBiHExrkq90Dbs6oKTNUXnIzb4pB_BIzwYbZbM6fBqBVl8PAmsoQb3gIhPfHUUPGxs-6JFBUauOvyFju0Zpa8f2ei_XOj2SWn6PA-C3RqPs");'>
                        </div>
                    </div>
                    <h4 class="text-lg font-bold dark:text-white">Dewi Lestari</h4>
                    <p class="text-primary text-sm font-semibold mb-3">Flavor Specialist</p>
                    <p class="text-[#5a3a3a] dark:text-gray-400 text-sm italic px-4">"Designing the spice blends that make
                        our soup unforgettable."</p>
                </div>
            </div>
        </section>
        <div class="max-w-[1200px] mx-auto px-4 md:px-10 py-16">
            <div
                class="bg-primary rounded-[2.5rem] p-8 md:p-16 flex flex-col items-center text-center text-white relative overflow-hidden shadow-2xl shadow-primary/40">
                <div class="absolute top-0 right-0 p-10 opacity-10">
                    <span class="material-symbols-outlined text-[200px]">ramen_dining</span>
                </div>
                <h2 class="text-3xl md:text-5xl font-black mb-6 z-10">Be Part of Our Story</h2>
                <p class="text-white/80 text-lg mb-10 max-w-2xl z-10 font-medium">Join our community to receive news about
                    our latest recipes, heritage stories, and exclusive offers.</p>
                <div class="flex flex-col sm:flex-row w-full max-w-md gap-4 z-10">
                    <input class="flex-1 rounded-xl border-none h-14 px-6 text-[#1b0d0d] focus:ring-4 focus:ring-white/30"
                        placeholder="Your email address" type="email" />
                    <button
                        class="bg-white text-primary px-8 h-14 rounded-xl font-bold hover:scale-105 transition-transform">Join
                        Us</button>
                </div>
            </div>
        </div>
    </main>
@endsection
