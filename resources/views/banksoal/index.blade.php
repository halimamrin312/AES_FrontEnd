<x-layout title="{{ $terima_title }}">
    <x-sidebar title="{{ $terima_title }}">
        
        <div class="flex flex-col lg:flex-row h-[calc(100vh-8rem)] gap-6">

            {{-- SIDEBAR KIRI: LIST FILES --}}
            <div class="w-full lg:w-1/4 flex flex-col gap-4">
                
                {{-- Header Sidebar --}}
                <div class="bg-base-100 p-4 rounded-xl border border-base-200 shadow-sm">
                    <h2 class="font-bold text-lg mb-1">Arsip Soal</h2>
                    <p class="text-xs text-base-content/60">Pilih file untuk dikelola</p>
                </div>

                {{-- List Container --}}
                <div class="bg-base-100 rounded-xl border border-base-200 shadow-sm flex-1 overflow-hidden flex flex-col">
                    <div class="p-2 overflow-y-auto flex-1 space-y-1">
                        @forelse ($list_files as $file)
                            <a href="{{ route('banksoal.index', ['namaberkas' => $file]) }}" 
                               class="flex items-center justify-between p-3 rounded-lg transition-colors group {{ $file === $file_terpilih ? 'bg-indigo-50 text-indigo-700 border border-indigo-100' : 'hover:bg-base-200 border border-transparent' }}">
                                <div class="flex items-center gap-3">
                                    <div class="p-2 rounded bg-base-200 {{ $file === $file_terpilih ? 'bg-indigo-100 text-indigo-600' : 'text-base-content/50' }}">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                        </svg>
                                    </div>
                                    <div class="flex flex-col">
                                        <span class="font-medium text-sm truncate max-w-[140px]" title="{{ $file }}">
                                            {{ $file }}
                                        </span>
                                        <span class="text-[10px] opacity-60">CSV File</span>
                                    </div>
                                </div>
                                @if($file === $file_terpilih)
                                    <div class="w-2 h-2 rounded-full bg-indigo-500"></div>
                                @endif
                            </a>
                        @empty
                            <div class="p-8 text-center text-base-content/50">
                                <p class="text-sm">Belum ada file soal.</p>
                            </div>
                        @endforelse
                    </div>

                </div>
            </div>

            {{-- KONTEN KANAN: EDITOR / PREVIEW --}}
            <div class="w-full lg:w-3/4 flex flex-col gap-4">
                
                {{-- Banner/Header Area Content --}}
                @if($file_terpilih)
                     <div class="bg-gradient-to-r from-indigo-600 to-violet-600 rounded-xl p-6 text-white shadow-lg flex justify-between items-center relative overflow-hidden">
                        {{-- Background Pattern --}}
                        <div class="absolute top-0 right-0 -mt-10 -mr-10 w-40 h-40 bg-white/10 rounded-full blur-2xl"></div>
                        
                        <div class="relative z-10">
                            <h1 class="text-2xl font-bold tracking-tight">{{ $file_terpilih }}</h1>
                            <p class="text-indigo-100 text-sm mt-1 opacity-90">Mode Pratinjau</p>
                        </div>

                         <div class="relative z-10 flex gap-2">
                             <a href="{{ route('banksoal.index') }}" class="btn btn-sm btn-ghost text-white hover:bg-white/20">
                                Tutup File
                             </a>
                         </div>
                    </div>
                    
                    {{-- AREA TAMPIL DATA --}}
                     <div class="bg-base-100 rounded-xl border border-base-200 shadow-sm flex-1 p-6 overflow-y-auto">
                        <x-banksoal.tampildata 
                            :terima_title="$terima_title" 
                            :list_files="$list_files" 
                            :soal_aktif="$soal_aktif"
                            :file_terpilih="$file_terpilih" 
                            :data="$data" 
                        />
                    </div>

                @else
                    {{-- DEFAULT STATE: TABS UNTUK BUAT BARU/UPLOAD --}}
                     <div class="bg-base-100 rounded-xl border border-base-200 shadow-sm flex-1 p-1 overflow-y-auto">
                        
                        <div role="tablist" class="tabs tabs-lifted tabs-lg p-4">
                            
                            {{-- TAB 1: UPLOAD FILE --}}
                            <input type="radio" name="main_tabs" role="tab" class="tab min-w-[120px]" aria-label="Upload File" checked />
                            <div role="tabpanel" class="tab-content bg-base-100 border-base-300 rounded-box p-8 min-h-[400px]">
                                <x-banksoal.uploaddata />
                            </div>

                            {{-- TAB 2: INPUT MANUAL --}}
                            <input type="radio" name="main_tabs" role="tab" class="tab min-w-[120px]" aria-label="Input Manual" />
                            <div role="tabpanel" class="tab-content bg-base-100 border-base-300 rounded-box p-8 min-h-[400px]">
                                 <h3 class="font-bold text-lg mb-4 flex items-center gap-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-secondary" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" /></svg>
                                    Editor Soal Manual
                                </h3>
                                <p class="mb-6 text-base-content/60">Buat paket soal baru dari awal dengan editor visual. Total bobot harus 100.</p>
                                <x-banksoal.formdata :data="$data" />
                            </div>
                        </div>

                    </div>
                @endif

            </div>
        </div>

    </x-sidebar>
</x-layout>