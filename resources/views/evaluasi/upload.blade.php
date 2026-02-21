@props(['terima_title'])

<x-layout title="{{ $terima_title }}">
    <x-sidebar title="{{ $terima_title }}">
        <div class="max-w-xl mx-auto space-y-8">
            {{-- Header --}}
            <div>
                <h1 class="text-2xl font-bold">Upload Referensi Manusia</h1>
                <p class="text-base-content/60">Upload file CSV yang berisi penilaian manual dari guru/manusia sebagai Ground Truth.</p>
            </div>

            {{-- Form --}}
            <div class="card bg-base-100 border border-base-200 shadow-sm">
                <form action="{{ route('evaluasi.upload.store') }}" method="POST" enctype="multipart/form-data" class="card-body gap-6">
                    @csrf
                    
                    {{-- Nama Referensi --}}
                    <div class="form-control">
                        <label class="label">
                            <span class="label-text font-bold">Nama Referensi</span>
                        </label>
                        <input type="text" name="name" placeholder="Contoh: Kunci Jawaban MTK X" class="input input-bordered w-full" required />
                    </div>

                    {{-- File Upload --}}
                    <div class="form-control">
                        <label class="label">
                            <span class="label-text font-bold">File CSV</span>
                            <span class="label-text-alt text-base-content/50">Format: No, Skor (Human)</span>
                        </label>
                        <input type="file" name="file" accept=".csv" class="file-input file-input-bordered w-full" required />
                        <label class="label">
                            <span class="label-text-alt text-xs text-base-content/40">Pastikan file memiliki header "No" dan "Skor".</span>
                        </label>
                    </div>

                    <div class="card-actions justify-end mt-4">
                        <a href="{{ route('evaluasi.create') }}" class="btn btn-ghost">Batal</a>
                        <button type="submit" class="btn btn-primary">Upload</button>
                    </div>
                </form>
            </div>
            
            {{-- Info Format --}}
            <div class="alert alert-info shadow-sm text-sm">
                <div>
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" class="stroke-current shrink-0 w-6 h-6"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    <span>
                        File CSV harus memiliki kolom <b>No</b> (untuk mencocokkan soal) dan <b>Skor</b> (nilai manual).
                    </span>
                </div>
            </div>
        </div>
    </x-sidebar>
</x-layout>
