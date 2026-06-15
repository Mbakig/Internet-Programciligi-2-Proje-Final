<x-app-layout>
    <div class="min-h-screen bg-[#F7F1E5] pb-20 pt-8 relative overflow-hidden">
        {{-- Arka Plan Dekoratif Parıltı --}}
        <div class="absolute top-0 left-0 w-[500px] h-[500px] bg-[#C1908B] opacity-10 blur-[120px] rounded-full pointer-events-none -ml-40 -mt-40"></div>
        <div class="absolute bottom-0 right-0 w-[600px] h-[600px] bg-slate-900 opacity-5 blur-[150px] rounded-full pointer-events-none -mr-40 -mb-40"></div>
        
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10 relative z-10">

            {{-- Üst Kısım: Geri Butonu ve Başlık --}}
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-6">
                <div>
                    <a href="{{ route('dashboard') }}" class="group inline-flex items-center gap-3 text-xs font-black text-slate-400 hover:text-[#C1908B] uppercase tracking-widest transition-colors mb-8">
                        <div class="w-8 h-8 bg-white rounded-full flex items-center justify-center shadow-sm group-hover:-translate-x-1 transition-transform">
                            <i class="fa-solid fa-arrow-left"></i>
                        </div>
                        Panele Dön
                    </a>
                    
                    <div class="flex items-center gap-6">
                        <div class="w-20 h-20 bg-gradient-to-br from-[#C1908B] to-[#a37571] rounded-[2rem] flex items-center justify-center text-white shadow-xl shadow-[#C1908B]/30 transform -rotate-3">
                            <i class="fa-solid fa-address-card text-3xl"></i>
                        </div>
                        <div>
                            <h2 class="text-4xl font-black text-slate-800 tracking-tight">Uzmanlık Vitrini</h2>
                            <p class="text-slate-500 italic mt-2 text-base">Danışanların göreceği klinik kimliğinizi ve vitrininizi tasarlayın.</p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- İşlem Bildirimi (Başarılı Kayıt) --}}
            @if(session('success'))
                <div class="bg-emerald-50/80 backdrop-blur-sm border border-emerald-200 text-emerald-800 rounded-[2rem] p-5 font-bold text-sm flex items-center gap-4 shadow-lg shadow-emerald-900/5">
                    <div class="w-10 h-10 bg-emerald-100 rounded-2xl flex items-center justify-center text-emerald-600">
                        <i class="fa-solid fa-check text-xl"></i>
                    </div>
                    {{ session('success') }}
                </div>
            @endif

            {{-- Ana Form Kartı --}}
            <div class="bg-white/90 backdrop-blur-xl rounded-[3rem] p-8 md:p-14 border border-white shadow-2xl shadow-[#C1908B]/5 relative overflow-hidden">
                {{-- Kart İçi Dekoratif Sağ Üst Köşe --}}
                <div class="absolute top-0 right-0 w-64 h-64 bg-gradient-to-br from-[#F7F1E5] to-white rounded-bl-[6rem] border-b border-l border-white/50 pointer-events-none shadow-inner"></div>

                <form method="POST" action="{{ route('profile.bio.update') }}" class="relative z-10 space-y-12">
                    @csrf
                    @method('PATCH')

                    {{-- 1. Bölüm: Ünvan / Uzmanlık --}}
                    <div class="space-y-6">
                        <div class="flex items-center gap-4 border-b border-slate-100 pb-4">
                            <div class="w-12 h-12 bg-slate-900 rounded-2xl flex items-center justify-center text-[#C1908B] shadow-inner">
                                <i class="fa-solid fa-certificate text-lg"></i>
                            </div>
                            <div>
                                <label for="specialty" class="block text-[11px] font-black text-slate-800 uppercase tracking-[0.2em]">Klinik Ünvan</label>
                                <p class="text-slate-400 text-xs italic mt-0.5">Profil kartınızda isminizin hemen altında görünecek ana uzmanlık alanınız.</p>
                            </div>
                        </div>
                        
                        <div class="relative group">
                            <input type="text" id="specialty" name="specialty" value="{{ old('specialty', auth()->user()->specialty) }}" placeholder="Örn: Uzman Klinik Psikolog, Aile Danışmanı" class="w-full bg-slate-50 border-2 border-slate-100 text-slate-800 text-lg rounded-[2rem] focus:ring-0 focus:border-[#C1908B] block py-5 px-6 font-bold transition-all shadow-inner placeholder:text-slate-300 group-hover:border-slate-200">
                            <x-input-error :messages="$errors->get('specialty')" class="mt-3 text-xs" />
                        </div>
                    </div>

                    {{-- 2. Bölüm: Biyografi / Özgeçmiş --}}
                    <div class="space-y-6">
                        <div class="flex items-center gap-4 border-b border-slate-100 pb-4">
                            <div class="w-12 h-12 bg-slate-900 rounded-2xl flex items-center justify-center text-[#C1908B] shadow-inner">
                                <i class="fa-solid fa-book-medical text-lg"></i>
                            </div>
                            <div>
                                <label for="bio" class="block text-[11px] font-black text-slate-800 uppercase tracking-[0.2em]">Eğitim & Klinik Geçmiş</label>
                                <p class="text-slate-400 text-xs italic mt-0.5">Danışanların sizi yakından tanıması için eğitimleriniz, yaklaşımlarınız ve vizyonunuz.</p>
                            </div>
                        </div>
                        
                        <div class="relative group">
                            <textarea id="bio" name="bio" rows="8" placeholder="Eğitim bilgilerinizi, uyguladığınız terapi ekollerini ve klinik deneyimlerinizi buraya detaylıca aktarabilirsiniz..." class="w-full bg-slate-50 border-2 border-slate-100 text-slate-700 text-base rounded-[2rem] focus:ring-0 focus:border-[#C1908B] block py-5 px-6 font-medium transition-all shadow-inner leading-loose resize-none placeholder:text-slate-300 group-hover:border-slate-200">{{ old('bio', auth()->user()->bio) }}</textarea>
                            <x-input-error :messages="$errors->get('bio')" class="mt-3 text-xs" />
                        </div>
                    </div>

                    {{-- Kaydet Butonu (Animasyonlu ve Dev) --}}
                    <div class="pt-6 flex justify-end">
                        <button type="submit" class="group relative flex items-center gap-4 bg-slate-900 hover:bg-[#C1908B] text-white px-10 py-5 rounded-[2rem] transition-all duration-500 shadow-xl shadow-slate-900/20 hover:shadow-[#C1908B]/40 hover:-translate-y-1 overflow-hidden">
                            <div class="absolute inset-0 bg-white/20 translate-y-full group-hover:translate-y-0 transition-transform duration-500 ease-out"></div>
                            <span class="text-[11px] font-black uppercase tracking-[0.2em] relative z-10">Değişiklikleri Kaydet</span>
                            <div class="w-8 h-8 bg-white/10 rounded-xl flex items-center justify-center relative z-10 group-hover:rotate-12 transition-transform">
                                <i class="fa-solid fa-check"></i>
                            </div>
                        </button>
                    </div>
                </form>
            </div>

        </div>
    </div>
</x-app-layout>