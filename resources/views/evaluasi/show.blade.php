
<x-layout title="{{ $terima_title }}">
    <x-sidebar title="{{ $terima_title }}">
        @php
            $evalId       = $evaluation->id;
            $evalName     = $evaluation->name;
            $evalCount    = $evaluation->file_count;
            $evalCreated  = $evaluation->created_at;
            $evalRmseAvg  = $evaluation->rmse_avg;
            $evalMaeAvg   = $evaluation->mae_avg;
            $pairs        = is_array($evaluation->pairs)
                                ? $evaluation->pairs
                                : (json_decode($evaluation->getRawOriginal('pairs'), true) ?? []);
        @endphp
        <div class="space-y-8">

            {{-- ── TOP HEADER ── --}}
            <div class="flex flex-col lg:flex-row gap-6 items-start lg:items-center justify-between">
                <div>
                    <div class="flex items-center gap-2 text-sm text-base-content/50 mb-1">
                        <a href="{{ route('evaluasi.index') }}" class="hover:underline hover:text-primary transition-colors">Evaluasi</a>
                        <span>/</span>
                        <span class="text-base-content/80">{{ $evalName }}</span>
                    </div>
                    <h1 class="text-3xl font-bold">{{ $evalName }}</h1>
                    <p class="text-base-content/60 text-sm mt-1">
                        {{ $evalCount }} pasangan file · {{ optional($evalCreated)->format('d M Y, H:i') ?? '-' }}
                    </p>
                </div>

                {{-- METRIC SUMMARY --}}
                <div class="flex gap-4 shrink-0">
                    <div class="stats shadow border border-base-200 bg-base-100">
                        <div class="stat place-items-center px-6 py-4">
                            <div class="stat-title text-xs uppercase font-bold tracking-wider text-rose-400">RMSE Rata-rata</div>
                            <div class="stat-value text-rose-500 font-mono text-4xl">{{ $evalRmseAvg }}</div>
                            <div class="stat-desc text-xs">Root Mean Square Error</div>
                        </div>
                    </div>
                    <div class="stats shadow border border-base-200 bg-base-100">
                        <div class="stat place-items-center px-6 py-4">
                            <div class="stat-title text-xs uppercase font-bold tracking-wider text-orange-400">MAE Rata-rata</div>
                            <div class="stat-value text-orange-500 font-mono text-4xl">{{ $evalMaeAvg }}</div>
                            <div class="stat-desc text-xs">Mean Absolute Error</div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- ── PER-FILE SUMMARY TABLE ── --}}
            <div class="bg-base-100 border border-base-200 rounded-xl shadow-sm overflow-hidden">
                <div class="px-6 py-4 border-b border-base-200 bg-base-50/50 flex items-center gap-3">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-primary" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    <h3 class="font-bold text-lg">Ringkasan Per Pasangan File</h3>
                </div>
                <div class="overflow-x-auto">
                    <table class="table w-full">
                        <thead class="bg-base-200/50">
                            <tr>
                                <th class="w-8 text-center">No</th>
                                <th>File AI</th>
                                <th>File Manusia</th>
                                <th class="text-center text-secondary">NA Manusia (Y)</th>
                                <th class="text-center text-primary">NA AI (Ŷ)</th>
                                <th class="text-center text-orange-500">|Error|</th>
                                <th class="text-center text-rose-500">Error²</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($pairs as $pair)
                                <tr class="hover:bg-base-50">
                                    <td class="text-center font-bold text-base-content/40">{{ $pair['index'] }}</td>
                                    <td class="font-mono text-xs max-w-xs truncate" title="{{ $pair['ai_file'] }}">{{ $pair['ai_file'] }}</td>
                                    <td class="font-mono text-xs">{{ $pair['human_file'] }}</td>
                                    <td class="text-center font-bold font-mono text-secondary">{{ $pair['total_human'] ?? '-' }}</td>
                                    <td class="text-center font-bold font-mono text-primary">{{ $pair['total_ai'] ?? '-' }}</td>
                                    <td class="text-center font-bold font-mono text-orange-500">{{ round($pair['abs_error'] ?? 0, 4) }}</td>
                                    <td class="text-center font-bold font-mono text-rose-500">{{ round($pair['sq_error'] ?? 0, 4) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot class="border-t-2 border-base-200">
                            @php
                                $sumAbs = collect($pairs)->sum('abs_error');
                                $sumSq  = collect($pairs)->sum('sq_error');
                                $n      = count($pairs);
                            @endphp
                            {{-- Jumlah --}}
                            <tr class="text-xs text-base-content/50 font-semibold bg-base-200/30">
                                <td colspan="5" class="text-right pr-3">Jumlah (Σ)</td>
                                <td class="text-center font-mono text-orange-600 font-bold">{{ round($sumAbs, 4) }}</td>
                                <td class="text-center font-mono text-rose-600 font-bold">{{ round($sumSq, 4) }}</td>
                            </tr>
                            {{-- MAE --}}
                            <tr class="bg-orange-50/60 font-bold text-sm">
                                <td colspan="5" class="text-right text-xs text-base-content/60 pr-3">
                                    MAE = Σ|Error| / n &nbsp;=&nbsp; {{ round($sumAbs, 4) }} / {{ $n }}
                                </td>
                                <td class="text-center text-orange-600 font-mono text-lg">{{ $evalMaeAvg }}</td>
                                <td></td>
                            </tr>
                            {{-- RMSE --}}
                            <tr class="bg-rose-50/60 font-bold text-sm">
                                <td colspan="5" class="text-right text-xs text-base-content/60 pr-3">
                                    RMSE = √(Σerror² / n) &nbsp;=&nbsp; √({{ round($sumSq, 4) }} / {{ $n }})
                                </td>
                                <td></td>
                                <td class="text-center text-rose-600 font-mono text-lg">{{ $evalRmseAvg }}</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>

            {{-- ── DETAIL PER PASANGAN ── --}}
            @foreach($pairs as $pair)
                <div class="bg-base-100 border border-base-200 rounded-xl shadow-sm overflow-hidden" x-data="{ open: {{ $loop->first ? 'true' : 'false' }} }">

                    {{-- Pair header (collapsible) --}}
                    <button type="button"
                        class="w-full px-6 py-4 flex items-center justify-between border-b border-base-200 bg-base-50/60 hover:bg-base-100 transition-colors"
                        @click="open = !open">
                        <div class="flex items-center gap-3">
                            <div class="w-7 h-7 rounded-full bg-primary text-white text-xs font-bold flex items-center justify-center">{{ $pair['index'] }}</div>
                            <div class="text-left">
                                <p class="font-bold text-sm">Pasangan #{{ $pair['index'] }}</p>
                                <p class="text-xs text-base-content/50 font-mono">{{ basename($pair['ai_file']) }} ↔ {{ $pair['human_file'] }}</p>
                            </div>
                        </div>
                        <div class="flex items-center gap-4">
                            <div class="text-right hidden sm:block">
                                <span class="text-xs text-rose-400 font-bold">RMSE: {{ $pair['rmse'] }}</span>
                                <span class="mx-2 text-base-content/30">|</span>
                                <span class="text-xs text-orange-400 font-bold">MAE: {{ $pair['mae'] }}</span>
                            </div>
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 transition-transform" :class="open ? 'rotate-180' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                        </div>
                    </button>

                    {{-- Detail content --}}
                    <div x-show="open" x-collapse>

                        {{-- Nilai Akhir columns side by side --}}
                        <div class="grid md:grid-cols-2 gap-0 divide-y md:divide-y-0 md:divide-x divide-base-200 border-b border-base-200">

                            {{-- AI Scores --}}
                            <div class="p-4">
                                <h4 class="font-bold text-sm mb-3 flex items-center gap-2">
                                    <span class="badge badge-primary badge-sm">AI</span> Nilai Akhir per Soal
                                </h4>
                                <table class="table table-xs w-full">
                                    <thead><tr><th>No Soal</th><th class="text-right text-primary">Nilai Akhir (AI)</th></tr></thead>
                                    <tbody>
                                        @foreach($pair['ai_scores'] as $s)
                                            <tr><td class="font-mono">{{ $s['no'] }}</td><td class="text-right font-bold font-mono text-primary">{{ $s['nilai_akhir'] }}</td></tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>

                            {{-- Human Scores --}}
                            <div class="p-4">
                                <h4 class="font-bold text-sm mb-3 flex items-center gap-2">
                                    <span class="badge badge-secondary badge-sm">Manusia</span> Nilai Akhir per Soal
                                </h4>
                                <table class="table table-xs w-full">
                                    <thead><tr><th>No Soal</th><th class="text-right text-secondary">Nilai Akhir (Manusia)</th></tr></thead>
                                    <tbody>
                                        @foreach($pair['human_scores'] as $s)
                                            <tr><td class="font-mono">{{ $s['no'] }}</td><td class="text-right font-bold font-mono text-secondary">{{ $s['nilai_akhir'] }}</td></tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        {{-- Per-soal error detail --}}
                        <div class="p-4">
                            <h4 class="font-bold text-sm mb-3">Detail Error per Soal</h4>
                            <div class="overflow-x-auto">
                                <table class="table table-sm w-full">
                                    <thead class="bg-base-200/40">
                                        <tr>
                                            <th class="w-12">No</th>
                                            <th>Soal</th>
                                            <th class="text-center w-20">Bobot</th>
                                            <th class="text-center w-28 text-primary">Nilai AI</th>
                                            <th class="text-center w-28 text-secondary">Nilai Manusia</th>
                                            <th class="text-center w-24">Selisih</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($pair['details'] as $d)
                                            @php
                                                $err = $d['error'];
                                                $rowClass = $err == 0 ? 'bg-success/5' : ($err > 5 ? 'bg-error/5' : ($err > 2 ? 'bg-warning/5' : ''));
                                            @endphp
                                            <tr class="hover:bg-base-50 {{ $rowClass }}">
                                                <td class="font-mono font-bold text-center">{{ $d['no'] }}</td>
                                                <td class="text-xs max-w-xs">
                                                    <div class="line-clamp-2">{{ $d['soal'] }}</div>
                                                </td>
                                                <td class="text-center text-xs font-mono">{{ $d['bobot'] }}</td>
                                                <td class="text-center font-bold font-mono text-primary">{{ $d['ai_score'] }}</td>
                                                <td class="text-center font-bold font-mono text-secondary">{{ $d['human_score'] }}</td>
                                                <td class="text-center">
                                                    <span class="font-mono font-bold {{ $err > 0 ? 'text-rose-500' : 'text-emerald-500' }}">
                                                        {{ $err > 0 ? '+' : '' }}{{ $d['error'] }}
                                                    </span>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                    <tfoot class="border-t border-base-200">
                                        <tr class="bg-base-100">
                                            <td colspan="3" class="text-right text-xs font-bold uppercase text-base-content/40 pr-4">Total Nilai</td>
                                            <td class="text-center font-bold text-primary text-base">{{ $pair['total_ai'] }}</td>
                                            <td class="text-center font-bold text-secondary text-base">{{ $pair['total_human'] }}</td>
                                            <td class="text-center text-xs">
                                                RMSE/MAE: <span class="font-bold text-rose-500">{{ $pair['rmse'] }}</span>
                                            </td>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach

            {{-- ── DELETE ── --}}
            <div class="flex justify-start pt-2">
                <form action="{{ route('evaluasi.destroy', $evalId) }}" method="POST" onsubmit="return confirm('Hapus evaluasi ini secara permanen?')">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn btn-outline btn-error btn-sm gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                        Hapus Evaluasi
                    </button>
                </form>
            </div>

        </div>
    </x-sidebar>
</x-layout>
