<?php

namespace App\Http\Controllers;

use App\Models\PublishToken;
use Illuminate\Support\Facades\Storage;

class HomeController extends Controller
{
    public function index()
    {
        $disk = Storage::disk('public');

        // === BANK SOAL ===
        $totalSoal = collect($disk->files('private/soal'))
            ->filter(fn ($f) => str_ends_with($f, '.csv'))
            ->count();

        // === PUBLISH SOAL ===
        $totalPublish = collect($disk->files('private/publishsoal'))
            ->filter(fn ($f) => str_ends_with($f, '.csv'))
            ->count();

        // === TOKEN ===
        $tokenAktif = PublishToken::where('is_used', false)->count();
        $tokenTerpakai = PublishToken::where('is_used', true)->count();

        // === JAWABAN & SKOR ===
        $filesJawaban = collect($disk->files('private/jawaban'))
            ->filter(fn ($f) => str_ends_with($f, '.csv'));

        $jawabanMasuk = $filesJawaban->count();
        $jawabanDinilai = 0;
        $totalSkorSiswa = 0;

        foreach ($filesJawaban as $file) {
            $fullPath = $disk->path($file);
            if (($handle = fopen($fullPath, 'r')) !== false) {
                $header = fgetcsv($handle);
                
                // BOM fix for 'No' column if needed, but here we just need index of 'skor_akhir'
                $skorAkhirIdx = array_search('skor_akhir', $header);
                
                if ($skorAkhirIdx !== false) {
                    $jawabanDinilai++;
                    $fileSkor = 0;
                    while (($row = fgetcsv($handle)) !== false) {
                        if (isset($row[$skorAkhirIdx])) {
                            $fileSkor += (float) $row[$skorAkhirIdx];
                        }
                    }
                    $totalSkorSiswa += $fileSkor;
                }
                fclose($handle);
            }
        }

        $rataRataNilai = $jawabanDinilai > 0 ? round($totalSkorSiswa / $jawabanDinilai, 2) : 0;

        $terima_title = 'Dashboard Monitoring';

        return view('index', compact(
            'terima_title',
            'totalSoal',
            'totalPublish',
            'tokenAktif',
            'tokenTerpakai',
            'jawabanMasuk',
            'jawabanDinilai',
            'rataRataNilai'
        ));
    }
}
