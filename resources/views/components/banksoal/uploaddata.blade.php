<form action="{{ route('banksoal.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
    @csrf

    {{-- Info Upload --}}
    <div class="form-control w-full">
        <label class="label">
            <span class="label-text font-medium">
                Upload File Soal
            </span>
        </label>
        
        <p class="text-sm opacity-70">
            Max size 2MB • Format CSV •
            <a href="{{ asset('storage/template/templatesoal.csv') }}"
               class="link link-primary font-semibold"
               download>
                Download Template Soal
            </a>
        </p>
    </div>

    <div class="divider"></div>

    {{-- File Upload --}}
    <div class="form-control w-full">
        <div
            class="border-2 border-dashed border-base-300 rounded-xl p-8 text-center hover:bg-base-200/50 transition-colors cursor-pointer relative group">
            
            <input type="file"
                   name="file"
                   class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10"
                   required
                   accept=".csv" />

            <div class="flex flex-col items-center gap-4 group-hover:scale-105 transition-transform">
                <div class="p-4 bg-primary/10 rounded-full text-primary">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none"
                        viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12" />
                    </svg>
                </div>
                <div>
                    <p class="font-bold text-lg">Klik untuk memilih file</p>
                    <p class="text-sm opacity-60">
                        atau seret file CSV ke sini
                    </p>
                </div>
            </div>
        </div>
    </div>

    {{-- Submit --}}
    <button type="submit"
        class="btn btn-primary w-full btn-lg mt-4 shadow-lg shadow-primary/20">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none"
            viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12" />
        </svg>
        Upload Soal
    </button>
</form>
