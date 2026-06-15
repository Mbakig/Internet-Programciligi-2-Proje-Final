<x-app-layout>
    {{-- Sıcak Krem Arka Plan --}}
    <div class="min-h-screen bg-[#F7F1E5] pb-16 pt-8">

        {{-- Ana İçerik --}}
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-12">

            @php
                $u = auth()->user();
                $isPsy = ($u && $u->role === 'psychologist');
            @endphp

            {{-- 1. Karşılama Banner'ı --}}
            <div class="relative bg-slate-900 rounded-[3rem] p-10 md:p-16 shadow-2xl shadow-slate-900/20 overflow-hidden flex flex-col md:flex-row items-center justify-between gap-10 border border-slate-800">
                <div class="absolute right-0 top-0 w-[600px] h-[600px] bg-[#C1908B] opacity-20 blur-[130px] rounded-full pointer-events-none -mr-40 -mt-40"></div>

                <div class="relative z-10 w-full md:w-2/3 space-y-6 text-center md:text-left">
                    <span class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-white/10 text-white text-[10px] font-black uppercase tracking-[0.3em] border border-white/10 backdrop-blur-md">
                        <span class="w-2 h-2 rounded-full bg-[#C1908B] animate-pulse"></span>
                        {{ $isPsy ? 'Uzman Portalı' : 'Danışan Portalı' }}
                    </span>
                    <h1 class="text-4xl md:text-6xl font-black text-white tracking-tighter leading-tight">
                        Hoş Geldiniz, <br> <span class="text-[#C1908B] italic font-serif">{{ $u->name }}</span>
                    </h1>
                    <p class="text-slate-400 text-sm md:text-base font-medium max-w-xl leading-relaxed italic mx-auto md:mx-0">
                        {{ $isPsy ? 'Danışan randevularınızı ve klinik süreçlerinizi yönetmek için her şey hazır.' : 'Ruh sağlığınız için ilk adımı atın. Uzmanlarımızı inceleyin ve seanslarınızı planlayın.' }}
                    </p>
                </div>

                @if($isPsy)
                <div class="relative z-10 w-full md:w-auto flex justify-center md:justify-end gap-5">
                    <div class="bg-white/10 backdrop-blur-md border border-white/10 rounded-[2rem] p-6 text-center min-w-[140px] shadow-2xl transition-transform hover:scale-105">
                        <div class="text-5xl font-black text-[#C1908B]">{{ $myAppointments->where('status', 'pending')->count() }}</div>
                        <div class="text-[10px] font-black text-slate-300 uppercase tracking-widest mt-3">Bekleyen</div>
                    </div>
                    <div class="bg-white/10 backdrop-blur-md border border-white/10 rounded-[2rem] p-6 text-center min-w-[140px] shadow-2xl transition-transform hover:scale-105">
                        <div class="text-5xl font-black text-white">{{ $myAppointments->where('status', 'approved')->count() }}</div>
                        <div class="text-[10px] font-black text-slate-300 uppercase tracking-widest mt-3">Onaylı</div>
                    </div>
                </div>
                @endif
            </div>

            {{-- 2. PREMIUM KARTLAR (Bento Box Düzeni) --}}
            {{-- Uzmanlar için ferah 2x2 ızgara, danışanlar için 3'lü ızgara --}}
            <div class="grid grid-cols-1 md:grid-cols-2 {{ $isPsy ? 'lg:grid-cols-2' : 'lg:grid-cols-3' }} gap-8">

                @if($isPsy)
                    {{-- KART 1: Randevu Talepleri (Gece Mavisi - Vurgulu) --}}
                    <div class="group bg-slate-900 rounded-[3rem] p-10 shadow-xl border border-slate-800 flex flex-col min-h-[340px] relative overflow-hidden hover:shadow-2xl hover:shadow-slate-900/40 transition-all duration-500">
                        <div class="absolute -right-20 -bottom-20 w-64 h-64 bg-white/5 rounded-full blur-3xl group-hover:bg-white/10 transition-colors duration-500 pointer-events-none"></div>
                        
                        <div class="w-16 h-16 bg-white/10 rounded-2xl flex items-center justify-center mb-6 border border-white/10 backdrop-blur-sm relative z-10">
                            <i class="fa-solid fa-envelope-open-text text-2xl text-white"></i>
                        </div>
                        <h3 class="text-3xl font-black text-white tracking-tight mb-3 relative z-10">Randevu Talepleri</h3>
                        <p class="text-slate-400 text-sm mb-8 flex-grow leading-relaxed italic relative z-10">Yeni gelen danışan başvurularını ve onay süreçlerini yönetin.</p>
                        
                        <a href="{{ route('appointments.index') }}" class="mt-auto flex items-center justify-between w-full bg-white/10 hover:bg-white/20 border border-white/10 px-7 py-5 rounded-2xl transition-all duration-300 hover:-translate-y-1 backdrop-blur-md relative z-10">
                            <span class="text-xs font-black text-white uppercase tracking-widest">Paneli Aç</span>
                            <div class="flex items-center gap-4">
                                @if($myAppointments->where('status', 'pending')->count() > 0)
                                    <span class="flex h-3 w-3 relative">
                                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-[#C1908B] opacity-75"></span>
                                        <span class="relative inline-flex rounded-full h-3 w-3 bg-[#C1908B]"></span>
                                    </span>
                                @endif
                                <i class="fa-solid fa-arrow-right text-white/50 group-hover:text-white transform group-hover:translate-x-2 transition-all duration-300"></i>
                            </div>
                        </a>
                    </div>

                    {{-- KART 2: Danışan Portföyü (Ferah Beyaz) --}}
                    <div class="group bg-white rounded-[3rem] p-10 border border-[#E2C2BF]/40 shadow-sm flex flex-col min-h-[340px] hover:shadow-xl hover:shadow-[#C1908B]/10 transition-all duration-500">
                        <div class="w-16 h-16 bg-[#F7F1E5] rounded-2xl flex items-center justify-center mb-6 border border-[#E2C2BF]/50 group-hover:bg-[#C1908B] group-hover:border-[#C1908B] transition-colors duration-500">
                            <i class="fa-solid fa-users text-2xl text-[#C1908B] group-hover:text-white transition-colors duration-500"></i>
                        </div>
                        <h3 class="text-3xl font-black text-slate-800 tracking-tight mb-3">Danışan Portföyü</h3>
                        <p class="text-slate-500 text-sm mb-8 flex-grow leading-relaxed italic">Aktif olarak görüşme sağladığınız danışanların klinik profillerine ulaşın.</p>
                        
                        <a href="{{ route('clients.index') }}" class="mt-auto flex items-center justify-between w-full bg-slate-50 group-hover:bg-[#F7F1E5] border border-slate-100 group-hover:border-[#E2C2BF] px-7 py-5 rounded-2xl transition-all duration-300 hover:-translate-y-1">
                            <span class="text-xs font-black text-slate-700 uppercase tracking-widest">Listeye Git</span>
                            <i class="fa-solid fa-arrow-right text-slate-400 group-hover:text-[#C1908B] transform group-hover:translate-x-2 transition-all duration-300"></i>
                        </a>
                    </div>

                    {{-- KART 3: Hesap Ayarları (Ferah Beyaz) --}}
                    <div class="group bg-white rounded-[3rem] p-10 border border-[#E2C2BF]/40 shadow-sm flex flex-col min-h-[340px] hover:shadow-xl hover:shadow-[#C1908B]/10 transition-all duration-500">
                        <div class="w-16 h-16 bg-[#F7F1E5] rounded-2xl flex items-center justify-center mb-6 border border-[#E2C2BF]/50 group-hover:bg-slate-900 group-hover:border-slate-900 transition-colors duration-500">
                            <i class="fa-solid fa-user-gear text-2xl text-slate-600 group-hover:text-white transition-colors duration-500"></i>
                        </div>
                        <h3 class="text-3xl font-black text-slate-800 tracking-tight mb-3">Hesap Ayarları</h3>
                        <p class="text-slate-500 text-sm mb-8 flex-grow leading-relaxed italic">Sisteme giriş bilgilerinizi, adınızı, şifrenizi ve temel güvenliğinizi yönetin.</p>
                        
                        <a href="{{ route('profile.edit') }}" class="mt-auto flex items-center justify-between w-full bg-slate-50 group-hover:bg-slate-100 border border-slate-100 px-7 py-5 rounded-2xl transition-all duration-300 hover:-translate-y-1">
                            <span class="text-xs font-black text-slate-700 uppercase tracking-widest">Ayarları Aç</span>
                            <i class="fa-solid fa-arrow-right text-slate-400 group-hover:text-slate-900 transform group-hover:translate-x-2 transition-all duration-300"></i>
                        </a>
                    </div>

                    {{-- KART 4: Özgeçmiş Vitrini (Rose Degrade - Vurgulu) --}}
                    <div class="group bg-gradient-to-br from-[#C1908B] to-[#a37571] rounded-[3rem] p-10 shadow-xl shadow-[#C1908B]/30 border border-[#a37571] flex flex-col min-h-[340px] relative overflow-hidden hover:shadow-2xl hover:shadow-[#C1908B]/40 transition-all duration-500">
                        <div class="absolute -left-20 -top-20 w-64 h-64 bg-white/10 rounded-full blur-3xl group-hover:bg-white/20 transition-colors duration-500 pointer-events-none"></div>
                        
                        <div class="w-16 h-16 bg-white/20 rounded-2xl flex items-center justify-center mb-6 border border-white/30 backdrop-blur-sm relative z-10">
                            <i class="fa-solid fa-address-card text-2xl text-white"></i>
                        </div>
                        <h3 class="text-3xl font-black text-white tracking-tight mb-3 relative z-10">Uzmanlık Vitrini</h3>
                        <p class="text-white/80 text-sm mb-8 flex-grow leading-relaxed italic relative z-10">Danışanların göreceği klinik unvanınızı ve profesyonel geçmişinizi düzenleyin.</p>
                        
                        <a href="{{ route('profile.bio.edit') }}" class="mt-auto flex items-center justify-between w-full bg-white hover:bg-slate-900 px-7 py-5 rounded-2xl transition-all duration-300 hover:-translate-y-1 shadow-lg relative z-10 group/btn">
                            <span class="text-xs font-black text-[#C1908B] group-hover/btn:text-white uppercase tracking-widest transition-colors">Vitrine Git</span>
                            <i class="fa-solid fa-arrow-right text-[#C1908B] group-hover/btn:text-white transform group-hover/btn:translate-x-2 transition-all duration-300"></i>
                        </a>
                    </div>

                @else
                    {{-- DANIŞAN KARTLARI (Mevcut haliyle korundu, radius ve paddingler Premiumlaştırıldı) --}}
                    <div class="group bg-[#C1908B] rounded-[3rem] p-8 shadow-xl shadow-[#C1908B]/30 border border-[#a37571] flex flex-col h-[380px] relative overflow-hidden">
                        <div class="absolute -right-10 -top-10 w-40 h-40 bg-white/10 rounded-full blur-2xl pointer-events-none"></div>
                        <div class="w-16 h-16 bg-white/20 backdrop-blur-sm rounded-2xl flex items-center justify-center mb-6 border border-white/30">
                            <i class="fa-solid fa-calendar-plus text-2xl text-white"></i>
                        </div>
                        <h3 class="text-2xl font-black text-white tracking-tight mb-3 relative z-10">Yeni Seans Planla</h3>
                        <p class="text-white/80 text-sm mb-8 flex-grow leading-relaxed italic relative z-10">Uzmanlarımızı inceleyin, size en uygun tarihi seçerek randevunuzu hemen oluşturun.</p>
                        
                        <a href="{{ route('appointments.create') }}" class="group/btn mt-auto flex items-center justify-between w-full bg-white hover:bg-slate-900 px-6 py-4 rounded-2xl transition-all duration-300 hover:-translate-y-1 shadow-lg cursor-pointer relative z-10">
                            <span class="text-xs font-black text-[#C1908B] uppercase tracking-widest group-hover/btn:text-white transition-colors">Randevu Al</span>
                            <i class="fa-solid fa-arrow-right text-[#C1908B] group-hover/btn:text-white transform group-hover/btn:translate-x-2 transition-all duration-300"></i>
                        </a>
                    </div>

                    <div class="group bg-slate-900 rounded-[3rem] p-8 shadow-xl border border-slate-800 flex flex-col h-[380px] hover:shadow-2xl hover:shadow-slate-900/50 transition-shadow duration-500">
                        <div class="w-16 h-16 bg-white/10 rounded-2xl flex items-center justify-center mb-6 border border-white/10">
                            <i class="fa-solid fa-clock-rotate-left text-2xl text-white"></i>
                        </div>
                        <h3 class="text-2xl font-black text-white tracking-tight mb-3">Randevu Geçmişim</h3>
                        <p class="text-slate-400 text-sm mb-8 flex-grow leading-relaxed italic">Geçmişteki ve yaklaşan tüm randevularınızı, onay durumlarını buradan takip edin.</p>
                        
                        <a href="{{ route('appointments.history') }}" class="group/btn mt-auto flex items-center justify-between w-full bg-white/5 hover:bg-white/10 border border-white/10 px-6 py-4 rounded-2xl transition-all duration-300 hover:-translate-y-1 cursor-pointer">
                            <span class="text-xs font-black text-slate-300 uppercase tracking-widest group-hover/btn:text-white transition-colors">Geçmişi İncele</span>
                            <div class="flex items-center gap-3">
                                <span class="text-lg font-black text-[#C1908B] group-hover/btn:text-white transition-colors">{{ $clientApps->count() }} Kayıt</span>
                                <i class="fa-solid fa-arrow-right text-slate-400 group-hover/btn:text-white transform group-hover/btn:translate-x-2 transition-all duration-300"></i>
                            </div>
                        </a>
                    </div>

                    <div class="group bg-white rounded-[3rem] p-8 border border-[#E2C2BF]/40 shadow-sm flex flex-col h-[380px] hover:shadow-xl hover:shadow-[#C1908B]/10 transition-shadow duration-500">
                        <div class="w-16 h-16 bg-[#F7F1E5] rounded-2xl flex items-center justify-center mb-6 border border-[#E2C2BF]/50">
                            <i class="fa-solid fa-stethoscope text-2xl text-[#C1908B]"></i>
                        </div>
                        <h3 class="text-2xl font-black text-slate-800 tracking-tight mb-3">Uzman Kadromuz</h3>
                        <p class="text-slate-500 text-sm mb-8 flex-grow leading-relaxed italic">Klinikte görev yapan tüm psikologlarımızın deneyimlerini ve uzmanlık alanlarını inceleyin.</p>
                        
                        <a href="{{ route('uzmanlar.index') }}" class="group/btn mt-auto flex items-center justify-between w-full bg-slate-50 hover:bg-[#C1908B] border border-slate-100 hover:border-[#C1908B] px-6 py-4 rounded-2xl transition-all duration-300 hover:-translate-y-1 shadow-sm hover:shadow-md cursor-pointer">
                            <span class="text-xs font-black text-slate-700 uppercase tracking-widest group-hover/btn:text-white transition-colors">Kadroyu İncele</span>
                            <i class="fa-solid fa-arrow-right text-slate-400 group-hover/btn:text-white transform group-hover/btn:translate-x-2 transition-all duration-300"></i>
                        </a>
                    </div>
                @endif

            </div>
        </div>
    </div>
</x-app-layout>