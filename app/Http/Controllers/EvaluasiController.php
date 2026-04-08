<?php

namespace App\Http\Controllers;

use App\Models\Evaluation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class EvaluasiController extends Controller
{
    protected string $jawabanFolder   = 'private/jawaban';
    protected string $referensiFolder = 'private/referensi_manusia';

    // ─────────────────────────────────────────────────────────
    //  INDEX – list semua sesi evaluasi
    // ─────────────────────────────────────────────────────────
    public function index()
    {
        $evaluations = Evaluation::latest()->get();

        return view('evaluasi.index', [
            'terima_title' => 'Evaluasi Model AI',
            'evaluations'  => $evaluations,
        ]);
    }

    // ─────────────────────────────────────────────────────────
    //  CREATE – form buat evaluasi baru
    // ─────────────────────────────────────────────────────────
    public function create()
    {
        $disk = Storage::disk('public');

        // Kumpulkan semua file AI (scored) dari semua sub-folder secara rekursif
        $aiFiles = collect($this->getAllCsvFiles($disk, $this->jawabanFolder))
            ->map(function ($file) use ($disk) {
                $filename = pathinfo($file, PATHINFO_FILENAME);
                $relPath  = str_replace($this->jawabanFolder . '/', '', $file);
                $data     = $this->readCsv($disk->path($file));
                $hasScore = !empty($data) && isset($data[0]) &&
                            (array_key_exists('Skor_akhir', $data[0]) || array_key_exists('Skor', $data[0]));

                return [
                    'filename'  => $filename,
                    'path'      => $file,
                    'rel_path'  => $relPath,
                    'has_score' => $hasScore,
                    'count'     => count($data),
                ];
            })
            ->filter(fn ($item) => $item['has_score'])
            ->values();

        // Kumpulkan semua file referensi manusia
        $humanFiles = collect($disk->files($this->referensiFolder))
            ->filter(fn ($file) => str_ends_with($file, '.csv'))
            ->map(function ($file) use ($disk) {
                return [
                    'filename' => pathinfo($file, PATHINFO_FILENAME),
                    'count'    => count($this->readCsv($disk->path($file))),
                ];
            })
            ->values();

        return view('evaluasi.create', [
            'terima_title' => 'Buat Evaluasi Baru',
            'aiFiles'      => $aiFiles,
            'humanFiles'   => $humanFiles,
        ]);
    }

    // ─────────────────────────────────────────────────────────
    //  STORE – proses evaluasi multi-file
    // ─────────────────────────────────────────────────────────
    public function store(Request $request)
    {
        $request->validate([
            'name'       => 'required|string|max:255',
            'file_count' => 'required|integer|min:1|max:5',
            'ai_file'    => 'required|array|min:1',
            'ai_file.*'  => 'required|string',
        ]);

        $disk      = Storage::disk('public');
        $fileCount = (int) $request->file_count;
        $pairs     = [];
        $allRmse   = [];
        $allMae    = [];

        for ($i = 0; $i < $fileCount; $i++) {
            $aiFileRel   = $request->input("ai_file.$i");      // relative path in jawabanFolder
            $humanFile   = $request->input("human_file.$i");   // filename only in referensiFolder

            // ── Baca file AI ──────────────────────────────────
            // aiFileRel sudah termasuk extension .csv dan sub-folder path
            $aiFullPath = $disk->path("{$this->jawabanFolder}/{$aiFileRel}");
            if (!file_exists($aiFullPath)) {
                return back()->with('error', "File AI #" . ($i + 1) . " tidak ditemukan: {$aiFileRel}");
            }
            $aiData = $this->readCsv($aiFullPath);

            // ── Baca file manusia ─────────────────────────────
            // Cek apakah input ada (bisa kosong jika user upload inline)
            if (empty($humanFile)) {
                // cek upload baru
                $uploadedFile = $request->file("human_upload.$i");
                if (!$uploadedFile) {
                    return back()->with('error', "File referensi manusia untuk pasangan #" . ($i + 1) . " wajib diisi.");
                }
                // simpan sementara & baca
                $tmpPath   = $uploadedFile->getPathname();
                $humanData = $this->readCsv($tmpPath);
                $humanFile = pathinfo($uploadedFile->getClientOriginalName(), PATHINFO_FILENAME);
            } else {
                $humanPath = "{$this->referensiFolder}/{$humanFile}.csv";
                if (!$disk->exists($humanPath)) {
                    return back()->with('error', "File referensi manusia #" . ($i + 1) . " tidak ditemukan: {$humanFile}");
                }
                $humanData = $this->readCsv($disk->path($humanPath));
            }

            // ── Kalkulasi per file ────────────────────────────
            $result = $this->calculateMetrics($aiData, $humanData);

            if ($result['error']) {
                return back()->with('error', "Pasangan #" . ($i + 1) . ": {$result['message']}");
            }

            $pairs[] = [
                'index'       => $i + 1,
                'ai_file'     => $aiFileRel,
                'human_file'  => $humanFile,
                'total_ai'    => $result['total_ai'],
                'total_human' => $result['total_human'],
                'error'       => $result['total_ai'] - $result['total_human'],
                'abs_error'   => abs($result['total_ai'] - $result['total_human']),
                'sq_error'    => pow($result['total_ai'] - $result['total_human'], 2),
                'ai_scores'   => $result['ai_scores'],
                'human_scores'=> $result['human_scores'],
                'details'     => $result['details'],
            ];
        }

        // ── Hitung MAE & RMSE antar pasangan ──────────────────
        // MAE  = Σ|error_i| / n
        // RMSE = sqrt( Σ(error_i²) / n )
        $n       = count($pairs);
        $sumAbs  = array_sum(array_column($pairs, 'abs_error'));
        $sumSq   = array_sum(array_column($pairs, 'sq_error'));
        $maeAvg  = round($sumAbs / $n, 4);
        $rmseAvg = round(sqrt($sumSq / $n), 4);

        // Simpan rmse & mae per pasangan untuk tampilan tabel
        foreach ($pairs as &$p) {
            $p['rmse'] = $rmseAvg; // nilai global (ditampilkan di baris tiap pasangan)
            $p['mae']  = $maeAvg;
        }
        unset($p);

        $evaluation = Evaluation::create([
            'name'       => $request->name,
            'file_count' => $fileCount,
            'rmse_avg'   => $rmseAvg,
            'mae_avg'    => $maeAvg,
            'pairs'      => $pairs,
        ]);

        return redirect()
            ->route('evaluasi.show', $evaluation)
            ->with('success', 'Evaluasi berhasil dibuat');
    }

    // ─────────────────────────────────────────────────────────
    //  SHOW – detail hasil evaluasi
    // ─────────────────────────────────────────────────────────
    public function show(Evaluation $evaluasi)
    {
        return view('evaluasi.show', [
            'terima_title' => 'Detail Evaluasi: ' . $evaluasi->name,
            'evaluation'   => $evaluasi,
        ]);
    }

    // ─────────────────────────────────────────────────────────
    //  DESTROY
    // ─────────────────────────────────────────────────────────
    public function destroy(Evaluation $evaluasi)
    {
        $evaluasi->delete();

        return redirect()
            ->route('evaluasi.index')
            ->with('success', 'Evaluasi berhasil dihapus');
    }

    // ─────────────────────────────────────────────────────────
    //  UPLOAD REFERENSI
    // ─────────────────────────────────────────────────────────
    public function uploadForm()
    {
        return view('evaluasi.upload', [
            'terima_title' => 'Upload Referensi Penilaian Manusia',
        ]);
    }

    public function uploadReference(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:csv,txt|max:10240',
            'name' => 'required|string|max:255',
        ]);

        $disk = Storage::disk('public');

        if (!$disk->exists($this->referensiFolder)) {
            $disk->makeDirectory($this->referensiFolder);
        }

        $filename = \Str::slug($request->name) . '.csv';
        $path     = "{$this->referensiFolder}/{$filename}";

        $disk->put($path, file_get_contents($request->file('file')));

        return redirect()
            ->route('evaluasi.create')
            ->with('success', "File referensi '{$filename}' berhasil diupload");
    }

    // ═════════════════════════════════════════════════════════
    //  HELPERS
    // ═════════════════════════════════════════════════════════

    /**
     * Hitung RMSE & MAE dari pasangan file AI vs Manusia.
     * Logika: ambil nilai_akhir (skor akhir) per baris, match by No.
     */
    protected function calculateMetrics(array $aiData, array $humanData): array
    {
        // Tentukan kolom skor_akhir dari AI (bisa 'Skor_akhir' atau 'Skor')
        $aiScoreKey = null;
        if (!empty($aiData) && isset($aiData[0])) {
            if (array_key_exists('Skor_akhir', $aiData[0]))  $aiScoreKey = 'Skor_akhir';
            elseif (array_key_exists('Skor', $aiData[0]))     $aiScoreKey = 'Skor';
        }
        if (!$aiScoreKey) {
            return ['error' => true, 'message' => 'File AI tidak memiliki kolom Skor/Skor_akhir'];
        }

        $humanScoreKey = null;
        if (!empty($humanData) && isset($humanData[0])) {
            if (array_key_exists('Skor_akhir', $humanData[0])) $humanScoreKey = 'Skor_akhir';
            elseif (array_key_exists('Skor', $humanData[0]))    $humanScoreKey = 'Skor';
        }
        if (!$humanScoreKey) {
            return ['error' => true, 'message' => 'File referensi tidak memiliki kolom Skor/Skor_akhir'];
        }

        // Bangun lookup human by No
        $humanLookup = collect($humanData)->keyBy('No');

        $details    = [];
        $aiScores   = [];
        $humanScores = [];

        foreach ($aiData as $aiRow) {
            $no = $aiRow['No'] ?? null;
            if ($no === null || $no === '') continue;

            $humanRow = $humanLookup->get((string) $no);
            if (!$humanRow) continue;

            $aiScore    = (float) ($aiRow[$aiScoreKey] ?? 0);
            $humanScore = (float) ($humanRow[$humanScoreKey] ?? 0);

            $details[]    = [
                'no'           => $no,
                'soal'         => $aiRow['Soal'] ?? '-',
                'bobot'        => $aiRow['Bobot'] ?? '-',
                'ai_score'     => $aiScore,
                'human_score'  => $humanScore,
                'error'        => round(abs($aiScore - $humanScore), 4),
                'sq_error'     => round(pow($aiScore - $humanScore, 2), 4),
            ];
            $aiScores[]   = ['no' => $no, 'nilai_akhir' => $aiScore];
            $humanScores[] = ['no' => $no, 'nilai_akhir' => $humanScore];
        }

        if (empty($details)) {
            return ['error' => true, 'message' => 'Tidak ada soal yang cocok (No tidak match) antara file AI dan referensi.'];
        }

        $totalAi    = collect($details)->sum('ai_score');
        $totalHuman = collect($details)->sum('human_score');

        return [
            'error'        => false,
            'total_ai'     => $totalAi,
            'total_human'  => $totalHuman,
            'ai_scores'    => $aiScores,
            'human_scores' => $humanScores,
            'details'      => $details,
        ];
    }

    /**
     * Baca CSV dan normalisasi header.
     */
    protected function readCsv(string $fullPath): array
    {
        $rows = [];

        if (($handle = fopen($fullPath, 'r')) === false) {
            return $rows;
        }

        $header = fgetcsv($handle);
        if (empty($header)) {
            fclose($handle);
            return $rows;
        }

        // BOM & whitespace
        if (isset($header[0])) {
            $header[0] = preg_replace('/[\x00-\x1F\x80-\xFF]/', '', $header[0]);
        }

        $mapping = [
            'no'        => 'No',
            'soal'      => 'Soal',
            'bobot'     => 'Bobot',
            'jawaban'   => 'Jawaban',
            'refrensi'  => 'Refrensi',
            'skor'      => 'Skor',
            'skor_akhir'=> 'Skor_akhir',
            'alasan'    => 'Alasan',
        ];

        $header = array_map(function ($col) use ($mapping) {
            $col   = trim($col);
            $lower = strtolower($col);
            return $mapping[$lower] ?? $col;
        }, $header);

        while (($data = fgetcsv($handle)) !== false) {
            if (count($header) === count($data)) {
                $rows[] = array_combine($header, $data);
            }
        }

        fclose($handle);
        return $rows;
    }

    /**
     * Ambil semua CSV secara rekursif di dalam folder.
     */
    protected function getAllCsvFiles($disk, string $folder): array
    {
        $files  = [];
        $items  = $disk->files($folder); // non-recursive read instead of allFiles
        foreach ($items as $item) {
            if (str_ends_with($item, '.csv')) {
                $files[] = $item;
            }
        }
        return $files;
    }
}
