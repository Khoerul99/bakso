@extends('layouts.app')
@section('content')
    <main class="flex-1">
        <div class="max-w-[1200px] mx-auto px-4 md:px-10 py-12 md:py-20">
            <div class="text-center mb-16">
                <h1 class="text-4xl md:text-5xl font-black mb-4">Get in <span class="text-primary">Touch</span></h1>
                <p class="text-[#5a3a3a] dark:text-gray-400 text-lg max-w-2xl mx-auto">Have a question about our menu,
                    delivery, or catering services? We're here to help you enjoy the best Bakso experience.</p>
            </div>
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 lg:gap-20">
                <div class="space-y-10">
                    <div class="space-y-8">
                        <div class="flex gap-4">
                            <div
                                class="w-12 h-12 shrink-0 bg-primary/10 text-primary rounded-xl flex items-center justify-center">
                                <span class="material-symbols-outlined">location_on</span>
                            </div>
                            <div>
                                <h4 class="font-bold text-lg mb-1">Our Location</h4>
                                <p class="text-[#5a3a3a] dark:text-gray-400">123 Street Spice Market, Jakarta Selatan
                                    12150<br />Jakarta, Indonesia</p>
                            </div>
                        </div>
                        <div class="flex gap-4">
                            <div
                                class="w-12 h-12 shrink-0 bg-primary/10 text-primary rounded-xl flex items-center justify-center">
                                <span class="material-symbols-outlined">call</span>
                            </div>
                            <div>
                                <h4 class="font-bold text-lg mb-1">Phone Number</h4>
                                <p class="text-[#5a3a3a] dark:text-gray-400">+62 21 555 0123</p>
                                <p class="text-[#5a3a3a] dark:text-gray-400">+62 812 3456 7890</p>
                            </div>
                        </div>
                        <div class="flex gap-4">
                            <div
                                class="w-12 h-12 shrink-0 bg-primary/10 text-primary rounded-xl flex items-center justify-center">
                                <span class="material-symbols-outlined">mail</span>
                            </div>
                            <div>
                                <h4 class="font-bold text-lg mb-1">Email Address</h4>
                                <p class="text-[#5a3a3a] dark:text-gray-400">hello@Bakso Asri.com</p>
                                <p class="text-[#5a3a3a] dark:text-gray-400">support@Bakso Asri.com</p>
                            </div>
                        </div>
                    </div>
                    <div
                        class="relative w-full aspect-video rounded-3xl overflow-hidden border border-[#f3e7e7] dark:border-[#3a2626] shadow-xl">
                        <div
                            class="absolute inset-0 bg-[#e5e7eb] dark:bg-[#2d1a1a] flex flex-col items-center justify-center text-center p-6">
                            <span class="material-symbols-outlined text-5xl text-primary/40 mb-4">map</span>
                            <p class="text-sm font-bold text-[#5a3a3a] dark:text-gray-500 uppercase tracking-widest">Google
                                Maps Integration</p>
                            <p class="text-xs text-[#9a4c4c] dark:text-gray-600 mt-2">123 Street Spice Market, Jakarta
                                Selatan</p>
                        </div>
                        <div class="absolute inset-0 bg-cover bg-center opacity-40 mix-blend-multiply dark:mix-blend-overlay"
                            style="background-image: url('https://lh3.googleusercontent.com/aida-public/AB6AXuD0e0vLFW4JqSEyIBWzRFBk4kTVHVRF4FRvp7VMg61ZFz9QVzrS2IC-3BlTHUpmWyAfQw3LwZq-rXSGT_sTyXq6pAzQcuFpxLXY3zB1rIfIw5MVl23S4Ztv-hk-fTpOYX4WZpqlvQaqJMQrM0WK16uWvO_iRZzlGb00vxah-Bj3p-a5uYh6oV-14HyduKyMu-wWDW--v-HG6hwJY_YILxGbyiXA9hOtFZlnSt3MWFZXa6nN9RE7EenhBjxgDsecCgPfP6lyO7kYWxs');">
                        </div>
                    </div>
                    <div class="pt-6 border-t border-[#f3e7e7] dark:border-[#3a2626]">
                        <h4 class="font-bold text-sm uppercase tracking-widest text-[#9a4c4c] mb-6">Follow Our Kitchen</h4>
                        <div class="flex gap-4">
                            <a class="w-12 h-12 rounded-xl bg-white dark:bg-[#3a2626] border border-[#f3e7e7] dark:border-transparent flex items-center justify-center text-[#1b0d0d] dark:text-white hover:bg-primary hover:text-white hover:border-primary transition-all shadow-sm"
                                href="#">
                                <span class="material-symbols-outlined">public</span>
                            </a>
                            <a class="w-12 h-12 rounded-xl bg-white dark:bg-[#3a2626] border border-[#f3e7e7] dark:border-transparent flex items-center justify-center text-[#1b0d0d] dark:text-white hover:bg-primary hover:text-white hover:border-primary transition-all shadow-sm"
                                href="#">
                                <span class="material-symbols-outlined">share_reviews</span>
                            </a>
                            <a class="w-12 h-12 rounded-xl bg-white dark:bg-[#3a2626] border border-[#f3e7e7] dark:border-transparent flex items-center justify-center text-[#1b0d0d] dark:text-white hover:bg-primary hover:text-white hover:border-primary transition-all shadow-sm"
                                href="#">
                                <span class="material-symbols-outlined">photo_camera</span>
                            </a>
                            <a class="w-12 h-12 rounded-xl bg-white dark:bg-[#3a2626] border border-[#f3e7e7] dark:border-transparent flex items-center justify-center text-[#1b0d0d] dark:text-white hover:bg-primary hover:text-white hover:border-primary transition-all shadow-sm"
                                href="#">
                                <span class="material-symbols-outlined">video_library</span>
                            </a>
                        </div>
                    </div>
                </div>
                <div
                    class="bg-white dark:bg-background-dark/40 p-8 md:p-10 rounded-[2rem] border border-[#f3e7e7] dark:border-[#3a2626] shadow-2xl">
                    <form class="space-y-6">
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                            <div class="space-y-2">
                                <label class="text-sm font-bold text-[#1b0d0d] dark:text-gray-300 ml-1">Full Name</label>
                                <input
                                    class="w-full h-14 rounded-xl border-none bg-[#f3e7e7] dark:bg-[#3a2626] dark:text-white px-5 text-sm focus:ring-2 focus:ring-primary/50 transition-all"
                                    placeholder="John Doe" type="text" />
                            </div>
                            <div class="space-y-2">
                                <label class="text-sm font-bold text-[#1b0d0d] dark:text-gray-300 ml-1">Email
                                    Address</label>
                                <input
                                    class="w-full h-14 rounded-xl border-none bg-[#f3e7e7] dark:bg-[#3a2626] dark:text-white px-5 text-sm focus:ring-2 focus:ring-primary/50 transition-all"
                                    placeholder="john@example.com" type="email" />
                            </div>
                        </div>
                        <div class="space-y-2">
                            <label class="text-sm font-bold text-[#1b0d0d] dark:text-gray-300 ml-1">Subject</label>
                            <select
                                class="w-full h-14 rounded-xl border-none bg-[#f3e7e7] dark:bg-[#3a2626] dark:text-white px-5 text-sm focus:ring-2 focus:ring-primary/50 transition-all">
                                <option>General Inquiry</option>
                                <option>Catering Service</option>
                                <option>Order Support</option>
                                <option>Feedback</option>
                            </select>
                        </div>
                        <div class="space-y-2">
                            <label class="text-sm font-bold text-[#1b0d0d] dark:text-gray-300 ml-1">Message</label>
                            <textarea
                                class="w-full rounded-xl border-none bg-[#f3e7e7] dark:bg-[#3a2626] dark:text-white px-5 py-4 text-sm focus:ring-2 focus:ring-primary/50 transition-all resize-none"
                                placeholder="Tell us what's on your mind..." rows="5"></textarea>
                        </div>
                        <button
                            class="w-full h-14 bg-primary text-white font-bold rounded-xl shadow-lg shadow-primary/30 hover:bg-primary/90 hover:-translate-y-0.5 transition-all flex items-center justify-center gap-2"
                            type="submit">
                            <span class="material-symbols-outlined">send</span>
                            Send Message
                        </button>
                    </form>
                    <p class="mt-6 text-center text-xs text-[#9a4c4c] dark:text-gray-500">
                        By sending this message, you agree to our <a class="underline" href="#">Privacy Policy</a>.
                    </p>
                </div>
            </div>
        </div>
    </main>
@endsection
