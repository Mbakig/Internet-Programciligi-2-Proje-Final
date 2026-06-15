<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Giriş Yap | Klinik Yönetimi</title>
    
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,700,800,900&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-['Figtree'] antialiased bg-[#F7F1E5] text-slate-800 selection:bg-[#C1908B] selection:text-white flex items-center justify-center min-h-screen p-4 md:p-8">

    {{-- Ana Kart Container --}}
    <div class="w-full max-w-5xl bg-white rounded-[3rem] shadow-2xl shadow-[#C1908B]/10 overflow-hidden flex flex-col md:flex-row border border-[#E2C2BF]/30">
        
        {{-- Sol Taraf (Gece Mavisi Banner) --}}
        <div class="w-full md:w-5/12 bg-slate-900 p-10 md:p-14 flex flex-col justify-between relative overflow-hidden">
            {{-- Arka plan ışıltısı --}}
            <div class="absolute top-[-20%] left-[-20%] w-72 h-72 bg-[#C1908B] opacity-30 blur-[80px] rounded-full pointer-events-none"></div>
            
            <div class="relative z-10">
                {{-- Logo ve Ana Sayfaya Dönüş --}}
                <a href="{{ url('/') }}" class="inline-flex items-center gap-3 text-white mb-16 hover:opacity-80 transition-opacity">
                    <div class="w-10 h-10 bg-white/10 rounded-xl flex items-center justify-center backdrop-blur-md border border-white/20">
                        <i class="fa-solid fa-leaf text-[#C1908B]"></i>
                    </div>
                    <span class="font-black text-xl tracking-tighter uppercase">Klinik<span class="text-[#C1908B]">Plus</span></span>
                </a>

                <h2 class="text-3xl md:text-4xl font-black text-white leading-tight tracking-tighter mb-4">
                    Tekrar <br><span class="text-[#C1908B] italic font-serif">Hoş Geldiniz.</span>
                </h2>
                <p class="text-slate-400 text-sm leading-relaxed italic">
                    Klinik süreçlerinizi yönetmek, danışanlarınızı takip etmek ve seanslarınızı planlamak için hesabınıza giriş yapın.
                </p>
            </div>

            <div class="relative z-10 mt-12 md:mt-0">
                <div class="flex -space-x-3 mb-4">
                    <div class="w-10 h-10 rounded-full border-2 border-slate-900 bg-slate-200 flex items-center justify-center text-[10px] font-black text-slate-500">A</div>
                    <div class="w-10 h-10 rounded-full border-2 border-slate-900 bg-[#C1908B]/50 flex items-center justify-center text-[10px] font-black text-white">B</div>
                    <div class="w-10 h-10 rounded-full border-2 border-slate-900 bg-slate-400 flex items-center justify-center text-[10px] font-black text-white">C</div>
                </div>
                <p class="text-[10px] text-slate-500 font-bold uppercase tracking-widest">Yüzlerce uzman ve danışan burada</p>
            </div>
        </div>

        {{-- Sağ Taraf (Giriş Formu) --}}
        <div class="w-full md:w-7/12 p-10 md:p-16 bg-white relative flex flex-col justify-center">
            <div class="max-w-sm mx-auto w-full">
                
                <h3 class="text-2xl font-black text-slate-800 tracking-tight mb-2">Hesabınıza Giriş Yapın</h3>
                <p class="text-slate-500 text-sm mb-8 font-medium">Henüz hesabınız yok mu? <a href="{{ route('register') }}" class="text-[#C1908B] font-bold hover:text-slate-900 transition-colors">Kayıt Olun</a></p>

                <x-auth-session-status class="mb-4" :status="session('status')" />

                <form method="POST" action="{{ route('login') }}" class="space-y-6">
                    @csrf

                    {{-- E-Posta --}}
                    <div>
                        <label for="email" class="block text-[10px] font-black text-slate-500 uppercase tracking-widest mb-2 ml-1">E-Posta Adresi</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 flex items-center pl-4 pointer-events-none text-slate-400">
                                <i class="fa-solid fa-envelope"></i>
                            </div>
                            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username" class="w-full bg-slate-50 border border-slate-200 text-slate-800 text-sm rounded-2xl focus:ring-[#C1908B] focus:border-[#C1908B] block pl-11 p-4 font-medium transition-all" placeholder="ornek@mail.com">
                        </div>
                        <x-input-error :messages="$errors->get('email')" class="mt-2 text-xs" />
                    </div>

                    {{-- Şifre --}}
                    <div>
                        <label for="password" class="block text-[10px] font-black text-slate-500 uppercase tracking-widest mb-2 ml-1">Şifre</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 flex items-center pl-4 pointer-events-none text-slate-400">
                                <i class="fa-solid fa-lock"></i>
                            </div>
                            <input id="password" type="password" name="password" required autocomplete="current-password" class="w-full bg-slate-50 border border-slate-200 text-slate-800 text-sm rounded-2xl focus:ring-[#C1908B] focus:border-[#C1908B] block pl-11 p-4 font-medium transition-all" placeholder="••••••••">
                        </div>
                        <x-input-error :messages="$errors->get('password')" class="mt-2 text-xs" />
                    </div>

                    {{-- Beni Hatırla & Şifremi Unuttum --}}
                    <div class="flex items-center justify-between">
                        <label for="remember_me" class="inline-flex items-center cursor-pointer group">
                            <input id="remember_me" type="checkbox" name="remember" class="rounded border-slate-300 text-[#C1908B] shadow-sm focus:ring-[#C1908B] cursor-pointer">
                            <span class="ml-2 text-xs font-bold text-slate-500 group-hover:text-slate-800 transition-colors">Beni Hatırla</span>
                        </label>

                        @if (Route::has('password.request'))
                            <a class="text-xs font-bold text-[#C1908B] hover:text-slate-900 transition-colors" href="{{ route('password.request') }}">
                                Şifremi Unuttum
                            </a>
                        @endif
                    </div>

                    {{-- Buton --}}
                    <div class="pt-4">
                        <button type="submit" class="w-full flex justify-center items-center gap-3 bg-[#C1908B] hover:bg-slate-900 text-white p-4 rounded-2xl text-[10px] font-black uppercase tracking-[0.2em] transition-all duration-300 shadow-xl shadow-[#C1908B]/20 hover:-translate-y-1">
                            Sisteme Giriş Yap <i class="fa-solid fa-arrow-right-to-bracket"></i>
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</body>
</html>