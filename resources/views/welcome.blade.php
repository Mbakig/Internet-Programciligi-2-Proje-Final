<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=1280">
    <title>Güven Psikoloji | Huzur ve Güvenin Adresi</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,800&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        body { font-family: 'Figtree', sans-serif; min-width: 1280px; background-color: #F7F1E5; scroll-behavior: smooth; }
        .bg-soft-rose { background-color: #C1908B; }
        .text-soft-rose { color: #C1908B; }
        .border-rose-light { border-color: #E2C2BF; }
        .bg-champagne { background-color: #F7F1E5; }
        
        .glass-nav {
            background: rgba(247, 241, 229, 0.9);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(193, 144, 139, 0.2);
        }

        .floating {
            animation: floating 3s ease-in-out infinite;
        }

        @keyframes floating {
            0% { transform: translateY(0px); }
            50% { transform: translateY(-20px); }
            100% { transform: translateY(0px); }
        }
    </style>
</head>
<body class="antialiased text-slate-800">

    {{-- Navigasyon --}}
    <nav class="fixed top-0 w-full z-50 glass-nav px-12 py-6">
        <div class="max-w-[1400px] mx-auto flex justify-between items-center">
            <div class="flex items-center gap-4">
                <div class="bg-soft-rose p-2.5 rounded-xl shadow-lg">
                    <i class="fa-solid fa-leaf text-white text-xl"></i>
                </div>
                <span class="text-2xl font-black tracking-tighter uppercase text-slate-800">GÜVEN PSİKOLOJİ</span>
            </div>
            
            <div class="flex items-center gap-8 font-bold text-[11px] uppercase tracking-widest">
                @auth
                    <a href="{{ url('/dashboard') }}" class="flex items-center gap-2 text-soft-rose hover:text-slate-900 transition-all">
                        <i class="fa-solid fa-gauge-high"></i> Panelime Git
                    </a>
                @else
                    <a href="{{ route('login') }}" class="text-slate-600 hover:text-soft-rose transition-all">Giriş Yap</a>
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="px-8 py-4 bg-soft-rose text-white rounded-2xl hover:brightness-110 shadow-lg transition-all active:scale-95">
                            Aramıza Katıl
                        </a>
                    @endif
                @endauth
            </div>
        </div>
    </nav>

    {{-- Hero Section --}}
    <header class="relative pt-48 pb-32 px-12 overflow-hidden">
        <div class="max-w-[1400px] mx-auto flex items-center justify-between">
            <div class="w-1/2 space-y-10">
                <div class="inline-flex items-center gap-3 px-5 py-2 bg-white border border-rose-light rounded-full text-[10px] font-black uppercase tracking-[0.2em] text-soft-rose shadow-sm">
                    Profesyonel Psikolojik Destek Merkezi
                </div>

                <h1 class="text-8xl font-black leading-none text-slate-800 tracking-tighter">
                    Ruhunuza İyi Gelecek <br>
                    <span class="text-soft-rose">Bir Dost Eli.</span>
                </h1>

                <p class="text-2xl text-slate-500 max-w-lg leading-relaxed font-medium italic">
                    Sıcak bir ortamda, tamamen size özel bir yolculuk. Güven Danışmanlık ile kendinizi keşfedin.
                </p>

                <div class="flex gap-6">
                    <a href="{{ route('register') }}" class="px-14 py-6 bg-soft-rose text-white rounded-[2rem] font-black uppercase text-xs tracking-widest shadow-2xl hover:brightness-110 transition-all">
                        Randevu Alalım
                    </a>
                    <a href="#nasil-calisir" class="px-14 py-6 bg-white border-2 border-rose-light text-soft-rose rounded-[2rem] font-black uppercase text-xs tracking-widest hover:bg-rose-50 transition-all">
                        Neler Yapıyoruz?
                    </a>
                </div>
            </div>

            {{-- Hareket Eden Kupa Görseli --}}
            <div class="w-1/2 flex justify-end relative">
                <div class="relative bg-white p-12 rounded-[5rem] shadow-2xl border border-rose-light floating">
                    <div class="bg-champagne w-[400px] h-[450px] rounded-[3.5rem] flex items-center justify-center border-2 border-dashed border-rose-light">
                        <i class="fa-solid fa-mug-hot text-soft-rose text-[160px] opacity-80"></i>
                    </div>
                </div>
            </div>
        </div>
    </header>

    {{-- SÜREÇ BÖLÜMÜ --}}
    <section id="nasil-calisir" class="bg-white py-40 px-12 rounded-t-[6rem] shadow-[0_-20px_50px_rgba(0,0,0,0.03)] relative z-10">
        <div class="max-w-[1400px] mx-auto">
            
            <div class="text-center mb-24 space-y-4">
                <span class="text-[#C1908B] font-black uppercase text-[10px] tracking-[0.4em]">Süreç Nasıl İşler?</span>
                <h2 class="text-6xl font-black text-slate-800 tracking-tighter">İyileşme Yolculuğunuz <br> <span class="text-[#C1908B]">3 Basit Adımda</span> Başlıyor</h2>
                <div class="w-24 h-1.5 bg-[#C1908B] mx-auto rounded-full opacity-20 mt-8"></div>
            </div>
            
            <div class="grid grid-cols-3 gap-12">
                
                {{-- Adım 1: Kayıt Ol --}}
                <div class="relative group p-12 bg-[#F7F1E5] rounded-[4rem] border border-[#E2C2BF] transition-all duration-500 hover:shadow-2xl hover:shadow-rose-100 hover:-translate-y-4">
                    <div class="absolute top-8 right-12 text-8xl font-black text-white opacity-50 group-hover:text-[#C1908B] group-hover:opacity-10 transition-all">01</div>
                    
                    <div class="relative z-10">
                        <div class="w-24 h-24 bg-white rounded-[2rem] shadow-xl flex items-center justify-center text-4xl text-[#C1908B] mb-12 group-hover:bg-[#C1908B] group-hover:text-white transition-all duration-500">
                            <i class="fa-solid fa-user-plus"></i>
                        </div>
                        <h3 class="text-3xl font-black text-slate-800 mb-6 tracking-tight uppercase">Kayıt Olun</h3>
                        <p class="text-lg text-slate-500 leading-relaxed font-medium italic">
                            Dakikalar içinde profilinizi oluşturun. Tüm bilgileriniz uçtan uca gizlilikle korunur.
                        </p>
                    </div>
                </div>
                
                {{-- Adım 2: Uzman Seç --}}
                <div class="relative group p-12 bg-[#F7F1E5] rounded-[4rem] border border-[#E2C2BF] transition-all duration-500 hover:shadow-2xl hover:shadow-rose-100 hover:-translate-y-4">
                    <div class="absolute top-8 right-12 text-8xl font-black text-white opacity-50 group-hover:text-[#C1908B] group-hover:opacity-10 transition-all">02</div>
                    
                    <div class="relative z-10">
                        <div class="w-24 h-24 bg-white rounded-[2rem] shadow-xl flex items-center justify-center text-4xl text-[#C1908B] mb-12 group-hover:bg-[#C1908B] group-hover:text-white transition-all duration-500">
                            <i class="fa-solid fa-comment-medical"></i>
                        </div>
                        <h3 class="text-3xl font-black text-slate-800 mb-6 tracking-tight uppercase">Uzman Seçin</h3>
                        <p class="text-lg text-slate-500 leading-relaxed font-medium italic">
                            Size en uygun uzmanı kadromuzdan bulun, özgeçmişini inceleyin ve kararınızı verin.
                        </p>
                    </div>
                </div>
                
                {{-- Adım 3: Seans Yap --}}
                <div class="relative group p-12 bg-[#F7F1E5] rounded-[4rem] border border-[#E2C2BF] transition-all duration-500 hover:shadow-2xl hover:shadow-rose-100 hover:-translate-y-4">
                    <div class="absolute top-8 right-12 text-8xl font-black text-white opacity-50 group-hover:text-[#C1908B] group-hover:opacity-10 transition-all">03</div>
                    
                    <div class="relative z-10">
                        <div class="w-24 h-24 bg-white rounded-[2rem] shadow-xl flex items-center justify-center text-4xl text-[#C1908B] mb-12 group-hover:bg-[#C1908B] group-hover:text-white transition-all duration-500">
                            <i class="fa-solid fa-mug-saucer"></i>
                        </div>
                        <h3 class="text-3xl font-black text-slate-800 mb-6 tracking-tight uppercase">Seans Yapın</h3>
                        <p class="text-lg text-slate-500 leading-relaxed font-medium italic">
                            Zamanı kendiniz için durdurun. Huzurlu bir ortamda profesyonel desteğin tadını çıkarın.
                        </p>
                    </div>
                </div>

            </div>
        </div>
    </section>

    {{-- Footer --}}
    <footer class="py-20 bg-slate-900 text-white">
        <div class="max-w-[1400px] mx-auto px-12 flex justify-between items-center text-center sm:text-left">
            <div class="flex items-center gap-4">
                <div class="bg-soft-rose p-2 rounded-lg">
                    <i class="fa-solid fa-leaf text-white text-sm"></i>
                </div>
                <span class="text-xl font-black tracking-tighter uppercase">GÜVEN PSİKOLOJİ</span>
            </div>
            
            <div class="text-[10px] font-bold text-slate-500 uppercase tracking-[0.4em]">
                &copy; 2026 Tüm Hakları Saklıdır. Ankara, Türkiye.
            </div>

            <div class="flex gap-6 text-xl text-slate-400">
                <i class="fa-brands fa-instagram hover:text-soft-rose transition-all cursor-pointer"></i>
                <i class="fa-brands fa-whatsapp hover:text-soft-rose transition-all cursor-pointer"></i>
            </div>
        </div>
    </footer>

</body>
</html>