<x-layout title="{{ $terima_title }}">
    <x-sidebar title="{{ $terima_title }}">
        
        <div class="">
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 items-start h-[calc(100vh-8rem)]">
                
                {{-- LEFT COLUMN: INFO & ILLUSTRATION --}}
                <div class="card bg-base-100 shadow-xl border border-base-200 overflow-hidden h-full rounded-xl">
                    <div class="bg-primary/5 p-8 flex justify-center items-center min-h-[200px]">
                        <div class="relative">
                            <div class="absolute inset-0 bg-primary/20 blur-2xl rounded-full"></div>
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-32 w-32 text-primary relative z-10" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                            </svg>
                        </div>
                    </div>
                    
                    <div class="card-body">
                        <h2 class="card-title text-2xl font-bold">Upload Referensi</h2>
                        <p class="text-base-content/70">
                            Unggah materi pembelajaran atau referensi tambahan untuk memperkaya bank soal Anda. 
                            Pastikan file sesuai dengan kriteria berikut:
                        </p>
                        
                        <div class="space-y-4 mt-4">
                            <div class="flex items-start gap-4 p-4 bg-base-200/50 rounded-lg">
                                <div class="bg-white p-2 rounded-md shadow-sm text-error">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z" /></svg>
                                </div>
                                <div>
                                    <h3 class="font-bold text-sm">Format PDF</h3>
                                    <p class="text-xs opacity-70">Hanya format dokumen portabel (PDF) yang didukung untuk saat ini.</p>
                                </div>
                            </div>

                            <div class="flex items-start gap-4 p-4 bg-base-200/50 rounded-lg">
                                <div class="bg-white p-2 rounded-md shadow-sm text-warning">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0-2.21 3.582-4 8-4s8 1.79 8 4m0 5c0 2.21-3.582 4-8 4s-8-1.79-8-4" /></svg>
                                </div>
                                <div>
                                    <h3 class="font-bold text-sm">Maksimal 10MB</h3>
                                    <p class="text-xs opacity-70">Ukuran file maksimal yang diizinkan agar performa server tetap optimal.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- RIGHT COLUMN: FORM --}}
                <div class="card bg-base-100 shadow-xl border border-base-200 h-full rounded-xl">
                    <div class="card-body">
                        <div class="flex items-center gap-3 mb-6">
                            <span class="bg-primary text-white w-8 h-8 rounded-full flex items-center justify-center font-bold">1</span>
                            <h3 class="font-bold text-lg">Pilih Kategori Refrensi</h3>
                        </div>

                        <form action="{{ route('refrensi.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                            @csrf

                            <div class="form-control w-full">
                                <label class="label">
                                    <span class="label-text font-medium">Kategori Referensi</span>
                                </label>
                                <select name="jenisrefrensi" class="select select-bordered w-full" required>
                                    <option disabled {{ old('jenisrefrensi') ? '' : 'selected' }}>-- Pilih Mata Pelajaran / Topik --</option>
                                    @foreach ($data as $item)
                                        <option value="{{ $item['name'] }}" {{ old('jenisrefrensi')==$item['name'] ? 'selected' : '' }}>
                                            {{ $item['name'] }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="divider"></div>

                            <div class="flex items-center gap-3 mb-2">
                                <span class="bg-primary text-white w-8 h-8 rounded-full flex items-center justify-center font-bold">2</span>
                                <h3 class="font-bold text-lg">Pilih File</h3>
                            </div>

                            <div class="form-control w-full">
                                <div class="border-2 border-dashed border-base-300 rounded-xl p-8 text-center hover:bg-base-200/50 transition-colors cursor-pointer relative group">
                                    <input type="file" name="file" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10" required accept=".pdf" />
                                    
                                    <div class="flex flex-col items-center gap-4 group-hover:scale-105 transition-transform">
                                        <div class="p-4 bg-primary/10 rounded-full text-primary">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12" /></svg>
                                        </div>
                                        <div>
                                            <p class="font-bold text-lg">Klik untuk memilih file</p>
                                            <p class="text-sm opacity-60">atau seret file PDF Anda ke sini</p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <button type="submit" class="btn btn-primary w-full btn-lg mt-4 shadow-lg shadow-primary/20">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12" /></svg>
                                Mulai Upload
                            </button>
                        </form>
                    </div>
                </div>

            </div>
        </div>

    </x-sidebar>
</x-layout>