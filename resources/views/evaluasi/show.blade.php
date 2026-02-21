@props(['terima_title', 'evaluation'])

<x-layout title="{{ $terima_title }}">
    <x-sidebar title="{{ $terima_title }}">
        <div class="space-y-8">
            {{-- Header & Metrics --}}
            <div class="flex flex-col lg:flex-row gap-6">
                <div class="flex-1">
                    <div class="flex items-center gap-2 text-sm text-base-content/60 mb-1">
                        <a href="{{ route('evaluasi.index') }}" class="hover:underline">Evaluasi</a>
                        <span>/</span>
                        <span>{{ $evaluation->name }}</span>
                    </div>
                    <h1 class="text-3xl font-bold">{{ $evaluation->name }}</h1>
                    <div class="mt-2 text-sm font-mono opacity-70">
                        Comparing: <span class="font-bold text-primary">{{ $evaluation->ai_answer_file }}</span> vs <span class="font-bold text-secondary">{{ $evaluation->human_reference_file }}</span>
                    </div>
                </div>

                {{-- Metric Cards --}}
                <div class="flex gap-4">
                    <div class="stats shadow border border-base-200 bg-base-100">
                        <div class="stat place-items-center">
                            <div class="stat-title text-xs font-bold uppercase">RMSE</div>
                            <div class="stat-value text-rose-500 font-mono text-3xl">{{ $evaluation->rmse }}</div>
                            <div class="stat-desc text-xs">Root Mean Square Error</div>
                        </div>
                    </div>
                    <div class="stats shadow border border-base-200 bg-base-100">
                         <div class="stat place-items-center">
                            <div class="stat-title text-xs font-bold uppercase">MAE</div>
                            <div class="stat-value text-orange-500 font-mono text-3xl">{{ $evaluation->mae }}</div>
                            <div class="stat-desc text-xs">Mean Absolute Error</div>
                        </div>
                    </div>
                    <div class="stats shadow border border-base-200 bg-base-100 hidden sm:flex">
                        <div class="stat place-items-center">
                            <div class="stat-title text-xs font-bold uppercase">Total Soal</div>
                            <div class="stat-value font-mono text-3xl">{{ $evaluation->total_questions }}</div>
                        </div>
                   </div>
                </div>
            </div>

            {{-- Detailed Table --}}
            <div class="bg-base-100 border border-base-200 rounded-xl shadow-sm flex flex-col overflow-hidden">
                <div class="p-4 border-b border-base-200 flex justify-between items-center bg-base-50/50">
                    <h3 class="font-bold text-lg">Detail Per Soal</h3>
                    <div class="text-xs text-base-content/50">
                        *Error = |AI - Human|
                    </div>
                </div>
                <div class="overflow-x-auto">
                    <table class="table w-full">
                        <thead class="bg-base-200/50">
                            <tr>
                                <th class="w-16">No</th>
                                <th>Soal</th>
                                <th class="w-32 text-center text-primary">Nilai AI</th>
                                <th class="w-32 text-center text-secondary">Nilai Manusia</th>
                                <th class="w-32 text-center">Selisih (Error)</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($evaluation->details as $detail)
                                @php
                                    $error = $detail['error'];
                                    $bgClass = $error == 0 ? 'bg-success/10' : ($error > 5 ? 'bg-error/10' : ($error > 2 ? 'bg-warning/10' : ''));
                                @endphp
                                <tr class="hover:bg-base-50 {{ $bgClass }}">
                                    <td class="font-bold text-center">{{ $detail['no'] }}</td>
                                    <td class="text-sm">
                                        <div class="line-clamp-2" title="{{ $detail['soal'] }}">
                                            {{ $detail['soal'] }}
                                        </div>
                                    </td>
                                    <td class="text-center font-mono font-bold text-primary">
                                        {{ $detail['ai_score'] }}
                                    </td>
                                    <td class="text-center font-mono font-bold text-secondary">
                                        {{ $detail['human_score'] }}
                                    </td>
                                    <td class="text-center font-mono font-bold {{ $error > 0 ? 'text-rose-500' : 'text-emerald-500' }}">
                                        {{ abs($detail['ai_score'] - $detail['human_score']) }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            
             <div class="flex justify-start">
                <form action="{{ route('evaluasi.destroy', $evaluation) }}" method="POST" onsubmit="return confirm('Hapus evaluasi ini permanen?')">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-outline btn-error btn-sm gap-2">
                         <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                        Hapus Evaluasi
                    </button>
                </form>
            </div>
        </div>
    </x-sidebar>
</x-layout>
