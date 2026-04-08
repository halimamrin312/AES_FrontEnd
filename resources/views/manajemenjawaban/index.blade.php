@props([
    'terima_title',
    'files',
    'stats',
    'selectedFile',
    'detailData',
    'detailScore'
])

<x-layout title="{{ $terima_title }}">
    <x-sidebar title="{{ $terima_title }}">

        <div class="flex flex-col lg:flex-row h-[calc(100vh-9rem)] gap-6">

            {{-- SIDEBAR KIRI: LIST FILES --}}
            <div class="w-full lg:w-1/3 flex flex-col gap-4">
                
                 {{-- Stats Header --}}
                <div class="stats shadow-sm border border-base-200 bg-base-100 rounded-xl w-full">
                    <div class="stat px-4 py-3 place-items-center">
                        <div class="stat-title text-xs uppercase font-bold opacity-60">Total</div>
                        <div class="stat-value text-xl">{{ $stats['total'] }}</div>
                    </div>
                    <div class="stat px-4 py-3 place-items-center">
                        <div class="stat-title text-xs uppercase font-bold opacity-60">Dinilai</div>
                        <div class="stat-value text-xl text-success">{{ $stats['dinilai'] }}</div>
                    </div>
                    <div class="stat px-4 py-3 place-items-center">
                        <div class="stat-title text-xs uppercase font-bold opacity-60">Pending</div>
                        <div class="stat-value text-xl text-warning">{{ $stats['pending'] }}</div>
                    </div>
                </div>

                {{-- List Container --}}
                <div class="bg-base-100 rounded-xl border border-base-200 shadow-sm flex-1 overflow-hidden flex flex-col">
                    <div class="p-3 bg-base-100 border-b border-base-200">
                        <h3 class="font-bold text-sm">Daftar Jawaban Masuk</h3>
                    </div>
                    <div class="p-2 overflow-y-auto flex-1 space-y-1">
                        @forelse ($files as $file)
                            <a href="{{ route('manajemenjawaban.index', ['namaberkas' => $file['filename']]) }}" 
                               class="flex flex-col p-3 rounded-lg transition-all group border {{ $file['filename'] === $selectedFile ? 'bg-primary/5 border-primary/20 shadow-sm' : 'hover:bg-base-200 border-transparent' }}">
                                
                                <div class="flex justify-between items-start mb-1">
                                    <span class="font-bold text-sm text-base-content {{ $file['filename'] === $selectedFile ? 'text-primary' : '' }}">
                                        {{ $file['student_name'] }}
                                    </span>
                                    @if ($file['dinilai'])
                                        <span class="badge badge-xs badge-success gap-1 text-[10px] font-bold">
                                            {{ $file['skor_total'] }}
                                        </span>
                                    @else
                                        <div class="w-2 h-2 rounded-full bg-warning animate-pulse" title="Belum Dinilai"></div>
                                    @endif
                                </div>
                                
                                <div class="flex justify-between items-end">
                                    <span class="text-[10px] text-base-content/60 truncate max-w-[150px]">
                                        {{ $file['exam_name'] }}
                                    </span>
                                    <span class="text-[10px] text-base-content/40 font-mono">
                                        {{ date('d/m/y H:i', $file['timestamp']) }}
                                    </span>
                                </div>
                            </a>
                        @empty
                            <div class="p-8 text-center text-base-content/50">
                                <p class="text-sm">Belum ada jawaban masuk.</p>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>

            {{-- KONTEN KANAN: DETAIL --}}
            <div class="w-full lg:w-2/3 flex flex-col gap-4">
                
                @if($selectedFile && !empty($detailData))
                    {{-- Banner Header --}}
                    <div class="bg-white rounded-xl overflow-hidden border border-base-200 shadow-sm relative group">
                         <div class="absolute top-0 right-0 w-32 h-32 bg-gradient-to-br from-primary/10 to-secondary/10 rounded-bl-full -mr-8 -mt-8"></div>

                         <div class="p-6 flex flex-col md:flex-row justify-between items-start md:items-center gap-4 relative z-10">
                             <div>
                                 <h2 class="text-lg opacity-60 font-medium">Hasil Ujian Siswa</h2>
                                 <h1 class="text-3xl font-bold text-base-content mt-1">
                                     {{ ucwords(str_replace('_', ' ', explode('_publish_', $selectedFile)[0])) }}
                                 </h1>
                                 <div class="flex gap-2 mt-3">
                                     <span class="badge badge-outline text-xs">{{ explode('_publish_', $selectedFile)[1] ?? 'Unknown Exam' }}</span>
                                 </div>
                             </div>

                            <div class="text-right flex flex-col items-end">
                                <span class="text-xs uppercase font-bold opacity-50 mb-1">Nilai Akhir</span>
                                <div class="text-5xl font-black font-mono {{ isset($detailData[0]['Skor']) ? 'text-primary' : 'text-base-content/20' }}">
                                    {{ isset($detailData[0]['Skor']) ? $detailScore : '--' }}
                                </div>
                            </div>
                         </div>

                        {{-- Action Toolbar --}}
                        <div class="bg-base-50 p-3 border-t border-base-200 flex justify-end gap-2">
                             @if (!isset($detailData[0]['Skor']))
                                <form action="{{ route('manajemenjawaban.nilai', $selectedFile) }}" method="POST" onsubmit="return confirm('Minta AI untuk menilai jawaban ini sekarang?')">
                                    @csrf
                                    <button class="btn btn-sm btn-primary gap-2">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z" /></svg>
                                        Proses Penilaian AI
                                    </button>
                                </form>
                            @else
                                <form action="{{ route('manajemenjawaban.nilai', $selectedFile) }}" method="POST" onsubmit="return confirm('Nilai ulang jawaban ini?')">
                                    @csrf
                                    <button class="btn btn-sm btn-ghost text-primary hover:bg-primary/10">
                                        Nilai Ulang
                                    </button>
                                </form>
                            @endif

                             <form action="{{ route('manajemenjawaban.destroy', $selectedFile) }}" method="POST" onsubmit="return confirm('Hapus permanen?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-ghost text-error hover:bg-error/10">
                                    Hapus
                                </button>
                            </form>
                            
                            <a href="{{ route('manajemenjawaban.download', $selectedFile) }}" class="btn btn-sm btn-outline gap-2" target="_blank">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4-4m0 0l-4-4m4 4v12" /></svg>
                                CSV
                            </a>
                        </div>
                    </div>

                    {{-- Table --}}
                    <div class="bg-base-100 rounded-xl border border-base-200 shadow-sm flex-1 overflow-hidden flex flex-col">
                        <div class="overflow-y-auto flex-1">
                            <table class="table table-pin-rows w-full">
                                <thead class="bg-base-200/50">
                                    <tr>
                                        <th class="w-12 text-left">No</th>
                                        <th class="w-1/3 text-left">Soal</th>
                                        <th class="w-20 text-left">Bobot</th>
                                        <th class="w-1/3 text-left">Jawaban</th>
                                        <th class="w-24 text-left">Skor</th>
                                        <th class="w-24 text-left">Alasan</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($detailData as $row)
                                        <tr class="hover:bg-base-50 align-top">
                                            <td class="text-left align-top font-bold text-base-content/50 py-4">{{ $row['No'] ?? '-' }}</td>
                                            <td class="py-4 text-sm text-left align-top">{{ $row['Soal'] ?? '-' }}</td>
                                            <td class="py-4 text-sm text-left align-top">{{ $row['Bobot'] ?? '-' }}</td>
                                            <td class="py-4 text-left align-top">
                                                <div class="p-3 bg-base-200 rounded-lg text-sm italic border-l-4 border-primary/50">
                                                    "{{ $row['Jawaban'] ?? '-' }}"
                                                </div>
                                            </td>
                                            <td class="text-left py-4 align-top">
                                                @if(isset($row['Skor']))
                                                    <div class="radial-progress text-primary text-[10px] font-bold" style="--value:{{ $row['Skor'] }}; --size:2.5rem;">{{ $row['Skor'] }}</div>
                                                @else 
                                                    <span class="badge badge-ghost">-</span>
                                                @endif
                                            </td>
                                             <td class="py-4 text-sm text-left align-top">{{ $row['Alasan'] ?? '-' }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>

                @else
                    {{-- Empty State --}}
                    <div class="h-full flex flex-col items-center justify-center text-center opacity-40 bg-base-100 rounded-xl border border-base-200 border-dashed">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-24 w-24 mb-4 text-primary" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                        <h3 class="font-bold text-xl">Pilih Jawaban</h3>
                        <p>Pilih siswa dari daftar di kiri untuk melihat hasil penilaian.</p>
                    </div>
                @endif
                
            </div>
        </div>

    </x-sidebar>
</x-layout>
