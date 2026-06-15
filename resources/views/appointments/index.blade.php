<x-app-layout>
    {{-- Sıcak Krem Arka Plan --}}
    <div class="min-h-screen bg-[#F7F1E5] pb-14">
        
        {{-- Üst Bar (Header) --}}
        <div class="bg-white/80 backdrop-blur-lg border-b border-[#E2C2BF]/50 shadow-sm sticky top-0 z-50">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between items-center h-20">
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 bg-gradient-to-br from-[#C1908B] to-[#a37571] rounded-2xl flex items-center justify-center text-white shadow-md shadow-[#C1908B]/30">
                            <i class="fa-solid fa-envelope-open-text text-xl"></i>
                        </div>
                        <h2 class="font-black text-xl md:text-2xl text-slate-800 tracking-tighter uppercase">Randevu Talepleri</h2>
                    </div>
                    <a href="{{ route('dashboard') }}" class="hidden md:flex items-center gap-2 px-5 py-2.5 bg-slate-50 hover:bg-[#C1908B] hover:text-white transition-colors rounded-xl border border-[#E2C2BF]/50 text-slate-600 text-xs font-bold uppercase tracking-widest cursor-pointer shadow-sm">
                        <i class="fa-solid fa-arrow-left"></i> Panele Dön
                    </a>
                </div>
            </div>
        </div>

        {{-- Ana İçerik --}}
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 mt-10 space-y-8">

            {{-- Sayfa Başlığı ve İstatistik --}}
            <div class="flex flex-col md:flex-row justify-between items-start md:items-end gap-6 mb-10">
                <div>
                    <h3 class="text-3xl font-black text-slate-800 tracking-tight">Bekleyen Talepler</h3>
                    <p class="text-slate-500 italic mt-2 text-sm md:text-base">Danışanlarınızdan gelen yeni seans başvurularını inceleyip yönetin.</p>
                </div>
                
                @if($appointments->count() > 0)
                <div class="bg-white px-6 py-4 rounded-2xl border border-[#E2C2BF]/50 shadow-sm flex items-center gap-4">
                    <span class="relative flex h-3 w-3">
                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-red-400 opacity-75"></span>
                        <span class="relative inline-flex rounded-full h-3 w-3 bg-red-500"></span>
                    </span>
                    <span class="text-sm font-black text-slate-700 uppercase tracking-widest">{{ $appointments->count() }} Yeni Bekleyen</span>
                </div>
                @endif
            </div>

            {{-- Talepler Listesi (Kart Yapısı) --}}
            <div class="space-y-6">
                @forelse($appointments as $app)
                    <div class="bg-white rounded-[2.5rem] p-6 md:p-8 border border-[#E2C2BF]/40 shadow-sm hover:shadow-xl hover:shadow-[#C1908B]/10 transition-all duration-300 flex flex-col md:flex-row items-center gap-8 relative overflow-hidden group">
                        
                        {{-- Sol Kısım: Tarih ve Saat Takvimi --}}
                        <div class="flex-shrink-0 text-center w-full md:w-36 py-6 bg-[#F7F1E5] rounded-[2rem] border border-[#E2C2BF]/50 group-hover:bg-[#C1908B] transition-colors duration-300">
                            <div class="text-[10px] font-black text-[#C1908B] uppercase tracking-[0.2em] mb-1 group-hover:text-white/80">
                                {{ date('m / Y', strtotime($app->appointment_date)) }}
                            </div>
                            <div class="text-5xl font-black text-slate-800 group-hover:text-white">
                                {{ date('d', strtotime($app->appointment_date)) }}
                            </div>
                            <div class="mt-3 inline-block bg-white/50 px-4 py-1.5 rounded-xl text-sm font-black text-slate-700 shadow-inner group-hover:bg-white/20 group-hover:text-white border border-white/20">
                                <i class="fa-regular fa-clock"></i> {{ date('H:i', strtotime($app->appointment_date)) }}
                            </div>
                        </div>

                        {{-- Orta Kısım: Danışan Bilgisi ve Notu --}}
                        <div class="flex-grow w-full space-y-4">
                            <h4 class="text-2xl font-black text-slate-800 flex items-center gap-3">
                                {{ $app->client->name }}
                                <span class="text-[9px] font-black bg-slate-100 text-slate-500 px-3 py-1 rounded-full uppercase tracking-widest">Danışan</span>
                            </h4>
                            
                            {{-- Danışan Notu (Kutu İçinde) --}}
                            <div class="bg-slate-50 border border-slate-100 p-5 rounded-2xl relative">
                                <i class="fa-solid fa-quote-left text-slate-200 text-3xl absolute top-3 left-4"></i>
                                <p class="text-slate-600 text-sm italic relative z-10 pl-10 pr-2 leading-relaxed font-medium">
                                    {{ $app->message ?: 'Danışan bu randevu için özel bir not bırakmamış.' }}
                                </p>
                            </div>
                        </div>

                        {{-- Sağ Kısım: Onay/Red Butonları --}}
                        <div class="flex-shrink-0 w-full md:w-40 flex flex-row md:flex-col gap-3">
                            {{-- Onayla Butonu --}}
                            <form action="{{ route('appointments.updateStatus', $app->id) }}" method="POST" class="w-full flex-1">
                                @csrf @method('PATCH')
                                <input type="hidden" name="status" value="approved">
                                <button type="submit" class="w-full flex items-center justify-center gap-2 bg-[#C1908B] hover:bg-slate-900 text-white px-6 py-4 rounded-2xl text-[10px] font-black uppercase tracking-[0.2em] transition-all duration-300 shadow-md hover:shadow-xl hover:-translate-y-1">
                                    <i class="fa-solid fa-check text-sm"></i> Onayla
                                </button>
                            </form>

                            {{-- Reddet Butonu --}}
                            <form action="{{ route('appointments.updateStatus', $app->id) }}" method="POST" class="w-full flex-1">
                                @csrf @method('PATCH')
                                <input type="hidden" name="status" value="rejected">
                                <button type="submit" onclick="return confirm('Bu randevu talebini reddetmek istediğinize emin misiniz?')" class="w-full flex items-center justify-center gap-2 bg-white hover:bg-red-50 text-slate-500 hover:text-red-600 border border-slate-200 hover:border-red-200 px-6 py-4 rounded-2xl text-[10px] font-black uppercase tracking-[0.2em] transition-all duration-300 hover:-translate-y-1">
                                    <i class="fa-solid fa-xmark text-sm"></i> Reddet
                                </button>
                            </form>
                        </div>
                    </div>
                @empty
                    {{-- Boş Durum (Hiç Talep Yoksa) --}}
                    <div class="bg-white rounded-[3.5rem] p-16 text-center border border-[#E2C2BF]/40 shadow-sm relative overflow-hidden">
                        <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-96 h-96 bg-[#F7F1E5] rounded-full opacity-30 blur-3xl pointer-events-none"></div>
                        <div class="relative z-10">
                            <div class="w-24 h-24 bg-[#F7F1E5] rounded-[2rem] flex items-center justify-center text-[#C1908B] mx-auto mb-8 shadow-inner border border-[#E2C2BF]/50">
                                <i class="fa-solid fa-mug-hot text-4xl"></i>
                            </div>
                            <h4 class="text-3xl font-black text-slate-800 tracking-tighter mb-4">Kahvenizi Yudumlayın</h4>
                            <p class="text-slate-500 italic font-medium max-w-sm mx-auto leading-relaxed">
                                Şu an için onayınızı bekleyen yeni bir randevu talebi bulunmuyor. Harika bir iş çıkarıyorsunuz!
                            </p>
                            <a href="{{ route('dashboard') }}" class="inline-block mt-8 text-[#C1908B] text-xs font-black uppercase tracking-widest hover:text-slate-800 transition-colors">
                                &larr; Panele Geri Dön
                            </a>
                        </div>
                    </div>
                @endforelse
            </div>

        </div>
    </div>
</x-app-layout>