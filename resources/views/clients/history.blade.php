<x-app-layout>
    {{-- Sıcak Krem Arka Plan --}}
    <div class="min-h-screen bg-[#F7F1E5] pb-14">
        
        {{-- Üst Bar (Header) --}}
        <div class="bg-white/80 backdrop-blur-lg border-b border-[#E2C2BF]/50 sticky top-0 z-50">
            <div class="max-w-7xl mx-auto px-4 h-20 flex justify-between items-center">
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 bg-slate-900 rounded-2xl flex items-center justify-center text-[#C1908B] shadow-lg">
                        <i class="fa-solid fa-clock-rotate-left text-xl"></i>
                    </div>
                    <div>
                        <h2 class="font-black text-xl text-slate-800 uppercase tracking-tighter">{{ $client->name }}</h2>
                        <p class="text-[10px] font-black text-[#C1908B] uppercase tracking-[0.2em]">Seans Geçmişi & Klinik Gözlemler</p>
                    </div>
                </div>
                <a href="{{ route('clients.index') }}" class="px-6 py-2.5 bg-white hover:bg-slate-900 hover:text-white transition-all rounded-xl border border-[#E2C2BF]/50 text-slate-600 text-xs font-black uppercase tracking-widest shadow-sm">
                    &larr; Portföye Dön
                </a>
            </div>
        </div>

        {{-- Ana İçerik --}}
        <div class="max-w-4xl mx-auto px-4 mt-12 space-y-8">

            {{-- İşlem Sonucu Bildirimi --}}
            @if(session('success'))
                <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-2xl p-4 font-bold text-sm flex items-center gap-3 shadow-sm">
                    <i class="fa-solid fa-circle-check text-xl text-emerald-600"></i>
                    {{ session('success') }}
                </div>
            @endif

            @forelse($appointments as $app)
                {{-- Randevu Kartı (Dikey esneme için flex-col yapıldı) --}}
                <div class="bg-white rounded-[2.5rem] p-8 md:p-10 border border-[#E2C2BF]/40 shadow-sm flex flex-col gap-6 group hover:border-[#C1908B]/30 transition-all">
                    
                    {{-- Üst Kısım: Tarih ve Seans Bilgisi --}}
                    <div class="flex flex-col sm:flex-row sm:items-center gap-6 pb-6 border-b border-slate-100">
                        <div class="w-20 h-20 bg-[#F7F1E5] rounded-full flex flex-col items-center justify-center border border-[#E2C2BF]/50 group-hover:bg-[#C1908B] transition-colors flex-shrink-0">
                            <span class="text-3xl font-black text-slate-800 group-hover:text-white leading-none">{{ date('d', strtotime($app->appointment_date)) }}</span>
                            <span class="text-[9px] font-black text-[#C1908B] group-hover:text-white/80 uppercase mt-1">{{ date('M', strtotime($app->appointment_date)) }}</span>
                        </div>
                        
                        <div class="flex-grow space-y-2">
                            <div class="flex flex-wrap items-center gap-3">
                                <span class="text-xl font-black text-slate-800">{{ date('H:i', strtotime($app->appointment_date)) }} Seansı</span>
                                @if($app->status === 'approved')
                                    <span class="bg-emerald-50 text-emerald-600 text-[9px] font-black px-3 py-1 rounded-full uppercase border border-emerald-100">Onaylı Seans</span>
                                @elseif($app->status === 'pending')
                                    <span class="bg-amber-50 text-amber-600 text-[9px] font-black px-3 py-1 rounded-full uppercase border border-amber-100">Onay Bekliyor</span>
                                @else
                                    <span class="bg-slate-100 text-slate-500 text-[9px] font-black px-3 py-1 rounded-full uppercase border border-slate-200">İptal/Ret</span>
                                @endif
                            </div>
                            <p class="text-slate-500 text-sm italic font-medium leading-relaxed">
                                <span class="font-bold text-slate-700 not-italic">Danışan Notu:</span> "{{ $app->message ?: 'Özel bir not bırakılmamış.' }}"
                            </p>
                        </div>
                    </div>

                    {{-- Alt Kısım: SADECE ONAYLI SEANSLAR İÇİN TERAPİ NOTU ALANI --}}
                    @if($app->status === 'approved')
                        <div class="bg-slate-50 rounded-2xl p-6 border border-slate-200 shadow-inner">
                            <form action="{{ route('appointments.saveNotes', $app->id) }}" method="POST" class="space-y-4">
                                @csrf
                                @method('PATCH')
                                
                                <div>
                                    <label for="notes-{{ $app->id }}" class="block text-[10px] font-black text-slate-500 uppercase tracking-widest mb-2 ml-1">
                                        <i class="fa-solid fa-user-lens text-[#C1908B] mr-1"></i> Klinik Gözlem ve Terapi Notları (Danışan Göremez)
                                    </label>
                                    <textarea id="notes-{{ $app->id }}" name="notes" rows="4" placeholder="Bu seansa dair klinik gözlemlerinizi, uygulanan ekolü veya bir sonraki seans için hatırlatmalarınızı buraya not edin..." class="w-full bg-white border border-slate-200 text-slate-800 text-sm rounded-xl focus:ring-[#C1908B] focus:border-[#C1908B] block p-4 font-medium transition-all shadow-sm leading-relaxed">{{ old('notes', $app->notes) }}</textarea>
                                </div>

                                <div class="flex justify-end">
                                    <button type="submit" class="bg-slate-900 hover:bg-[#C1908B] text-white px-6 py-3 rounded-xl text-[10px] font-black uppercase tracking-widest transition-all shadow-md hover:shadow-lg">
                                        <i class="fa-solid fa-floppy-disk mr-1"></i> Notu Kaydet
                                    </button>
                                </div>
                            </form>
                        </div>
                    @endif
                </div>
            @empty
                <div class="text-center py-20 bg-white rounded-[3rem] border border-[#E2C2BF]/40 shadow-sm">
                    <div class="w-20 h-20 bg-[#F7F1E5] rounded-full flex items-center justify-center text-[#C1908B]/50 mx-auto mb-6 border border-[#E2C2BF]/50">
                        <i class="fa-solid fa-clipboard-list text-3xl"></i>
                    </div>
                    <p class="text-slate-400 font-bold italic">Bu danışanla henüz geçmiş bir seans kaydı bulunmuyor.</p>
                </div>
            @endforelse
        </div>
    </div>
</x-app-layout>