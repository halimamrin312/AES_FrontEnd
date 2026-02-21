<x-layout title="Form Soal Siswa">

    <div class="max-w-3xl mx-auto mt-10">

        <form method="POST" action="{{ route('uji.submit', $token) }}" class="space-y-6">
            @csrf

            {{-- Nama siswa --}}
            <div>
                <label class="label">Nama Siswa</label>
                <input type="text"
                       name="nama"
                       class="input input-bordered w-full"
                       required>
            </div>

            {{-- List soal --}}
            @foreach ($rows as $index => $row)
                @php
                    $no = $row[0] ?? '-';
                    $soal = $row[1] ?? '-';
                    $refrensi = $row[2] ?? '';
                @endphp

                <div class="border rounded p-4 space-y-2">
                    <p class="font-bold">No {{ $no }}</p>
                    <p>{{ $soal }}</p>

                    {{-- simpan metadata --}}
                    <input type="hidden" name="soal[{{ $index }}][no]" value="{{ $no }}">
                    <input type="hidden" name="soal[{{ $index }}][soal]" value="{{ $soal }}">
                    <input type="hidden" name="soal[{{ $index }}][refrensi]" value="{{ $refrensi }}">

                    <textarea
                        name="soal[{{ $index }}][jawaban]"
                        class="textarea textarea-bordered w-full"
                        placeholder="Jawaban kamu..."
                        required></textarea>
                </div>
            @endforeach

            <button class="btn btn-success w-full">
                Kirim Jawaban
            </button>
        </form>

    </div>

</x-layout>
