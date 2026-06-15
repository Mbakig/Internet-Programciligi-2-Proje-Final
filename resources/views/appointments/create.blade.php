<x-app-layout>
    {{-- Sıcak Krem Arka Plan --}}
    <div class="min-h-screen bg-[#F7F1E5] pb-14 pt-8">

        {{-- Ana İçerik --}}
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">

            {{-- Geri Dönüş Linki --}}
            <div class="mb-8">
                <a href="{{ route('dashboard') }}" class="inline-flex items-center gap-2 text-sm font-black text-slate-500 hover:text-[#C1908B] uppercase tracking-widest transition-colors">
                    <i class="fa-solid fa-arrow-left"></i> Panele Dön
                </a>
            </div>

            {{-- Form Kartı --}}
            <div class="bg-white rounded-[3rem] p-8 md:p-12 border border-[#E2C2BF]/40 shadow-xl shadow-[#C1908B]/10 relative overflow-hidden">
                
                {{-- Sağ Üst Rose Dekor --}}
                <div class="absolute right-0 top-0 w-[300px] h-[300px] bg-[#C1908B] opacity-10 blur-[80px] rounded-full pointer-events-none -mr-20 -mt-20"></div>

                {{-- Başlık --}}
                <div class="relative z-10 flex items-center gap-5 pb-8 border-b border-slate-100 mb-8">
                    <div class="w-16 h-16 bg-slate-900 rounded-2xl flex items-center justify-center text-[#C1908B] shadow-md transform -rotate-3">
                        <i class="fa-solid fa-calendar-plus text-2xl"></i>
                    </div>
                    <div>
                        <h2 class="text-3xl font-black text-slate-800 tracking-tight">Yeni Seans Planla</h2>
                        <p class="text-slate-500 italic mt-1 text-sm">Uzmanınızı ve size uygun olan zaman dilimini seçin.</p>
                    </div>
                </div>

                <form method="POST" action="{{ route('appointments.store') }}" class="relative z-10 space-y-8">
                    @csrf

                    {{-- 1. Uzman Seçimi --}}
                    <div>
                        <label for="psychologist_id" class="block text-[10px] font-black text-slate-500 uppercase tracking-widest mb-3 ml-2">
                            <i class="fa-solid fa-user-doctor text-[#C1908B] mr-1"></i> Klinik Uzman Seçimi
                        </label>
                        <div class="relative">
                            <select id="psychologist_id" name="psychologist_id" required class="w-full bg-slate-50 border border-slate-200 text-slate-800 text-sm rounded-2xl focus:ring-[#C1908B] focus:border-[#C1908B] block p-4 font-bold appearance-none transition-all cursor-pointer">
                                <option value="" disabled selected>Hangi uzmanımızla görüşmek istersiniz?</option>
                                @foreach($psychologists as $psy)
                                    <option value="{{ $psy->id }}">{{ $psy->name }} - {{ $psy->specialty ?? 'Klinik Psikolog' }}</option>
                                @endforeach
                            </select>
                            <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-5 text-slate-400">
                                <i class="fa-solid fa-chevron-down"></i>
                            </div>
                        </div>
                        <x-input-error :messages="$errors->get('psychologist_id')" class="mt-2" />
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        {{-- 2. Tarih Seçimi --}}
                        <div>
                            <label for="appointment_date_only" class="block text-[10px] font-black text-slate-500 uppercase tracking-widest mb-3 ml-2">
                                <i class="fa-regular fa-calendar text-[#C1908B] mr-1"></i> Tarih Seçiniz
                            </label>
                            <input type="date" id="appointment_date_only" name="appointment_date_only" required min="{{ date('Y-m-d') }}" class="w-full bg-slate-50 border border-slate-200 text-slate-800 text-sm rounded-2xl focus:ring-[#C1908B] focus:border-[#C1908B] block p-4 font-bold transition-all uppercase tracking-wider cursor-pointer">
                            <x-input-error :messages="$errors->get('appointment_date_only')" class="mt-2" />
                        </div>

                        {{-- 3. Saat Slotları (Grid Yapısı ve Akıllı Butonlar) --}}
                        <div>
                            <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest mb-3 ml-2">
                                <i class="fa-regular fa-clock text-[#C1908B] mr-1"></i> Uygun Saat Dilimleri
                            </label>
                            
                            <div class="grid grid-cols-3 sm:grid-cols-4 gap-3">
                                {{-- Sabah Seansları --}}
                                @foreach(['09:00', '10:00', '11:00'] as $time)
                                    <label class="cursor-pointer">
                                        <input type="radio" name="appointment_time_only" value="{{ $time }}" required class="peer sr-only">
                                        <div class="rounded-xl border border-slate-200 bg-slate-50 py-3 text-center text-sm font-black text-slate-500 transition-all duration-300 hover:border-[#C1908B] peer-checked:border-[#C1908B] peer-checked:bg-[#C1908B] peer-checked:text-white peer-checked:shadow-md">
                                            {{ $time }}
                                        </div>
                                    </label>
                                @endforeach
                                
                                {{-- Öğle Arası Boşluk --}}
                                <div class="col-span-1 hidden sm:block"></div>

                                {{-- Öğleden Sonra Seansları --}}
                                @foreach(['13:00', '14:00', '15:00', '16:00', '17:00'] as $time)
                                    <label class="cursor-pointer">
                                        <input type="radio" name="appointment_time_only" value="{{ $time }}" required class="peer sr-only">
                                        <div class="rounded-xl border border-slate-200 bg-slate-50 py-3 text-center text-sm font-black text-slate-500 transition-all duration-300 hover:border-[#C1908B] peer-checked:border-[#C1908B] peer-checked:bg-[#C1908B] peer-checked:text-white peer-checked:shadow-md">
                                            {{ $time }}
                                        </div>
                                    </label>
                                @endforeach
                            </div>
                            <x-input-error :messages="$errors->get('appointment_time_only')" class="mt-2" />
                        </div>
                    </div>

                    {{-- 4. Not / Mesaj Alanı --}}
                    <div>
                        <label for="message" class="block text-[10px] font-black text-slate-500 uppercase tracking-widest mb-3 ml-2">
                            <i class="fa-regular fa-comment-dots text-[#C1908B] mr-1"></i> Uzmanınıza İletmek İstedikleriniz (Opsiyonel)
                        </label>
                        <textarea id="message" name="message" rows="3" placeholder="Görüşme öncesi belirtmek istediğiniz bir konu var mı?" class="w-full bg-slate-50 border border-slate-200 text-slate-800 text-sm rounded-2xl focus:ring-[#C1908B] focus:border-[#C1908B] block p-4 font-medium transition-all resize-none">{{ old('message') }}</textarea>
                        <x-input-error :messages="$errors->get('message')" class="mt-2" />
                    </div>

                    {{-- Gönder Butonu --}}
                    <div class="pt-4 flex justify-end border-t border-slate-100">
                        <button type="submit" class="bg-[#C1908B] hover:bg-slate-900 text-white px-10 py-4 rounded-2xl text-[10px] font-black uppercase tracking-[0.2em] transition-all duration-300 shadow-xl shadow-[#C1908B]/20 hover:-translate-y-1 flex items-center gap-3">
                            Randevu Talebini Gönder <i class="fa-solid fa-arrow-right"></i>
                        </button>
                    </div>

                </form>
            </div>
        </div>
    </div>
</x-app-layout>