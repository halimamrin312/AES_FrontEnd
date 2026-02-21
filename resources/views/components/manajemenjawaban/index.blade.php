@props([
'terima_title',
'list_files',
'file_terpilih',
'data'
])

<x-layout title="{{ $terima_title }}">
    <x-sidebar title="{{ $terima_title }}">

        {{-- PILIH FILE JAWABAN --}}
        <form action="{{ route('manajemenjawaban.index') }}" method="GET" class="mb-4">
            <div class="flex flex-row items-center gap-4">
                <fieldset class="fieldset">
                    <select name="namaberkas" class="select select-bordered w-full max-w-xs">
                        <option disabled {{ empty($file_terpilih) ? 'selected' : '' }}>
                            -- Pilih Jawaban --
                        </option>

                        @forelse ($list_files as $file)
                        <option value="{{ $file }}" {{ $file===$file_terpilih ? 'selected' : '' }}>
                            {{ $file }}
                        </option>
                        @empty
                        <option disabled>Tidak ada file jawaban</option>
                        @endforelse
                    </select>
                </fieldset>

                <button class="btn btn-success" type="submit">
                    Tampilkan
                </button>
            </div>
        </form>

        {{-- DATA JAWABAN --}}
        @if (!empty($data) && count($data) > 0)

        @php
        $headers = array_keys($data[0]);
        $adaPenilaian = collect($headers)->contains(
        fn ($h) => strtolower($h) === 'penilaian'
        );
        @endphp

        <div class="mx-auto overflow-y-scroll  border border-base-content/5 bg-base-100">
            <table class="table w-full">
                <thead>
                    <tr>
                        @foreach ($headers as $header)
                        <th class="uppercase text-center">
                            {{ $header }}
                        </th>
                        @endforeach

                        <th class="uppercase text-center">
                            Aksi
                        </th>
                    </tr>
                </thead>

                <tbody>
                    @foreach ($data as $row)
                    <tr>
                        @foreach ($headers as $h)
                        <td>
                            {{ $row[$h] ?? '-' }}
                        </td>
                        @endforeach

                        <td class="text-center">
                            @if ($adaPenilaian)
                            <span class="badge badge-success">
                                Sudah Dinilai
                            </span>
                            @else
                            <form action="{{ route('manajemenjawaban.nilai', $file_terpilih) }}" method="POST"
                                onsubmit="return confirm('Nilai jawaban ini sekarang?')">
                                @csrf
                                <button class="btn btn-xs btn-primary">
                                    Nilai
                                </button>
                            </form>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>


        @elseif (!empty($file_terpilih))
        <div class="alert alert-warning mt-4">
            File <strong>{{ $file_terpilih }}</strong> ditemukan, tapi kosong / format salah.
        </div>
        @else
        <div class="hero bg-base-200 py-10">
            <div class="hero-content text-center">
                <p>
                    Silakan pilih file jawaban dan klik
                    <strong>Tampilkan</strong>
                </p>
            </div>
        </div>
        @endif

    </x-sidebar>
</x-layout>