
<x-layout title="{{ $terima_title }}">
    <x-sidebar title="{{ $terima_title }}">
        <div class="space-y-6">

            {{-- ── HEADER ── --}}
            <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
                <div>
                    <h1 class="text-2xl font-bold">Evaluasi Model AI</h1>
                    <p class="text-base-content/60 text-sm">Bandingkan performa penilaian AI terhadap penilaian manusia (RMSE & MAE).</p>
                </div>
                <a href="{{ route('evaluasi.create') }}" class="btn btn-primary gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    Evaluasi Baru
                </a>
            </div>

            {{-- ── ALERT ── --}}
            @if(session('success'))
                <div class="alert alert-success shadow-sm"><span>{{ session('success') }}</span></div>
            @endif
            @if(session('error'))
                <div class="alert alert-error shadow-sm"><span>{{ session('error') }}</span></div>
            @endif

            {{-- ── TABLE ── --}}
            <div class="bg-base-100 border border-base-200 rounded-xl shadow-sm overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="table w-full">
                        <thead class="bg-base-200/60 text-sm">
                            <tr>
                                <th>Nama Sesi</th>
                                <th class="text-center">Jumlah File</th>
                                <th class="text-center text-rose-500">RMSE Rata-rata</th>
                                <th class="text-center text-orange-500">MAE Rata-rata</th>
                                <th class="text-right">Tanggal</th>
                                <th class="text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($evaluations as $eval)
                                <tr class="hover:bg-base-50 transition-colors">
                                    <td class="font-semibold">{{ $eval->name }}</td>
                                    <td class="text-center">
                                        <span class="badge badge-ghost font-mono">{{ $eval->file_count }} pasangan</span>
                                    </td>
                                    <td class="text-center">
                                        <span class="font-bold text-rose-500 font-mono text-lg">{{ $eval->rmse_avg }}</span>
                                    </td>
                                    <td class="text-center">
                                        <span class="font-bold text-orange-500 font-mono text-lg">{{ $eval->mae_avg }}</span>
                                    </td>
                                    <td class="text-right text-xs text-base-content/50">
                                        {{ $eval->created_at->format('d M Y H:i') }}
                                    </td>
                                    <td class="text-right">
                                        <div class="flex justify-end gap-2">
                                            <a href="{{ route('evaluasi.show', $eval) }}" class="btn btn-sm btn-primary btn-outline">Detail</a>
                                            <form action="{{ route('evaluasi.destroy', $eval->id) }}" method="POST" onsubmit="return confirm('Hapus evaluasi ini?')">
                                                @csrf @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-ghost text-error">Hapus</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="py-16 text-center">
                                        <div class="flex flex-col items-center gap-3 opacity-40">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="w-16 h-16" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                                            <p class="font-semibold">Belum ada data evaluasi</p>
                                            <a href="{{ route('evaluasi.create') }}" class="btn btn-primary btn-sm">Mulai Evaluasi</a>
                                        </div>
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
