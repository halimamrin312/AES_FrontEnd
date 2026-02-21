@props(['terima_title'])

<x-layout title="{{ $terima_title }}">
    <x-sidebar title="{{ $terima_title }}">

        <div class="p-6 lg:p-10 space-y-10">

            {{-- HEADER SECTION --}}
            <div class="relative overflow-hidden rounded-2xl bg-gradient-to-r from-indigo-700 to-blue-600 p-8 shadow-xl text-white">
                <div class="relative z-10 flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
                    <div>
                        <h1 class="text-3xl font-bold tracking-tight">
                            AES SMAN 16 PKU
                        </h1>
                        <p class="text-indigo-100 mt-2 max-w-xl">
                            Automated Essay Scoring System. Kelola bank soal, pantau ujian, dan lihat hasil penilaian AI secara real-time.
                        </p>
                    </div>
                    @php
                        $isExamActive = \Illuminate\Support\Facades\Cache::get('exam_mode_active', false);
                    @endphp
                    <div class="flex items-center gap-2 px-4 py-2 bg-white/20 backdrop-blur-md rounded-full border border-white/10 shadow-sm">
                        <span class="relative flex h-3 w-3">
                          <span class="animate-ping absolute inline-flex h-full w-full rounded-full {{ $isExamActive ? 'bg-emerald-400' : 'bg-rose-400' }} opacity-75"></span>
                          <span class="relative inline-flex rounded-full h-3 w-3 {{ $isExamActive ? 'bg-emerald-500' : 'bg-rose-500' }}"></span>
                        </span>
                        <span class="text-sm font-medium">Ujian: {{ $isExamActive ? 'Aktif' : 'Non-Aktif' }}</span>
                    </div>
                </div>
                
                {{-- Decorative Shapes --}}
                <div class="absolute top-0 right-0 -mr-16 -mt-16 w-64 h-64 rounded-full bg-white/10 blur-3xl"></div>
                <div class="absolute bottom-0 left-0 -ml-16 -mb-16 w-48 h-48 rounded-full bg-black/10 blur-2xl"></div>
            </div>

            {{-- STAT CARDS ROW --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-5">

                {{-- Card 1: Bank Soal --}}
                <div class="group relative overflow-hidden bg-base-100 hover:bg-base-100/80 transition-all duration-300 p-5 rounded-2xl border border-base-200 shadow-sm hover:shadow-md hover:-translate-y-1">
                    <div class="absolute right-0 top-0 p-3 opacity-10 group-hover:opacity-20 transition-opacity text-indigo-600">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-16 h-16" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" /></svg>
                    </div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-base-content/50">Bank Soal</p>
                    <div class="flex items-baseline gap-1 mt-2">
                        <p class="text-3xl font-bold text-indigo-600">{{ $totalSoal }}</p>
                        <span class="text-xs text-base-content/60">set</span>
                    </div>
                </div>

                {{-- Card 2: Publish --}}
                <div class="group relative overflow-hidden bg-base-100 hover:bg-base-100/80 transition-all duration-300 p-5 rounded-2xl border border-base-200 shadow-sm hover:shadow-md hover:-translate-y-1">
                     <div class="absolute right-0 top-0 p-3 opacity-10 group-hover:opacity-20 transition-opacity text-blue-500">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-16 h-16" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.368 2.684 3 3 0 00-5.368-2.684z" /></svg>
                    </div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-base-content/50">Terbit</p>
                    <div class="flex items-baseline gap-1 mt-2">
                         <p class="text-3xl font-bold text-blue-500">{{ $totalPublish }}</p>
                         <span class="text-xs text-base-content/60">paket</span>
                    </div>
                </div>

                {{-- Card 3: Jawaban Masuk --}}
                <div class="group relative overflow-hidden bg-base-100 hover:bg-base-100/80 transition-all duration-300 p-5 rounded-2xl border border-base-200 shadow-sm hover:shadow-md hover:-translate-y-1">
                     <div class="absolute right-0 top-0 p-3 opacity-10 group-hover:opacity-20 transition-opacity text-amber-500">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-16 h-16" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>
                    </div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-base-content/50">Jawaban Masuk</p>
                     <div class="flex items-baseline gap-1 mt-2">
                        <p class="text-3xl font-bold text-amber-500">{{ $jawabanMasuk }}</p>
                        <span class="text-xs text-base-content/60">file</span>
                     </div>
                </div>

                {{-- Card 4: Sudah Dinilai --}}
                <div class="group relative overflow-hidden bg-base-100 hover:bg-base-100/80 transition-all duration-300 p-5 rounded-2xl border border-base-200 shadow-sm hover:shadow-md hover:-translate-y-1">
                    <div class="absolute right-0 top-0 p-3 opacity-10 group-hover:opacity-20 transition-opacity text-emerald-500">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-16 h-16" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                    </div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-base-content/50">Sudah Dinilai</p>
                     <div class="flex items-baseline gap-1 mt-2">
                        <p class="text-3xl font-bold text-emerald-500">{{ $jawabanDinilai }}</p>
                        <span class="text-xs text-base-content/60">siswa</span>
                     </div>
                </div>

                {{-- Card 5: Rata-rata Skor --}}
                <div class="group relative overflow-hidden bg-base-100 hover:bg-base-100/80 transition-all duration-300 p-5 rounded-2xl border border-base-200 shadow-sm hover:shadow-md hover:-translate-y-1">
                     <div class="absolute right-0 top-0 p-3 opacity-10 group-hover:opacity-20 transition-opacity text-rose-500">
                          <svg xmlns="http://www.w3.org/2000/svg" class="w-16 h-16" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" /></svg>
                    </div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-base-content/50">Rata-rata Skor</p>
                     <div class="flex items-baseline gap-1 mt-2">
                         <p class="text-3xl font-bold text-rose-500">{{ $rataRataNilai }}</p>
                     </div>
                </div>

            </div>

            {{-- MAIN GRID CONTENT --}}
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

                {{-- LEFT COLUMN --}}
                <div class="lg:col-span-2 space-y-6">
                     {{-- QUICK ACTIONS --}}
                    <div class="bg-base-100 border border-base-200 rounded-2xl p-6 shadow-sm">
                        <div class="flex items-center gap-3 mb-6">
                             <div class="p-2 bg-indigo-100 text-indigo-600 rounded-lg">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 13.5l10.5-11.25L12 10.5h8.25L9.75 21.75 12 13.5H3.75z" />
                                </svg>
                             </div>
                            <h2 class="font-bold text-lg text-base-content">Aksi Cepat</h2>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                            <a href="{{ route('banksoal.index') }}"
                               class="group flex flex-col items-center justify-center p-6 rounded-xl border border-dashed border-base-300 hover:border-violet-500 hover:bg-violet-50 transition-all duration-200">
                                <div class="w-12 h-12 rounded-full bg-violet-100 text-violet-600 flex items-center justify-center mb-3 group-hover:scale-110 transition-transform">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6">
                                      <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 7.5l-.625 10.632a2.25 2.25 0 01-2.247 2.118H6.622a2.25 2.25 0 01-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125z" />
                                    </svg>
                                </div>
                                <span class="font-medium text-sm group-hover:text-violet-700">Bank Soal</span>
                                <span class="text-xs text-base-content/50 mt-1">Kelola Materi</span>
                            </a>

                            <a href="{{ route('publishsoal.index') }}"
                               class="group flex flex-col items-center justify-center p-6 rounded-xl border border-dashed border-base-300 hover:border-blue-500 hover:bg-blue-50 transition-all duration-200">
                                <div class="w-12 h-12 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center mb-3 group-hover:scale-110 transition-transform">
                                   <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6">
                                      <path stroke-linecap="round" stroke-linejoin="round" d="M6 12L3.269 3.126A59.768 59.768 0 0121.485 12 59.77 59.77 0 013.27 20.876L5.999 12zm0 0h7.5" />
                                    </svg>
                                </div>
                                <span class="font-medium text-sm group-hover:text-blue-700">Mulai Ujian</span>
                                <span class="text-xs text-base-content/50 mt-1">Publish Token</span>
                            </a>

                            <a href="{{ route('manajemenjawaban.index') }}"
                               class="group flex flex-col items-center justify-center p-6 rounded-xl border border-dashed border-base-300 hover:border-pink-500 hover:bg-pink-50 transition-all duration-200">
                                <div class="w-12 h-12 rounded-full bg-pink-100 text-pink-600 flex items-center justify-center mb-3 group-hover:scale-110 transition-transform">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6">
                                      <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                </div>
                                <span class="font-medium text-sm group-hover:text-pink-700">Hasil AES</span>
                                <span class="text-xs text-base-content/50 mt-1">Cek Nilai AI</span>
                            </a>
                        </div>
                    </div>
                    
                    {{-- SYSTEM INFO --}}
                    <div class="bg-base-100 border border-base-200 rounded-2xl p-6 shadow-sm">
                        <div class="flex items-center gap-3 mb-6">
                            <div class="p-2 bg-emerald-100 text-emerald-600 rounded-lg">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-5">
                                  <path stroke-linecap="round" stroke-linejoin="round" d="M9 17.25v1.007a3 3 0 01-.879 2.122L7.5 21h9l-.621-.621A3 3 0 0115 18.257V17.25m6-12V15a2.25 2.25 0 01-2.25 2.25H5.25A2.25 2.25 0 013 15V5.25m18 0A2.25 2.25 0 0018.75 3H5.25A2.25 2.25 0 003 5.25m18 0V12a2.25 2.25 0 01-2.25 2.25H5.25A2.25 2.25 0 013 12V5.25" />
                                </svg>
                             </div>
                            <h2 class="font-bold text-lg text-base-content">Informasi Sistem</h2>
                        </div>
    
                         <div class="space-y-4">
                            <div class="flex items-center justify-between p-3 rounded-lg bg-base-200/50">
                                <div class="flex items-center gap-3">
                                    <div class="w-2 h-2 rounded-full bg-emerald-500"></div>
                                    <span class="text-sm font-medium">Server API Scoring</span>
                                </div>
                                <div class="text-xs font-semibold text-emerald-600 bg-emerald-100 px-2 py-1 rounded">Normal</div>
                            </div>
                            
                            <div class="flex items-center justify-between p-3 rounded-lg bg-base-200/50">
                                <div class="flex items-center gap-3">
                                    <div class="w-2 h-2 rounded-full bg-blue-500"></div>
                                    <span class="text-sm font-medium">Token Tersedia</span>
                                </div>
                                <div class="text font-bold">{{ $tokenAktif }}</div>
                            </div>

                            <div class="flex items-center justify-between p-3 rounded-lg bg-base-200/50">
                                <div class="flex items-center gap-3">
                                    <div class="w-2 h-2 rounded-full bg-rose-500"></div>
                                    <span class="text-sm font-medium">Token Terpakai</span>
                                </div>
                                <div class="text font-bold">{{ $tokenTerpakai }}</div>
                            </div>
                         </div>
                    </div>
                </div>

                {{-- RIGHT COLUMN --}}
                <div class="space-y-6">
                    {{-- OVERVIEW WIDGET --}}
                    <div class="bg-base-100 border border-base-200 rounded-2xl p-6 shadow-sm h-full">
                         <h2 class="font-bold text-lg text-base-content mb-6">Ringkasan Penilaian</h2>
                         
                         <div class="relative pt-2">
                             <div class="flex items-end gap-2 mb-2">
                                 <span class="text-4xl font-bold text-indigo-600">{{ $jawabanDinilai }}</span>
                                 <span class="text-sm text-base-content/60 mb-1.5">Siswa dinilai AI</span>
                             </div>
                             
                             @php
                                $percentDinilai = $jawabanMasuk > 0 ? ($jawabanDinilai / $jawabanMasuk) * 100 : 0;
                             @endphp

                             <div class="w-full bg-base-200 rounded-full h-2.5 mt-4">
                                <div class="bg-indigo-600 h-2.5 rounded-full transition-all duration-1000" style="width: {{ $percentDinilai }}%"></div>
                            </div>
                            <div class="flex justify-between text-xs text-base-content/50 mt-2">
                                <span>Progress Penilaian</span>
                                <span>{{ round($percentDinilai) }}% Berhasil</span>
                            </div>
                             
                             <div class="mt-8 space-y-4">
                                 <div class="flex justify-between items-center text-sm border-b border-base-200 pb-3">
                                     <span class="text-base-content/70">Total Berkas Jawaban</span>
                                     <span class="font-semibold">{{ $jawabanMasuk }}</span>
                                 </div>
                                 <div class="flex justify-between items-center text-sm border-b border-base-200 pb-3">
                                     <span class="text-base-content/70">Antrian Penilaian</span>
                                     <span class="font-semibold text-rose-500">{{ $jawabanMasuk - $jawabanDinilai }}</span>
                                 </div>
                                 <div class="flex justify-between items-center text-sm pb-1">
                                     <span class="text-base-content/70">Rata-rata Skor AES</span>
                                     <span class="font-bold text-indigo-600 text-lg">{{ $rataRataNilai }}</span>
                                 </div>
                             </div>
                         </div>
                    </div>
                </div>

            </div>

        </div>

    </x-sidebar>
</x-layout>
