
<x-layout title="{{ $terima_title }}">
    <x-sidebar title="{{ $terima_title }}">
        <div class="max-w-4xl mx-auto space-y-8" x-data="evalForm()">

            {{-- ── HEADER ── --}}
            <div class="flex items-center gap-4">
                <a href="{{ route('evaluasi.index') }}" class="btn btn-circle btn-ghost btn-sm">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                </a>
                <div>
                    <h1 class="text-2xl font-bold">Buat Evaluasi Baru</h1>
                    <p class="text-base-content/60 text-sm">Bandingkan 1–5 pasangan file nilai AI vs nilai manusia</p>
                </div>
            </div>

            <form action="{{ route('evaluasi.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                @csrf

                {{-- ── NAMA EVALUASI ── --}}
                <div class="card bg-base-100 border border-base-200 shadow-sm">
                    <div class="card-body">
                        <div class="form-control">
                            <label class="label"><span class="label-text font-bold text-base">Nama Sesi Evaluasi</span></label>
                            <input type="text" name="name" placeholder="Contoh: Evaluasi Prompt 1 vs Kunci Guru" class="input input-bordered w-full" required value="{{ old('name') }}" />
                        </div>
                    </div>
                </div>

                {{-- ── PILIH JUMLAH FILE ── --}}
                <div class="card bg-gradient-to-br from-primary/5 to-secondary/5 border border-primary/20 shadow-sm">
                    <div class="card-body">
                        <h2 class="font-bold text-base mb-3 flex items-center gap-2">
                            <span class="badge badge-primary">1</span>
                            Berapa pasangan file yang ingin dibandingkan?
                        </h2>
                        <div class="flex flex-wrap gap-3">
                            <template x-for="n in [1,2,3,4,5]" :key="n">
                                <button type="button"
                                    class="btn btn-lg font-mono"
                                    :class="fileCount === n ? 'btn-primary shadow-md scale-110' : 'btn-ghost border border-base-300'"
                                    @click="setCount(n)"
                                    x-text="n">
                                </button>
                            </template>
                        </div>
                        <input type="hidden" name="file_count" :value="fileCount">
                        <p class="text-xs text-base-content/50 mt-2">Klik angka untuk memilih jumlah pasangan file yang akan dievaluasi.</p>
                    </div>
                </div>

                {{-- ── PAIR FORMS ── --}}
                <template x-for="(pair, idx) in pairs" :key="idx">
                    <div class="card bg-base-100 border border-base-200 shadow-sm overflow-hidden"
                         x-transition:enter="transition ease-out duration-300"
                         x-transition:enter-start="opacity-0 -translate-y-2"
                         x-transition:enter-end="opacity-100 translate-y-0">

                        {{-- Pair Header --}}
                        <div class="px-6 py-4 bg-base-200/60 border-b border-base-200 flex items-center gap-3">
                            <div class="w-8 h-8 rounded-full bg-primary text-white text-sm font-bold flex items-center justify-center" x-text="idx + 1"></div>
                            <h3 class="font-bold" x-text="`Pasangan File #${idx + 1}`"></h3>
                        </div>

                        <div class="card-body grid md:grid-cols-2 gap-6">

                            {{-- AI FILE --}}
                            <div class="space-y-2">
                                <div class="flex items-center gap-2 mb-1">
                                    <span class="badge badge-primary badge-sm">AI</span>
                                    <span class="font-semibold text-sm">File Jawaban AI (Sudah Dinilai)</span>
                                </div>
                                <select :name="`ai_file[${idx}]`" class="select select-bordered select-sm w-full font-mono" required>
                                    <option value="" disabled selected>-- Pilih file AI --</option>
                                    @foreach($aiFiles as $file)
                                        <option value="{{ $file['rel_path'] }}">{{ $file['filename'] }} ({{ $file['count'] }} soal)</option>
                                    @endforeach
                                </select>
                                @if($aiFiles->isEmpty())
                                    <p class="text-xs text-warning">⚠ Tidak ada file AI yang sudah dinilai.</p>
                                @endif
                            </div>

                            {{-- HUMAN FILE --}}
                            <div class="space-y-2" x-data="{ uploadMode: false }">
                                <div class="flex items-center justify-between mb-1">
                                    <div class="flex items-center gap-2">
                                        <span class="badge badge-secondary badge-sm">Manusia</span>
                                        <span class="font-semibold text-sm">File Referensi Manusia</span>
                                    </div>
                                    <button type="button" class="text-xs text-primary hover:underline" @click="uploadMode = !uploadMode">
                                        <span x-text="uploadMode ? '← Pilih yang ada' : '+ Upload baru'"></span>
                                    </button>
                                </div>

                                {{-- MODE PILIH --}}
                                <div x-show="!uploadMode">
                                    <select :name="`human_file[${idx}]`" class="select select-bordered select-sm w-full font-mono">
                                        <option value="" disabled selected>-- Pilih referensi --</option>
                                        @foreach($humanFiles as $hfile)
                                            <option value="{{ $hfile['filename'] }}">{{ $hfile['filename'] }} ({{ $hfile['count'] }} soal)</option>
                                        @endforeach
                                    </select>
                                    @if($humanFiles->isEmpty())
                                        <p class="text-xs text-info mt-1">ℹ Belum ada file referensi. Klik "+ Upload baru".</p>
                                    @endif
                                </div>

                                {{-- MODE UPLOAD --}}
                                <div x-show="uploadMode" class="space-y-2">
                                    <input :name="`human_upload[${idx}]`" type="file" accept=".csv" class="file-input file-input-bordered file-input-sm w-full" />
                                    <p class="text-xs text-base-content/40">Format CSV: kolom No dan kolom skor_akhir</p>
                                </div>
                            </div>

                        </div>
                    </div>
                </template>

                {{-- ── SUBMIT ── --}}
                <div class="flex justify-end gap-3 pt-2">
                    <a href="{{ route('evaluasi.index') }}" class="btn btn-ghost">Batal</a>
                    <button type="submit" class="btn btn-primary gap-2 min-w-36">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                        Hitung RMSE & MAE
                    </button>
                </div>

            </form>
        </div>
    </x-sidebar>
</x-layout>

<script>
function evalForm() {
    return {
        fileCount: 1,
        pairs: [{}],

        setCount(n) {
            this.fileCount = n;
            // adjust pairs array length
            while (this.pairs.length < n) this.pairs.push({});
            while (this.pairs.length > n) this.pairs.pop();
        }
    }
}
</script>
