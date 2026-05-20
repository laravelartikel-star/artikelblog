<x-guest-layout>
    <div class="min-h-screen flex flex-col justify-center items-center bg-[#FDFCFB] px-6">
        <a href="/" class="mb-10 text-2xl font-serif font-black text-slate-900 tracking-tighter">
            Jurnal<span class="text-terracotta">Kreatif.</span>
        </a>

        <div class="w-full max-w-[440px] bg-white rounded-[32px] shadow-warm border border-slate-100 p-10 md:p-12">
            <div class="text-center mb-10">
                <h2 style="font-family: 'Playfair Display', serif;" class="text-3xl font-bold text-slate-900 mb-2">Selamat Datang</h2>
                <p style="font-family: 'Plus Jakarta Sans', sans-serif;" class="text-sm text-slate-400">Masuk untuk mulai berbagi cerita hari ini.</p>
            </div>

            <form method="POST" action="{{ route('login') }}" class="space-y-6">
                @csrf

                <div class="space-y-2">
                    <label class="text-[11px] font-black uppercase tracking-widest text-slate-400 ml-1">Alamat Email</label>
                    <input type="email" name="email" :value="old('email')" required autofocus 
                        class="w-full px-5 py-4 bg-slate-50 border-none rounded-2xl focus:ring-2 focus:ring-terracotta/20 transition-all text-sm placeholder:text-slate-300"
                        placeholder="nama@email.com">
                    <x-input-error :messages="$errors->get('email')" class="mt-2" />
                </div>

                <div class="space-y-2">
                    <div class="flex justify-between items-center px-1">
                        <label class="text-[11px] font-black uppercase tracking-widest text-slate-400">Kata Sandi</label>
                        @if (Route::has('password.request'))
                            <a href="{{ route('password.request') }}" class="text-[10px] font-bold text-terracotta hover:underline">Lupa Sandi?</a>
                        @endif
                    </div>
                    <input type="password" name="password" required 
                        class="w-full px-5 py-4 bg-slate-50 border-none rounded-2xl focus:ring-2 focus:ring-terracotta/20 transition-all text-sm placeholder:text-slate-300"
                        placeholder="••••••••">
                    <x-input-error :messages="$errors->get('password')" class="mt-2" />
                </div>

                <div class="flex items-center">
                    <input id="remember_me" type="checkbox" name="remember" class="rounded border-slate-300 text-terracotta focus:ring-terracotta/20">
                    <label for="remember_me" class="ml-2 text-xs text-slate-500 font-medium cursor-pointer">Ingat saya di perangkat ini</label>
                </div>

                <button type="submit" 
                    class="w-full py-4 bg-slate-900 hover:bg-slate-800 text-white font-bold rounded-2xl shadow-lg shadow-slate-200 transition-all active:scale-[0.98]">
                    Masuk Sekarang
                </button>
            </form>

            <div class="mt-10 text-center">
                <p class="text-xs text-slate-400 font-medium">
                    Belum punya akun? 
                    <a href="{{ route('register') }}" class="text-terracotta font-bold hover:underline">Daftar Gratis</a>
                </p>
            </div>
        </div>
    </div>
</x-guest-layout>