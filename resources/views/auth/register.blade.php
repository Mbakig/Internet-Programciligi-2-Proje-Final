<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Kayıt Ol | Klinik Yönetimi</title>
    
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,700,800,900&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-['Figtree'] antialiased bg-[#F7F1E5] text-slate-800 selection:bg-[#C1908B] selection:text-white flex items-center justify-center min-h-screen p-4 md:p-8">

    {{-- Ana Kart Container --}}
    <div class="w-full max-w-5xl bg-white rounded-[3rem] shadow-2xl shadow-[#C1908B]/10 overflow-hidden flex flex-col md:flex-row-reverse border border-[#E2C2BF]/30">
        
        {{-- Sağ Taraf (Krem/Rose Banner - Kayıt ekranına özel farklı bir hava) --}}
        <div class="w-full md:w-5/12 bg-[#C1908B] p-10 md:p-14 flex flex-col justify-between relative overflow-hidden">
            {{-- Arka plan ışıltısı --}}
            <div class="absolute bottom-[-20%] right-[-20%] w-80 h-80 bg-white opacity-20 blur-[80px] rounded-full pointer-events-none"></div>
            
            <div class="relative z-10">
                {{-- Logo ve Ana Sayfaya Dönüş --}}
                <a href="{{ url('/') }}" class="inline-flex items-center gap-3 text-white mb-16 hover:opacity-80 transition-opacity">
                    <div class="w-10 h-10 bg-white/20 rounded-xl flex items-center justify-center backdrop-blur-md border border-white/30">
                        <i class="fa-solid fa-leaf text-white"></i>
                    </div>
                    <span class="font-black text-xl tracking-tighter uppercase">Klinik<span class="text-slate-900">Plus</span></span>
                </a>

                <h2 class="text-3xl md:text-4xl font-black text-white leading-tight tracking-tighter mb-4">
                    Aramıza <br><span class="text-slate-900 italic font-serif">Katılın.</span>
                </h2>
                <p class="text-white/80 text-sm leading-relaxed italic">
                    İyileşme yolculuğunuza başlamak veya klinik kadromuzda yer alarak danışanlarınıza ulaşmak için ilk adımı atın.
                </p>
            </div>

            <div class="relative z-10 mt-12 md:mt-0">
                <div class="bg-white/10 backdrop-blur-sm border border-white/20 p-5 rounded-2xl">
                    <div class="flex items-center gap-3 mb-2">
                        <i class="fa-solid fa-shield-halved text-white text-xl"></i>
                        <h4 class="text-white font-black tracking-tight text-sm">KVKK Uyumlu Altyapı</h4>
                    </div>
                    <p class="text-white/70 text-[10px] uppercase tracking-widest font-bold">Tüm verileriniz uçtan uca şifrelenir ve güvende tutulur.</p>
                </div>
            </div>
        </div>

        {{-- Sol Taraf (Kayıt Formu) --}}
        <div class="w-full md:w-7/12 p-8 md:p-12 lg:p-16 bg-white relative flex flex-col justify-center">
            <div class="max-w-md mx-auto w-full">
                
                <h3 class="text-2xl font-black text-slate-800 tracking-tight mb-2">Yeni Hesap Oluştur</h3>
                <p class="text-slate-500 text-sm mb-8 font-medium">Zaten bir hesabınız var mı? <a href="{{ route('login') }}" class="text-[#C1908B] font-bold hover:text-slate-900 transition-colors">Giriş Yapın</a></p>

                <form method="POST" action="{{ route('register') }}" class="space-y-5">
                    @csrf

                    {{-- İkili Grid (Ad Soyad ve Hesap Türü) --}}
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        {{-- Ad Soyad --}}
                        <div>
                            <label for="name" class="block text-[10px] font-black text-slate-500 uppercase tracking-widest mb-2 ml-1">Ad Soyad</label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 flex items-center pl-4 pointer-events-none text-slate-400">
                                    <i class="fa-solid fa-user"></i>
                                </div>
                                <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name" class="w-full bg-slate-50 border border-slate-200 text-slate-800 text-sm rounded-2xl focus:ring-[#C1908B] focus:border-[#C1908B] block pl-11 p-3.5 font-medium transition-all" placeholder="Adınız Soyadınız">
                            </div>
                            <x-input-error :messages="$errors->get('name')" class="mt-2 text-xs" />
                        </div>

                        {{-- Hesap Türü (Rol) --}}
                        <div>
                            <label for="role" class="block text-[10px] font-black text-slate-500 uppercase tracking-widest mb-2 ml-1">Hesap Türü</label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 flex items-center pl-4 pointer-events-none text-slate-400">
                                    <i class="fa-solid fa-id-badge"></i>
                                </div>
                                <select id="role" name="role" required class="w-full bg-slate-50 border border-slate-200 text-slate-800 text-sm rounded-2xl focus:ring-[#C1908B] focus:border-[#C1908B] block pl-11 p-3.5 font-bold appearance-none transition-all cursor-pointer">
                                    <option value="client">Klinik Danışanı</option>
                                    <option value="psychologist">Klinik Uzmanı</option>
                                </select>
                                <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-4 text-slate-400">
                                    <i class="fa-solid fa-chevron-down text-xs"></i>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- E-Posta --}}
                    <div>
                        <label for="email" class="block text-[10px] font-black text-slate-500 uppercase tracking-widest mb-2 ml-1">E-Posta Adresi</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 flex items-center pl-4 pointer-events-none text-slate-400">
                                <i class="fa-solid fa-envelope"></i>
                            </div>
                            <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="username" class="w-full bg-slate-50 border border-slate-200 text-slate-800 text-sm rounded-2xl focus:ring-[#C1908B] focus:border-[#C1908B] block pl-11 p-3.5 font-medium transition-all" placeholder="ornek@mail.com">
                        </div>
                        <x-input-error :messages="$errors->get('email')" class="mt-2 text-xs" />
                    </div>

                    {{-- Şifreler Grid --}}
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        {{-- Şifre --}}
                        <div>
                            <label for="password" class="block text-[10px] font-black text-slate-500 uppercase tracking-widest mb-2 ml-1">Şifre</label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 flex items-center pl-4 pointer-events-none text-slate-400">
                                    <i class="fa-solid fa-lock"></i>
                                </div>
                                <input id="password" type="password" name="password" required autocomplete="new-password" class="w-full bg-slate-50 border border-slate-200 text-slate-800 text-sm rounded-2xl focus:ring-[#C1908B] focus:border-[#C1908B] block pl-11 p-3.5 font-medium transition-all" placeholder="••••••••">
                            </div>
                            <x-input-error :messages="$errors->get('password')" class="mt-2 text-xs" />
                        </div>

                        {{-- Şifre Tekrar --}}
                        <div>
                            <label for="password_confirmation" class="block text-[10px] font-black text-slate-500 uppercase tracking-widest mb-2 ml-1">Şifre Tekrar</label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 flex items-center pl-4 pointer-events-none text-slate-400">
                                    <i class="fa-solid fa-check-double"></i>
                                </div>
                                <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password" class="w-full bg-slate-50 border border-slate-200 text-slate-800 text-sm rounded-2xl focus:ring-[#C1908B] focus:border-[#C1908B] block pl-11 p-3.5 font-medium transition-all" placeholder="••••••••">
                            </div>
                            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2 text-xs" />
                        </div>
                    </div>

                    {{-- Buton --}}
                    <div class="pt-4">
                        <button type="submit" class="w-full flex justify-center items-center gap-3 bg-slate-900 hover:bg-[#C1908B] text-white p-4 rounded-2xl text-[10px] font-black uppercase tracking-[0.2em] transition-all duration-300 shadow-xl shadow-slate-900/20 hover:-translate-y-1">
                            Kayıt Ol ve Başla <i class="fa-solid fa-user-plus"></i>
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</body>
</html>