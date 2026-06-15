<x-app-layout>
    {{-- Sıcak Krem Arka Plan --}}
    <div class="min-h-screen bg-[#F7F1E5] pb-14">
        
        {{-- Üst Bar (Header) --}}
        <div class="bg-white/80 backdrop-blur-lg border-b border-[#E2C2BF]/50 shadow-sm sticky top-0 z-50">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between items-center h-20">
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 bg-gradient-to-br from-[#C1908B] to-[#a37571] rounded-2xl flex items-center justify-center text-white shadow-md shadow-[#C1908B]/30">
                            <i class="fa-solid fa-address-book text-xl"></i>
                        </div>
                        <h2 class="font-black text-xl md:text-2xl text-slate-800 tracking-tighter uppercase">Danışan Portföyü</h2>
                    </div>
                    <a href="{{ route('dashboard') }}" class="hidden md:flex items-center gap-2 px-5 py-2.5 bg-slate-50 hover:bg-[#C1908B] hover:text-white transition-colors rounded-xl border border-[#E2C2BF]/50 text-slate-600 text-xs font-bold uppercase tracking-widest cursor-pointer shadow-sm">
                        <i class="fa-solid fa-arrow-left"></i> Panele Dön
                    </a>
                </div>
            </div>
        </div>

        {{-- Ana İçerik --}}
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-12 space-y-10">

            {{-- Sayfa Başlığı ve Özet --}}
            <div class="flex flex-col md:flex-row justify-between items-start md:items-end gap-6 mb-8 border-b border-[#E2C2BF]/30 pb-6">
                <div>
                    <h3 class="text-3xl font-black text-slate-900 tracking-tight">Aktif Danışanlarım</h3>
                    <p class="text-slate-500 italic mt-2 text-sm">Sistemde onaylı randevusu bulunan ve süreç yürüttüğünüz tüm kişiler.</p>
                </div>
                
                @if($clients->count() > 0)
                <div class="bg-slate-900 px-6 py-3 rounded-2xl shadow-lg shadow-slate-900/20 flex items-center gap-3">
                    <i class="fa-solid fa-users text-[#C1908B]"></i>
                    <span class="text-xs font-black text-white uppercase tracking-widest">{{ $clients->count() }} Kayıtlı Kişi</span>
                </div>
                @endif
            </div>

            {{-- Danışan Kartları (Merkezlenmiş, Orantılı Grid) --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-8">
                @forelse($clients as $client)
                    <div class="bg-white rounded-[2.5rem] p-8 border border-[#E2C2BF]/40 shadow-sm hover:shadow-2xl hover:shadow-[#C1908B]/20 transition-all duration-500 hover:-translate-y-2 flex flex-col items-center text-center h-[360px] relative overflow-hidden group">
                        
                        {{-- Kart Üstü Hafif Rose Renk Geçişi --}}
                        <div class="absolute top-0 left-0 w-full h-24 bg-gradient-to-b from-[#C1908B]/10 to-transparent pointer-events-none transition-opacity duration-500 group-hover:opacity-100 opacity-50"></div>

                        {{-- Profil İkonu (Tam Ortada) --}}
                        <div class="relative z-10 w-20 h-20 bg-white rounded-[1.5rem] flex items-center justify-center text-[#C1908B] text-2xl font-black border-2 border-[#E2C2BF]/50 shadow-md group-hover:bg-[#C1908B] group-hover:text-white transition-all duration-500 group-hover:scale-110 group-hover:rotate-3 mb-4 mt-2">
                            {{ mb_substr($client->name, 0, 1) }}
                        </div>

                        {{-- İsim ve Etiket --}}
                        <div class="relative z-10 w-full">
                            <h4 class="text-xl font-extrabold text-slate-800 tracking-tight group-hover:text-[#C1908B] transition-colors line-clamp-1">
                                {{ $client->name }}
                            </h4>
                            <div class="mt-3">
                                <span class="bg-[#F7F1E5] text-[#C1908B] px-4 py-1.5 rounded-full text-[9px] font-black uppercase tracking-widest">Klinik Danışanı</span>
                            </div>
                        </div>

                        {{-- İletişim Bilgileri (Zarif İkonlu) --}}
                        <div class="mt-6 w-full space-y-2 flex-grow">
                            <div class="flex items-center justify-center gap-2 text-sm font-medium text-slate-500 group-hover:text-slate-700 transition-colors">
                                <i class="fa-solid fa-envelope text-[#C1908B]/60"></i>
                                <span class="truncate max-w-[180px]">{{ $client->email }}</span>
                            </div>
                        </div>

                        {{-- Alt Aksiyon Butonu (LİNK OLARAK DÜZELTİLDİ) --}}
                        <div class="mt-auto w-full relative z-10">
                            <a href="{{ route('clients.history', $client->id) }}" class="w-full flex items-center justify-center gap-2 bg-slate-50 hover:bg-slate-900 text-slate-600 hover:text-white border border-slate-200 hover:border-slate-800 px-6 py-4 rounded-2xl text-[10px] font-black uppercase tracking-[0.2em] transition-all duration-300 shadow-sm hover:shadow-lg">
                                <i class="fa-solid fa-folder-open"></i> Seans Geçmişi
                            </a>
                        </div>
                    </div>
                @empty
                    {{-- Boş Durum --}}
                    <div class="col-span-full py-20 text-center">
                        <div class="w-24 h-24 bg-white rounded-3xl flex items-center justify-center text-[#C1908B]/40 mx-auto mb-6 border border-[#E2C2BF]/40 shadow-sm">
                            <i class="fa-solid fa-user-slash text-4xl"></i>
                        </div>
                        <h4 class="text-2xl font-black text-slate-800 mb-3 tracking-tight">Henüz Danışan Yok</h4>
                        <p class="text-slate-500 font-medium italic max-w-md mx-auto">
                            Onayladığınız randevular oluştukça, danışanlarınızın profil kartları burada çok şık bir şekilde listelenecektir.
                        </p>
                        <a href="{{ route('appointments.index') }}" class="inline-block mt-8 bg-[#C1908B] text-white px-8 py-3 rounded-xl text-xs font-black uppercase tracking-widest hover:bg-slate-900 transition-colors shadow-md">
                            Talepleri İncele
                        </a>
                    </div>
                @endforelse
            </div>

        </div>
    </div>
</x-app-layout>