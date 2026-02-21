<?php

namespace App\Http\Controllers;

use App\Models\Evaluation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class EvaluasiController extends Controller
{
    protected string $jawabanFolder = 'private/jawaban';
    protected string $referensiFolder = 'private/referensi_manusia';

    /**
     * Display list of evaluations
     */
    public function index()
    {
        $evaluations = Evaluation::latest()->get();
        
        return view('evaluasi.index', [
            'terima_title' => 'Evaluasi Model AI',
            'evaluations' => $evaluations
        ]);
    }

    /**
     * Show form to create new evaluation
     */
    public function create()
    {
        $disk = Storage::disk('public');
        
        // Get all scored answer files (AI)
        $aiFiles = collect($disk->files($this->jawabanFolder))
            ->filter(fn ($file) => str_ends_with($file, '.csv'))
            ->map(function ($file) use ($disk) {
                $filename = pathinfo($file, PATHINFO_FILENAME);
                $data = $this->readCsv($disk->path($file));
                $hasScore = !empty($data) && isset($data[0]) && array_key_exists('Skor', $data[0]);
                
                return [
                    'filename' => $filename,
                    'path' => $file,
                    'has_score' => $hasScore,
                    'count' => count($data)
                ];
            })
            ->filter(fn($item) => $item['has_score'])
            ->values();

        // Get all human reference files
        $humanFiles = collect($disk->files($this->referensiFolder))
            ->filter(fn ($file) => str_ends_with($file, '.csv'))
            ->map(function ($file) use ($disk) {
                $filename = pathinfo($file, PATHINFO_FILENAME);
                return [
                    'filename' => $filename,
                    'path' => $file,
                    'count' => count($this->readCsv($disk->path($file)))
                ];
            })
            ->values();

        return view('evaluasi.create', [
            'terima_title' => 'Buat Evaluasi Baru',
            'aiFiles' => $aiFiles,
            'humanFiles' => $humanFiles
        ]);
    }

    /**
     * Store new evaluation and calculate RMSE & MAE
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'ai_file' => 'required|string',
            'human_file' => 'required|string',
        ]);

        $disk = Storage::disk('public');
        
        // Read AI scores
        $aiPath = "{$this->jawabanFolder}/{$request->ai_file}.csv";
        if (!$disk->exists($aiPath)) {
            return back()->with('error', 'File AI tidak ditemukan');
        }
        $aiData = $this->readCsv($disk->path($aiPath));

        // Read human reference scores
        $humanPath = "{$this->referensiFolder}/{$request->human_file}.csv";
        if (!$disk->exists($humanPath)) {
            return back()->with('error', 'File referensi manusia tidak ditemukan');
        }
        $humanData = $this->readCsv($disk->path($humanPath));

        // Calculate metrics
        $result = $this->calculateMetrics($aiData, $humanData);

        if ($result['error']) {
            return back()->with('error', $result['message']);
        }

        // Save evaluation
        $evaluation = Evaluation::create([
            'name' => $request->name,
            'ai_answer_file' => $request->ai_file,
            'human_reference_file' => $request->human_file,
            'total_questions' => $result['total'],
            'rmse' => $result['rmse'],
            'mae' => $result['mae'],
            'details' => $result['details']
        ]);

        return redirect()
            ->route('evaluasi.show', $evaluation)
            ->with('success', 'Evaluasi berhasil dibuat');
    }

    /**
     * Show evaluation details
     */
    public function show(Evaluation $evaluation)
    {
        return view('evaluasi.show', [
            'terima_title' => 'Detail Evaluasi',
            'evaluation' => $evaluation
        ]);
    }

    /**
     * Delete evaluation
     */
    public function destroy(Evaluation $evaluation)
    {
        $evaluation->delete();
        
        return redirect()
            ->route('evaluasi.index')
            ->with('success', 'Evaluasi berhasil dihapus');
    }

    /**
     * Show form to upload human reference file
     */
    public function uploadForm()
    {
        return view('evaluasi.upload', [
            'terima_title' => 'Upload Referensi Penilaian Manusia'
        ]);
    }

    /**
     * Handle upload of human reference file
     */
    public function uploadReference(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:csv,txt|max:2048',
            'name' => 'required|string|max:255'
        ]);

        $disk = Storage::disk('public');
        
        // Create folder if not exists
        if (!$disk->exists($this->referensiFolder)) {
            $disk->makeDirectory($this->referensiFolder);
        }

        // Save file
        $filename = \Str::slug($request->name) . '.csv';
        $path = "{$this->referensiFolder}/{$filename}";
        
        $disk->put($path, file_get_contents($request->file('file')));

        return redirect()
            ->route('evaluasi.create')
            ->with('success', "File referensi '{$filename}' berhasil diupload");
    }

    /**
     * Calculate RMSE and MAE
     */
    protected function calculateMetrics(array $aiData, array $humanData): array
    {
        // Check if both have Skor column
        if (empty($aiData) || !isset($aiData[0]['Skor'])) {
            return ['error' => true, 'message' => 'File AI tidak memiliki kolom Skor'];
        }
        if (empty($humanData) || !isset($humanData[0]['Skor'])) {
            return ['error' => true, 'message' => 'File referensi tidak memiliki kolom Skor'];
        }

        // Match questions by No field
        $matched = [];
        foreach ($aiData as $aiRow) {
            $no = $aiRow['No'] ?? null;
            if (!$no) continue;

            // Find matching question in human data
            $humanRow = collect($humanData)->firstWhere('No', $no);
            if ($humanRow) {
                $aiScore = (float) ($aiRow['Skor'] ?? 0);
                $humanScore = (float) ($humanRow['Skor'] ?? 0);
                
                $matched[] = [
                    'no' => $no,
                    'soal' => $aiRow['Soal'] ?? '-',
                    'ai_score' => $aiScore,
                    'human_score' => $humanScore,
                    'error' => abs($aiScore - $humanScore),
                    'squared_error' => pow($aiScore - $humanScore, 2)
                ];
            }
        }

        if (empty($matched)) {
            return ['error' => true, 'message' => 'Tidak ada soal yang cocok antara kedua file'];
        }

        $total = count($matched);
        
        // Calculate MAE (Mean Absolute Error)
        $mae = collect($matched)->avg('error');
        
        // Calculate RMSE (Root Mean Square Error)
        $mse = collect($matched)->avg('squared_error');
        $rmse = sqrt($mse);

        return [
            'error' => false,
            'total' => $total,
            'mae' => round($mae, 4),
            'rmse' => round($rmse, 4),
            'details' => $matched
        ];
    }

    /**
     * Read CSV file
     */
    protected function readCsv(string $fullPath): array
    {
        $rows = [];
        if (($handle = fopen($fullPath, 'r')) !== false) {
            $header = fgetcsv($handle);
            
            if (isset($header[0])) {
                $header[0] = preg_replace('/[\x00-\x1F\x80-\xFF]/', '', $header[0]);
            }
            
            // Normalize headers
            $header = array_map(function($col) {
                $col = trim($col);
                $mapping = [
                    'no' => 'No',
                    'soal' => 'Soal',
                    'bobot' => 'Bobot',
                    'jawaban' => 'Jawaban',
                    'refrensi' => 'Refrensi',
                    'skor' => 'Skor',
                    'skor_akhir' => 'Skor',
                    'alasan' => 'Alasan'
                ];
                $lower = strtolower($col);
                return $mapping[$lower] ?? $col;
            }, $header);

            while (($data = fgetcsv($handle)) !== false) {
                if (count($header) === count($data)) {
                    $rows[] = array_combine($header, $data);
                }
            }
            fclose($handle);
        }
        return $rows;
    }
}
