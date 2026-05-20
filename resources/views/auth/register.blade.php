<x-guest-layout>
    <div class="min-h-screen flex flex-col justify-center items-center bg-[#FDFCFB] py-12 px-6">
        <div class="w-full max-w-[480px] bg-white rounded-[32px] shadow-warm border border-slate-100 p-10 md:p-12">
            <div class="text-center mb-10">
                <h2 style="font-family: 'Playfair Display', serif;" class="text-3xl font-bold text-slate-900 mb-2">Buat Akun</h2>
                <p style="font-family: 'Plus Jakarta Sans', sans-serif;" class="text-sm text-slate-400">Bergabunglah dengan komunitas penulis kreatif kami.</p>
            </div>

            <form method="POST" action="{{ route('register') }}" class="space-y-5">
                @csrf

                <div class="space-y-2">
                    <label class="text-[11px] font-black uppercase tracking-widest text-slate-400 ml-1">Nama Lengkap</label>
                    <input type="text" name="name" :value="old('name')" required autofocus 
                        class="w-full px-5 py-4 bg-slate-50 border-none rounded-2xl focus:ring-2 focus:ring-terracotta/20 transition-all text-sm"
                        placeholder="Joni Kreatif">
                </div>

                <div class="space-y-2">
                    <label class="text-[11px] font-black uppercase tracking-widest text-slate-400 ml-1">Email</label>
                    <input type="email" name="email" required 
                        class="w-full px-5 py-4 bg-slate-50 border-none rounded-2xl focus:ring-2 focus:ring-terracotta/20 transition-all text-sm"
                        placeholder="joni@email.com">
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="space-y-2">
                        <label class="text-[11px] font-black uppercase tracking-widest text-slate-400 ml-1">Kata Sandi</label>
                        <input type="password" name="password" required 
                            class="w-full px-5 py-4 bg-slate-50 border-none rounded-2xl focus:ring-2 focus:ring-terracotta/20 transition-all text-sm"
                            placeholder="••••••••">
                    </div>
                    <div class="space-y-2">
                        <label class="text-[11px] font-black uppercase tracking-widest text-slate-400 ml-1">Konfirmasi</label>
                        <input type="password" name="password_confirmation" required 
                            class="w-full px-5 py-4 bg-slate-50 border-none rounded-2xl focus:ring-2 focus:ring-terracotta/20 transition-all text-sm"
                            placeholder="••••••••">
                    </div>
                </div>

                <button type="submit" 
                    class="w-full mt-4 py-4 bg-terracotta hover:bg-terracotta/90 text-white font-bold rounded-2xl shadow-lg shadow-terracotta/20 transition-all active:scale-[0.98]">
                    Daftar Sekarang
                </button>
            </form>

            <p class="mt-8 text-center text-xs text-slate-400">
                Sudah punya akun? 
                <a href="{{ route('login') }}" class="text-slate-900 font-bold hover:underline">Masuk di sini</a>
            </p>
        </div>
    </div>
</x-guest-layout>