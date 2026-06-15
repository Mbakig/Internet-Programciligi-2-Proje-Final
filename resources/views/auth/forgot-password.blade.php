<x-guest-layout>
    <div class="min-h-screen flex items-center justify-center bg-[#F7F1E5]">
        <div class="w-full max-w-md p-10 bg-white rounded-[3rem] shadow-2xl border border-[#E2C2BF]">
            
            <div class="text-center mb-10">
                <div class="inline-block bg-[#C1908B] p-4 rounded-2xl shadow-lg mb-4">
                    <i class="fa-solid fa-key text-white text-3xl"></i>
                </div>
                <h2 class="text-3xl font-extrabold text-slate-800 tracking-tighter uppercase text-center">Şifre Kurtarma</h2>
                <p class="text-[#C1908B] font-medium mt-4 italic text-sm leading-relaxed px-4">
                    Sorun değil. Bize e-posta adresinizi bildirin, size şifrenizi yenilemeniz için bir bağlantı gönderelim.
                </p>
            </div>

            <x-auth-session-status class="mb-6 bg-green-50 p-4 rounded-xl text-green-700 text-sm font-semibold border border-green-100" :status="session('status')" />

            <form method="POST" action="{{ route('password.email') }}" class="space-y-6">
                @csrf

                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2 ml-2">Kayıtlı E-posta Adresiniz</label>
                    <input type="email" name="email" :value="old('email')" class="w-full px-6 py-4 bg-[#F7F1E5] border-transparent rounded-2xl focus:border-[#C1908B] focus:ring-0 transition" required autofocus>
                    <x-input-error :messages="$errors->get('email')" class="mt-2" />
                </div>

                <div class="flex flex-col gap-4 mt-8">
                    <button type="submit" class="w-full py-5 bg-[#C1908B] text-white rounded-2xl font-extrabold shadow-xl shadow-rose-100 hover:brightness-110 transition duration-300 uppercase tracking-widest text-sm">
                        Sıfırlama Bağlantısı Gönder <i class="fa-solid fa-paper-plane ml-2"></i>
                    </button>

                    <a href="{{ route('login') }}" class="text-center text-sm text-slate-500 font-bold hover:text-[#C1908B] transition">
                        <i class="fa-solid fa-arrow-left mr-2"></i> Giriş Sayfasına Dön
                    </a>
                </div>
            </form>
        </div>
    </div>
</x-guest-layout>