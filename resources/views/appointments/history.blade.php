<x-app-layout>
    {{-- Sıcak Krem Arka Plan --}}
    <div class="min-h-screen bg-[#F7F1E5] pb-14">
        
        {{-- Üst Bar (Header) --}}
        <div class="bg-white/80 backdrop-blur-lg border-b border-[#E2C2BF]/50 shadow-sm sticky top-0 z-50">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between items-center h-20">
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 bg-gradient-to-br from-[#C1908B] to-[#a37571] rounded-2xl flex items-center justify-center text-white shadow-md shadow-[#C1908B]/30">
                            <i class="fa-solid fa-clock-rotate-left text-xl"></i>
                        </div>
                        <h2 class="font-black text-xl md:text-2xl text-slate-800 tracking-tighter uppercase">Randevu Geçmişim</h2>
                    </div>
                    <a href="{{ route('dashboard') }}" class="hidden md:flex items-center gap-2 px-5 py-2.5 bg-slate-50 hover:bg-[#C1908B] hover:text-white transition-colors rounded-xl border border-[#E2C2BF]/50 text-slate-600 text-xs font-bold uppercase tracking-widest cursor-pointer shadow-sm">
                        <i class="fa-solid fa-arrow-left"></i> Panele Dön
                    </a>
                </div>
            </div>
        </div>

        {{-- Ana İçerik --}}
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 mt-12 space-y-8">

            {{-- Sayfa Başlığı ve Özet --}}
            <div class="flex flex-col md:flex-row justify-between items-start md:items-end gap-6 mb-8 border-b border-[#E2C2BF]/30 pb-6">
                <div>
                    <h3 class="text-3xl font-black text-slate-900 tracking-tight">Kayıtlı Seanslarım</h3>
                    <p class="text-slate-500 italic mt-2 text-sm">Geçmiş ve gelecek tüm randevularınızın onay durumlarını buradan takip edebilirsiniz.</p>
                </div>
                
                @if($appointments->count() > 0)
                <div class="bg-slate-900 px-6 py-3 rounded-2xl shadow-lg shadow-slate-900/20 flex items-center gap-3">
                    <i class="fa-solid fa-list-check text-[#C1908B]"></i>
                    <span class="text-xs font-black text-white uppercase tracking-widest">{{ $appointments->count() }} Kayıtlı İşlem</span>
                </div>
                @endif
            </div>

            {{-- Randevu Listesi (İnce Çizgili ve Zarif Tasarım) --}}
            <div class="space-y-4">
                @forelse($appointments as $app)
                    <div class="bg-white rounded-3xl p-6 border border-[#E2C2BF]/40 shadow-sm hover:shadow-md hover:border-[#C1908B]/30 transition-all duration-300 flex flex-col md:flex-row items-center gap-6 relative group">
                        
                        {{-- Sol Kısım: Tam Yuvarlak Tarih/Saat --}}
                        <div class="flex-shrink-0 flex flex-col items-center justify-center w-24 h-24 bg-[#F7F1E5] rounded-full border border-[#E2C2BF]/50 group-hover:border-[#C1908B]/40 group-hover:bg-[#C1908B] transition-colors duration-300">
                            <span class="text-[#C1908B] group-hover:text-white/80 text-[10px] font-black uppercase tracking-widest">{{ date('M', strtotime($app->appointment_date)) }}</span>
                            <span class="text-3xl font-black text-slate-800 group-hover:text-white leading-none my-1">{{ date('d', strtotime($app->appointment_date)) }}</span>
                            <span class="text-slate-500 group-hover:text-white font-bold text-xs">{{ date('H:i', strtotime($app->appointment_date)) }}</span>
                        </div>

                        {{-- Orta Kısım: Uzman Bilgisi ve Not --}}
                        <div class="flex-grow w-full md:border-l border-[#E2C2BF]/30 md:pl-6 space-y-3">
                            <div class="flex items-center gap-3">
                                <h4 class="text-xl font-extrabold text-slate-900 group-hover:text-[#C1908B] transition-colors">{{ $app->psychologist->name }}</h4>
                                <span class="bg-[#C1908B]/5 border border-[#C1908B]/20 text-[#C1908B] px-3 py-1 rounded-full text-[9px] font-black uppercase tracking-widest">
                                    {{ $app->psychologist->specialty ?? 'Klinik Psikolog' }}
                                </span>
                            </div>
                            
                            <div class="border-l-2 border-slate-200 pl-4 py-1">
                                <p class="text-slate-500 text-sm italic font-medium leading-relaxed">
                                    "{{ $app->message ?: 'Bu randevu için özel bir not bırakmadınız.' }}"
                                </p>
                            </div>
                        </div>

                        {{-- Sağ Kısım: Durum Etiketi ve İptal Butonu --}}
                        <div class="flex-shrink-0 w-full md:w-auto flex flex-col items-end gap-3">
                            
                            {{-- Durum Badge'leri --}}
                            @if($app->status === 'pending')
                                <span class="bg-amber-50 text-amber-600 border border-amber-200 px-5 py-2 rounded-full text-[10px] font-black uppercase tracking-widest flex items-center gap-2">
                                    <i class="fa-solid fa-clock-rotate-left"></i> Onay Bekliyor
                                </span>
                            @elseif($app->status === 'approved')
                                <span class="bg-emerald-50 text-emerald-600 border border-emerald-200 px-5 py-2 rounded-full text-[10px] font-black uppercase tracking-widest flex items-center gap-2">
                                    <i class="fa-solid fa-check"></i> Onaylandı
                                </span>
                            @elseif($app->status === 'rejected')
                                <span class="bg-red-50 text-red-600 border border-red-200 px-5 py-2 rounded-full text-[10px] font-black uppercase tracking-widest flex items-center gap-2">
                                    <i class="fa-solid fa-xmark"></i> Reddedildi
                                </span>
                            @else
                                <span class="bg-slate-100 text-slate-500 border border-slate-200 px-5 py-2 rounded-full text-[10px] font-black uppercase tracking-widest flex items-center gap-2">
                                    <i class="fa-solid fa-ban"></i> İptal Edildi
                                </span>
                            @endif

                            {{-- Sadece bekleyen veya onaylanan gelecekteki randevular iptal edilebilir --}}
                            @if(in_array($app->status, ['pending', 'approved']) && strtotime($app->appointment_date) > time())
                                <form action="{{ route('appointments.cancel', $app->id) }}" method="POST">
                                    @csrf @method('PATCH')
                                    <button type="submit" onclick="return confirm('Bu randevuyu iptal etmek istediğinize emin misiniz?')" class="text-xs font-bold text-slate-400 hover:text-red-500 transition-colors uppercase tracking-widest mt-2 underline decoration-slate-200 hover:decoration-red-300 underline-offset-4">
                                        İptal Et
                                    </button>
                                </form>
                            @endif

                        </div>
                    </div>
                @empty
                    {{-- Boş Durum --}}
                    <div class="py-20 text-center bg-white rounded-3xl border border-[#E2C2BF]/40 shadow-sm">
                        <div class="w-20 h-20 bg-[#F7F1E5] rounded-full flex items-center justify-center text-[#C1908B]/50 mx-auto mb-6 border border-[#E2C2BF]/50">
                            <i class="fa-solid fa-clipboard-list text-3xl"></i>
                        </div>
                        <h4 class="text-2xl font-extrabold text-slate-800 mb-2">Seans Kaydı Bulunamadı</h4>
                        <p class="text-slate-500 font-medium max-w-sm mx-auto mb-6">
                            Henüz planlanmış bir randevunuz bulunmuyor. İyileşme yolculuğunuza başlamak için hemen bir uzman seçebilirsiniz.
                        </p>
                        <a href="{{ route('appointments.create') }}" class="inline-block bg-[#C1908B] text-white px-8 py-3 rounded-xl text-xs font-black uppercase tracking-widest hover:bg-slate-900 transition-colors shadow-md">
                            Yeni Randevu Al
                        </a>
                    </div>
                @endforelse
            </div>

        </div>
    </div>
</x-app-layout>