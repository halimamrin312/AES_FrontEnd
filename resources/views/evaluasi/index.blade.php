@props(['terima_title', 'evaluations'])

<x-layout title="{{ $terima_title }}">
    <x-sidebar title="{{ $terima_title }}">
        <div class="space-y-6">
            {{-- Header --}}
            <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
                <div>
                    <h1 class="text-2xl font-bold">Evaluasi Model AI</h1>
                    <p class="text-base-content/60">Bandingkan performa penilaian AI terhadap penilaian manusia (Ground Truth).</p>
                </div>
                <a href="{{ route('evaluasi.create') }}" class="btn btn-primary gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" /></svg>
                    Evaluasi Baru
                </a>
            </div>

            {{-- Table --}}
            <div class="bg-base-100 border border-base-200 rounded-xl shadow-sm overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="table w-full">
                        <thead class="bg-base-200/50">
                            <tr>
                                <th>Nama Evaluasi</th>
                                <th>File AI</th>
                                <th>File Referensi</th>
                                <th class="text-center">Total Soal</th>
                                <th class="text-center">RMSE</th>
                                <th class="text-center">MAE</th>
                                <th class="text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($evaluations as $eval)
                                <tr class="hover:bg-base-50">
                                    <td class="font-bold">{{ $eval->name }}</td>
                                    <td class="text-xs font-mono opacity-70">{{ $eval->ai_answer_file }}</td>
                                    <td class="text-xs font-mono opacity-70">{{ $eval->human_reference_file }}</td>
                                    <td class="text-center font-mono">{{ $eval->total_questions }}</td>
                                    <td class="text-center font-bold text-rose-500">{{ $eval->rmse }}</td>
                                    <td class="text-center font-bold text-orange-500">{{ $eval->mae }}</td>
                                    <td class="text-right">
                                        <div class="flex justify-end gap-2">
                                            <a href="{{ route('evaluasi.show', $eval) }}" class="btn btn-sm btn-ghost text-primary">
                                                Detail
                                            </a>
                                            <form action="{{ route('evaluasi.destroy', $eval) }}" method="POST" onsubmit="return confirm('Hapus evaluasi ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button class="btn btn-sm btn-ghost text-error">Hapus</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center py-8 text-base-content/50">
                                        Belum ada data evaluasi. Silakan buat evaluasi baru.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </x-sidebar>
</x-layout>
