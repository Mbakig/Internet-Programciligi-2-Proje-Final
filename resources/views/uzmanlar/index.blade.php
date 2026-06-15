<x-app-layout>
    {{-- Sıcak Krem Arka Plan --}}
    <div class="min-h-screen bg-[#F7F1E5] pb-14 pt-8">

        {{-- Ana İçerik --}}
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10">

            {{-- Geri Dönüş Linki --}}
            <div>
                <a href="{{ route('dashboard') }}" class="inline-flex items-center gap-2 text-sm font-black text-slate-500 hover:text-[#C1908B] uppercase tracking-widest transition-colors">
                    <i class="fa-solid fa-arrow-left"></i> Panele Dön
                </a>
            </div>

            {{-- Sayfa Başlığı --}}
            <div class="flex items-center gap-5 pb-8 border-b border-[#E2C2BF]/50">
                <div class="w-16 h-16 bg-slate-900 rounded-2xl flex items-center justify-center text-white shadow-md transform -rotate-3">
                    <i class="fa-solid fa-stethoscope text-2xl"></i>
                </div>
                <div>
                    <h2 class="text-3xl font-black text-slate-800 tracking-tight">Uzman Kadromuz</h2>
                    <p class="text-slate-500 italic mt-1 text-sm">Klinik psikologlarımızı inceleyin ve size en uygun uzmanla iyileşme yolculuğunuza başlayın.</p>
                </div>
            </div>

            {{-- Uzmanlar Grid Yapısı --}}
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                
                @forelse($psychologists as $psy)
                    {{-- Alpine.js ile etkileşimli kart (x-data="{ showBio: false }") --}}
                    <div x-data="{ showBio: false }" class="bg-white rounded-[2.5rem] p-8 border border-[#E2C2BF]/40 shadow-sm hover:shadow-xl hover:shadow-[#C1908B]/10 transition-all duration-500 flex flex-col h-auto">
                        
                        {{-- Üst Kısım: Profil İkonu ve İsim --}}
                        <div class="flex items-center gap-4 mb-6">
                            <div class="w-16 h-16 bg-slate-50 rounded-full flex items-center justify-center border-2 border-[#C1908B]/20 text-[#C1908B] flex-shrink-0">
                                <i class="fa-solid fa-user-doctor text-2xl"></i>
                            </div>
                            <div>
                                <h3 class="text-xl font-black text-slate-800 tracking-tight">{{ $psy->name }}</h3>
                                <p class="text-xs font-bold text-[#C1908B] uppercase tracking-widest">{{ $psy->specialty ?? 'Klinik Psikolog' }}</p>
                            </div>
                        </div>

                        <p class="text-slate-500 text-sm mb-6 flex-grow leading-relaxed italic">
                            Erişkin, ergen veya çocuk alanında terapi ekollerine hakim, KVKK onaylı sertifikalı klinik uzmanımız.
                        </p>
                        
                        {{-- Butonlar --}}
                        <div class="space-y-3 mt-auto">
                            {{-- 1. Randevu Al Butonu (Ana Vurgu) --}}
                            <a href="{{ route('appointments.create') }}" class="w-full flex items-center justify-center gap-3 bg-[#C1908B] hover:bg-slate-900 text-white px-6 py-3.5 rounded-2xl text-[10px] font-black uppercase tracking-[0.2em] transition-all duration-300 shadow-md hover:-translate-y-1">
                                <i class="fa-regular fa-calendar-check"></i> Randevu Al
                            </a>
                            
                            {{-- 2. Uzman Geçmişi Butonu (Alpine.js Tetikleyici) --}}
                            <button @click="showBio = !showBio" class="w-full flex items-center justify-center gap-3 bg-white hover:bg-slate-50 border border-slate-200 text-slate-600 px-6 py-3.5 rounded-2xl text-[10px] font-black uppercase tracking-[0.2em] transition-all duration-300 shadow-sm">
                                <i class="fa-solid fa-file-medical"></i> Uzman Geçmişi
                            </button>
                        </div>

                        {{-- Uzman Geçmişi Açılır Kutu (Başlangıçta gizli) --}}
                        <div x-show="showBio" 
                             x-transition:enter="transition ease-out duration-300"
                             x-transition:enter-start="opacity-0 transform -translate-y-4"
                             x-transition:enter-end="opacity-100 transform translate-y-0"
                             x-cloak
                             class="mt-4 p-5 bg-slate-50 rounded-2xl border border-slate-200 text-sm text-slate-600 leading-relaxed italic shadow-inner">
                             {{-- Veritabanında bio/özgeçmiş alanı varsa onu çeker, yoksa varsayılan metni gösterir --}}
                            <span class="font-bold text-slate-700 not-italic block mb-2"><i class="fa-solid fa-graduation-cap text-[#C1908B] mr-2"></i>Eğitim & Klinik Deneyim</span>
                            {{ $psy->bio ?? 'Bu uzmanımız henüz detaylı bir klinik özgeçmiş girmemiştir. Tüm kadromuz YÖK onaylı lisans mezunu ve terapi ekollerinde süpervizyon eğitimlerini tamamlamış yetkin psikologlardan oluşmaktadır.' }}
                        </div>
                        
                    </div>
                @empty
                    <div class="col-span-1 md:col-span-2 lg:col-span-3 text-center py-20 bg-white rounded-[3rem] border border-[#E2C2BF]/40 shadow-sm">
                        <div class="w-20 h-20 bg-[#F7F1E5] rounded-full flex items-center justify-center text-[#C1908B]/50 mx-auto mb-6 border border-[#E2C2BF]/50">
                            <i class="fa-solid fa-users-slash text-3xl"></i>
                        </div>
                        <p class="text-slate-400 font-bold italic">Sistemde henüz kayıtlı bir klinik uzman bulunmuyor.</p>
                    </div>
                @endforelse

            </div>
        </div>
    </div>
</x-app-layout>