@props(['terima_title', 'aiFiles', 'humanFiles'])

<x-layout title="{{ $terima_title }}">
    <x-sidebar title="{{ $terima_title }}">
        <div class="max-w-3xl mx-auto space-y-8">
            {{-- Header --}}
            <div>
                <h1 class="text-2xl font-bold">Buat Evaluasi Baru</h1>
                <p class="text-base-content/60">Pilih file jawaban yang dinilai AI dan file referensi penilaian manusia.</p>
            </div>

            {{-- Form --}}
            <div class="card bg-base-100 border border-base-200 shadow-sm">
                <form action="{{ route('evaluasi.store') }}" method="POST" class="card-body gap-6">
                    @csrf
                    
                    {{-- Nama Evaluasi --}}
                    <div class="form-control">
                        <label class="label">
                            <span class="label-text font-bold">Nama Evaluasi</span>
                        </label>
                        <input type="text" name="name" placeholder="Contoh: Evaluasi Ujian Matematika Kelas 10" class="input input-bordered w-full" required />
                    </div>

                    {{-- AI File Selection --}}
                    <div class="form-control">
                        <label class="label">
                            <span class="label-text font-bold">File Jawaban (AI Scored)</span>
                            <span class="label-text-alt text-base-content/50">Hanya file yang sudah dinilai</span>
                        </label>
                        <select name="ai_file" class="select select-bordered w-full font-mono" required>
                            <option value="" disabled selected>Pilih file jawaban...</option>
                            @foreach($aiFiles as $file)
                                <option value="{{ $file['filename'] }}">
                                    {{ $file['filename'] }} ({{ $file['count'] }} baris)
                                </option>
                            @endforeach
                        </select>
                        @if($aiFiles->isEmpty())
                            <div class="alert alert-warning text-xs mt-2 shadow-sm">
                                <svg xmlns="http://www.w3.org/2000/svg" class="stroke-current shrink-0 h-4 w-4" fill="none" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" /></svg>
                                <span>Tidak ada file jawaban yang sudah dinilai. Silakan nilai jawaban di menu "Manajemen Jawaban" terlebih dahulu.</span>
                            </div>
                        @endif
                    </div>

                    {{-- Human File Selection --}}
                    <div class="form-control">
                        <label class="label">
                            <span class="label-text font-bold">File Referensi (Human Scored)</span>
                            <a href="{{ route('evaluasi.upload') }}" class="label-text-alt text-primary hover:underline font-bold">+ Upload Baru</a>
                        </label>
                        <select name="human_file" class="select select-bordered w-full font-mono" required>
                            <option value="" disabled selected>Pilih file referensi...</option>
                            @foreach($humanFiles as $file)
                                <option value="{{ $file['filename'] }}">
                                    {{ $file['filename'] }} ({{ $file['count'] }} baris)
                                </option>
                            @endforeach
                        </select>
                        @if($humanFiles->isEmpty())
                            <div class="alert alert-info text-xs mt-2 shadow-sm">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" class="stroke-current shrink-0 w-4 h-4"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                <span>Belum ada file referensi. Silakan upload file CSV yang berisi penilaian manual manusia.</span>
                            </div>
                        @endif
                    </div>

                    <div class="card-actions justify-end mt-4">
                        <a href="{{ route('evaluasi.index') }}" class="btn btn-ghost">Batal</a>
                        <button type="submit" class="btn btn-primary">Mulai Evaluasi</button>
                    </div>
                </form>
            </div>
        </div>
    </x-sidebar>
</x-layout>
