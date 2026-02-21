<x-layout title="{{ $terima_title }}">
    <x-sidebar title="{{ $terima_title }}">

        <div class="flex flex-col lg:flex-row h-[calc(100vh-8rem)] gap-6">

            {{-- SIDEBAR KIRI: LIST FILES --}}
            <div class="w-full lg:w-1/4 flex flex-col gap-4">
                
                 {{-- Header Sidebar --}}
                <div class="bg-base-100 p-4 rounded-xl border border-base-200 shadow-sm">
                    <h2 class="font-bold text-lg mb-1">Paket Soal Aktif</h2>
                    <p class="text-xs text-base-content/60">Pilih paket untuk melihat token & detail</p>
                </div>

                {{-- List Container --}}
                <div class="bg-base-100 rounded-xl border border-base-200 shadow-sm flex-1 overflow-hidden flex flex-col">
                    <div class="p-2 overflow-y-auto flex-1 space-y-1">
                        @forelse ($files as $file)
                            <a href="{{ route('publishsoal.index', ['namaberkas' => $file]) }}" 
                               class="flex items-center justify-between p-3 rounded-lg transition-colors group {{ $file === $file_terpilih ? 'bg-secondary/10 text-secondary border border-secondary/20' : 'hover:bg-base-200 border border-transparent' }}">
                                <div class="flex items-center gap-3">
                                    <div class="p-2 rounded bg-base-200 {{ $file === $file_terpilih ? 'bg-secondary text-white' : 'text-base-content/50' }}">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
                                        </svg>
                                    </div>
                                    <div class="flex flex-col">
                                        <span class="font-medium text-sm truncate max-w-[140px]" title="{{ $file }}">
                                            {{ $file }}
                                        </span>
                                        <span class="text-[10px] opacity-60">Published</span>
                                    </div>
                                </div>
                                @if($file === $file_terpilih)
                                    <div class="w-2 h-2 rounded-full bg-secondary"></div>
                                @endif
                            </a>
                        @empty
                            <div class="p-8 text-center text-base-content/50">
                                <p class="text-sm">Belum ada soal yang dipublish.</p>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>

            {{-- KONTEN KANAN: DETAIL --}}
            <div class="w-full lg:w-3/4 flex flex-col gap-4">
                
                @if($file_terpilih)
                    {{-- Banner Header --}}
                    <div class="bg-gradient-to-r from-secondary to-accent rounded-xl p-6 text-white shadow-lg flex justify-between items-center relative overflow-hidden">
                        <div class="absolute top-0 right-0 -mt-10 -mr-10 w-40 h-40 bg-white/10 rounded-full blur-2xl"></div>
                        
                        <div class="relative z-10">
                            <h1 class="text-2xl font-bold tracking-tight">{{ $file_terpilih }}</h1>
                             <div class="flex gap-4 mt-2 text-sm opacity-90">
                                <span class="flex items-center gap-1">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" /></svg>
                                    {{ count($tokens) }} Token
                                </span>
                                <span class="flex items-center gap-1">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>
                                    {{ count($soal_aktif) }} Soal
                                </span>
                            </div>
                        </div>

                        <div class="relative z-10 flex gap-2">
                            <form action="{{ route('publishsoal.destroy', $file_terpilih) }}" method="POST"
                                onsubmit="return confirm('Yakin hapus soal ini? Semua token & jawaban akan hilang!')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-error btn-outline text-white hover:bg-white/20 border-white/40 hover:border-white">
                                    Hapus Paket
                                </button>
                            </form>
                        </div>
                    </div>


                    {{-- Main Content Tabs --}}
                    <div class="bg-base-100 rounded-xl border border-base-200 shadow-sm flex-1 overflow-hidden flex flex-col">
                        <div role="tablist" class="tabs tabs-bordered tabs-lg h-full grid grid-rows-[auto_1fr]">
                            {{-- Tab 1: Token --}}
                            <input type="radio" name="detail_tabs" role="tab" class="tab" aria-label="Daftar Token" checked />
                            <div role="tabpanel" class="tab-content p-6 h-full overflow-y-auto">
                                
                                <div class="flex justify-between items-center mb-4">
                                    <h3 class="font-bold text-lg">Token Ujian</h3>
                                    <div class="badge badge-outline">Link Ujian: /uji</div>
                                </div>

                                <div class="overflow-x-auto">
                                    <table class="table table-pin-rows w-full">
                                        <thead class="bg-base-200">
                                            <tr>
                                                <th>No</th>
                                                <th>Kode Token</th>
                                                <th>Status</th>
                                                <th>Dibuat Tanggal</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse ($tokens as $i => $token)
                                            <tr class="hover:bg-base-200/50">
                                                <td>{{ $i + 1 }}</td>
                                                <td>
                                                    <span class="font-mono text-xl font-bold tracking-widest select-all cursor-pointer bg-base-200 px-2 py-1 rounded">
                                                        {{ $token->token }}
                                                    </span>
                                                </td>
                                                <td>
                                                    @if ($token->is_used)
                                                        <span class="badge badge-error gap-1">
                                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" /></svg>
                                                            Terpakai
                                                        </span>
                                                    @else
                                                        <span class="badge badge-success gap-1">
                                                             <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" /></svg>
                                                            Aktif
                                                        </span>
                                                    @endif
                                                </td>
                                                <td class="text-sm opacity-70">{{ $token->created_at->format('d M Y, H:i') }}</td>
                                            </tr>
                                            @empty
                                            <tr>
                                                <td colspan="4" class="text-center py-8 opacity-50">Tidak ada token.</td>
                                            </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                            {{-- Tab 2: Isi Soal --}}
                            <input type="radio" name="detail_tabs" role="tab" class="tab" aria-label="Isi Soal" />
                            <div role="tabpanel" class="tab-content p-6 h-full overflow-y-auto">
                                
                                <h3 class="font-bold text-lg mb-4">Preview Isi Paket Soal</h3>

                                <div class="overflow-x-auto border border-base-content/10 rounded-lg">
                                    <table class="table table-pin-rows w-full">
                                        <thead class="bg-base-200">
                                            <tr>
                                                @if(count($soal_aktif) > 0)
                                                    @foreach (array_keys($soal_aktif[0]) as $header)
                                                        <th class="uppercase text-xs font-bold opacity-70">{{ $header }}</th>
                                                    @endforeach
                                                @else 
                                                    <th>Konten</th>
                                                @endif
                                            </tr>
                                        </thead>
                                        <tbody>
                                             @forelse ($soal_aktif as $baris)
                                                <tr class="hover:bg-base-200/50">
                                                    @foreach ($baris as $key => $cell)
                                                        <td class="text-left align-top {{ $key == 'Soal' ? 'min-w-[300px] whitespace-normal' : '' }}">
                                                            {{ $cell }}
                                                        </td>
                                                    @endforeach
                                                </tr>
                                            @empty
                                                <tr><td colspan="5" class="text-center py-8">Gagal membaca file atau file kosong.</td></tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>

                @else
                    {{-- Empty State --}}
                    <div class="h-full flex flex-col items-center justify-center text-center opacity-40 bg-base-100 rounded-xl border border-base-200 border-dashed">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-24 w-24 mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                        </svg>
                        <h3 class="font-bold text-xl">Monitor Publisher</h3>
                        <p>Pilih paket soal di sidebar kiri untuk melihat detail.</p>
                    </div>
                @endif
                
            </div>
        </div>

    </x-sidebar>
</x-layout>