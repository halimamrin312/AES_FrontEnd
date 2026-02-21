@props([
'terima_title',
'list_files',
'soal_aktif',
'file_terpilih',
'data'
])


@if (!empty($soal_aktif) && count($soal_aktif) > 0)

@php
$headers = array_keys($soal_aktif[0]);
$adaRefrensi = collect($headers)->contains(fn ($h) => strtolower($h) === 'refrensi');
@endphp

<div class="mb-4 flex flex-wrap justify-between items-center border-b pb-2">
    <div>
        <h2 class="font-semibold text-lg">
            {{ $file_terpilih }}
        </h2>
        <p class="text-sm text-base-content/60">
            Jumlah soal: {{ count($soal_aktif) }}
        </p>
    </div>

    <div>
        @if ($adaRefrensi)
        <span class="text-sm text-success font-medium">
            ● Sudah ada referensi
        </span>
        @else
        <span class="text-sm text-warning font-medium">
            ● Belum ada referensi
        </span>
        @endif
    </div>
</div>


<div class="mb-4 flex flex-wrap justify-between items-center gap-4">
    <div class="flex flex-wrap items-center gap-4">
        @if ($adaRefrensi)
            {{-- TOMBOL PUBLISH --}}
            <form action="{{ route('publishsoal.hidupkan', $file_terpilih) }}" method="POST"
                onsubmit="return confirm('Yakin ingin menghidupkan soal ini?')">
                @csrf
                <button class="btn btn-sm btn-success">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>
                    Publish Soal
                </button>
            </form>

            <div class="divider divider-horizontal hidden sm:flex m-0"></div>

            {{-- TOMBOL REGENERATE --}}
            <div class="dropdown dropdown-end">
                <label tabindex="0" class="btn btn-sm btn-outline btn-info">
                     <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                    </svg>
                    Regenerate Ref
                </label>
                <div tabindex="0" class="dropdown-content z-[20] card card-compact w-64 p-4 shadow-xl bg-base-100 border border-base-200 mt-2">
                    <form action="{{ route('banksoal.generaterefrensi', $file_terpilih) }}" method="GET" class="space-y-3">
                        <p class="text-xs font-bold text-info">REGENERATE REFRENSI</p>
                        <p class="text-[10px] leading-tight text-base-content/70">Proses ini akan mengirim ulang soal ke AI untuk mencari referensi jawaban baru.</p>
                        
                        <div class="form-control w-full">
                            <label class="label py-1">
                                <span class="label-text-alt font-medium">Pilih Sumber Referensi:</span>
                            </label>
                            <select name="jenisrefrensi" class="select select-bordered select-sm w-full" required>
                                <option disabled selected>--- Pilih ---</option>
                                @forelse ($data as $item)
                                    <option value="{{ $item['name'] }}">{{ $item['name'] }}</option>
                                @empty
                                    <option disabled>Koneksi Terputus</option>
                                @endforelse
                            </select>
                        </div>

                        <button class="btn btn-sm btn-info w-full" onclick="return confirm('Regenerate akan menimpa referensi yang sudah ada. Lanjutkan?')">
                            Mulai Regenerate
                        </button>
                    </form>
                </div>
            </div>
        @else
            {{-- BELUM ADA REFRENSI --}}
            <form action="{{ route('banksoal.generaterefrensi', $file_terpilih) }}" method="GET"
                class="flex flex-wrap items-center gap-2">
                <select name="jenisrefrensi" class="select select-sm select-bordered min-w-[180px]" required>
                    <option disabled selected>Pilih Referensi</option>
                    @forelse ($data as $item)
                    <option value="{{ $item['name'] }}">
                        {{ $item['name'] }}
                    </option>
                    @empty
                    <option disabled>Koneksi Terputus</option>
                    @endforelse
                </select>

                <button class="btn btn-sm btn-primary">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                    </svg>
                    Tambahkan Referensi
                </button>
            </form>
        @endif
    </div>

    {{-- AKSI BERBAHAYA --}}
    <div>
        <form action="{{ route('banksoal.destroy', $file_terpilih) }}" method="POST"
            onsubmit="return confirm('Yakin hapus soal ini?\nTindakan ini permanen.')">
            @csrf
            @method('DELETE')

            <button class="btn btn-sm btn-error btn-outline">
                Hapus Soal
            </button>
        </form>
    </div>

</div>


<div class="overflow-x-auto border border-base-content/10">
    <table class="table table-pin-rows w-full">
        <thead class="bg-base-200">
            <tr>
                @foreach ($headers as $header)
                <th class="text-sm font-medium">
                    {{ $header }}
                </th>
                @endforeach
            </tr>
        </thead>

        <tbody>
            @foreach ($soal_aktif as $baris)
            <tr class="{{ empty($baris['Refrensi']) ? 'bg-warning/5' : '' }}">
                @foreach ($headers as $header)
                <td class="text-sm text-left align-top">
                    {{ $baris[$header] ?? '-' }}
                </td>
                @endforeach
            </tr>
            @endforeach
        </tbody>
    </table>
</div>


@elseif (!empty($file_terpilih))
<div class="alert alert-warning mt-4">
    File <strong>{{ $file_terpilih }}</strong> ditemukan, tetapi kosong atau format salah.
</div>


@else
<div class="py-16 text-center text-base-content/60">
    Silakan pilih mapel dan klik <strong>Tampilkan</strong>
</div>
@endif