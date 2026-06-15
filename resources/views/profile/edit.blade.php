<x-app-layout>
    {{-- Sıcak Krem Arka Plan --}}
    <div class="min-h-screen bg-[#F7F1E5] pb-20">
        
        {{-- Üst Bar (Header) --}}
        <div class="bg-white/80 backdrop-blur-lg border-b border-[#E2C2BF]/50 shadow-sm sticky top-0 z-50">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between items-center h-20">
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 bg-gradient-to-br from-slate-800 to-slate-900 rounded-2xl flex items-center justify-center text-white shadow-md">
                            <i class="fa-solid fa-user-gear text-xl"></i>
                        </div>
                        <h2 class="font-black text-xl md:text-2xl text-slate-800 tracking-tighter uppercase">Profil ve Ayarlar</h2>
                    </div>
                    <a href="{{ route('dashboard') }}" class="hidden md:flex items-center gap-2 px-5 py-2.5 bg-white hover:bg-[#C1908B] hover:text-white transition-colors rounded-xl border border-[#E2C2BF]/50 text-slate-600 text-xs font-bold uppercase tracking-widest cursor-pointer shadow-sm">
                        <i class="fa-solid fa-arrow-left"></i> Panele Dön
                    </a>
                </div>
            </div>
        </div>

        {{-- Ana İçerik --}}
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 mt-12 space-y-10">

            {{-- SADECE PSİKOLOGLARA ÖZEL: UZMANLIK ALANI FORMU --}}
            @if(auth()->user()->role === 'psychologist')
            <div class="bg-white rounded-[2.5rem] p-8 md:p-12 border border-[#E2C2BF]/50 shadow-xl shadow-[#C1908B]/10 relative overflow-hidden">
                {{-- Arka plan dekoru --}}
                <div class="absolute top-0 right-0 w-64 h-64 bg-[#C1908B] opacity-5 blur-[80px] pointer-events-none"></div>
                
                <div class="relative z-10 flex items-center gap-4 mb-8 border-b border-slate-100 pb-6">
                    <div class="w-12 h-12 bg-[#F7F1E5] rounded-full flex items-center justify-center text-[#C1908B]">
                        <i class="fa-solid fa-user-doctor text-xl"></i>
                    </div>
                    <div>
                        <p class="text-slate-500 text-sm font-medium mt-1">Danışanlarınıza görünecek unvanınızı belirleyin.</p>
                    </div>
                </div>

                    @csrf
                    @method('patch')

                    <div>
                        <label for="specialty" class="block text-xs font-black text-slate-500 uppercase tracking-widest mb-2 ml-2">Unvan / Uzmanlık</label>
                        <input type="text" id="specialty" name="specialty" value="{{ old('specialty', auth()->user()->specialty) }}" placeholder="Örn: Uzman Klinik Psikolog, Aile Terapisti" class="w-full bg-slate-50 border border-slate-200 text-slate-800 text-sm rounded-2xl focus:ring-[#C1908B] focus:border-[#C1908B] block p-4 font-medium transition-all shadow-inner">
                        <x-input-error class="mt-2" :messages="$errors->get('specialty')" />
                    </div>

                    <div class="flex items-center gap-4 pt-2">
                        <button type="submit" class="bg-[#C1908B] hover:bg-slate-900 text-white px-8 py-4 rounded-full text-xs font-black uppercase tracking-widest transition-all shadow-md hover:shadow-lg hover:-translate-y-0.5">
                            Klinik Bilgimi Kaydet
                        </button>

                        @if (session('status') === 'specialty-updated')
                            <p x-data="{ show: true }" x-show="show" x-transition x-init="setTimeout(() => show = false, 3000)" class="text-sm font-bold text-emerald-600 bg-emerald-50 px-4 py-2 rounded-full border border-emerald-100">
                                <i class="fa-solid fa-check mr-1"></i> Güncellendi
                            </p>
                        @endif
                    </div>
                </form>
            </div>
            @endif

            {{-- 1. KİŞİSEL BİLGİLER (Varsayılan Form) --}}
            <div class="bg-white rounded-[2.5rem] p-8 md:p-12 border border-slate-200 shadow-sm relative overflow-hidden group hover:border-[#E2C2BF]/50 transition-colors">
                <div class="max-w-xl">
                    @include('profile.partials.update-profile-information-form')
                </div>
            </div>

            {{-- 2. ŞİFRE GÜNCELLEME (Varsayılan Form) --}}
            <div class="bg-white rounded-[2.5rem] p-8 md:p-12 border border-slate-200 shadow-sm relative overflow-hidden group hover:border-[#E2C2BF]/50 transition-colors">
                <div class="max-w-xl">
                    @include('profile.partials.update-password-form')
                </div>
            </div>

            {{-- 3. HESAP SİLME (Varsayılan Form) --}}
            <div class="bg-white rounded-[2.5rem] p-8 md:p-12 border border-slate-200 shadow-sm relative overflow-hidden group hover:border-red-200 transition-colors">
                <div class="max-w-xl">
                    @include('profile.partials.delete-user-form')
                </div>
            </div>

        </div>
    </div>
</x-app-layout>