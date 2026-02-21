<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;

class ManajemenJawabanController extends Controller
{
    protected string $folder = 'private/jawaban';

    /**
     * LIST + TAMPILKAN JAWABAN (mirip BankSoal@index)
     */
    public function index(Request $request)
    {
        $disk = Storage::disk('public');
        $terima_title = 'Manajemen Jawaban Siswa';
        
        // 1. Ambil List Files
        $files = collect($disk->files($this->folder))
            ->filter(fn ($file) => str_ends_with($file, '.csv'))
            ->map(function ($file) use ($disk) {
                $filename = pathinfo($file, PATHINFO_FILENAME);
                $fullPath = $disk->path($file);
                
                // Parse Filename: [StudentName]_[PublishFile]
                // Asumsi standard: nama_siswa_publish_soal_token.csv atau semacamnya
                // Tapi dari UjiController: $nama . '_' . $dataToken->publish_file
                // publish_file format: publish_originalsoal.csv
                // Jadi: budi_publish_matematika.csv
                
                $parts = explode('_publish_', $filename);
                $studentName = str_replace('_', ' ', $parts[0] ?? $filename);
                $examName = isset($parts[1]) ? 'publish_' . $parts[1] : 'Unknown';

                // Check content for score
                $data = $this->readCsv($fullPath);
                $dinilai = false;
                $skor_total = 0;

                if (!empty($data) && isset($data[0]) && array_key_exists('Skor', $data[0])) {
                    $dinilai = true;
                    $skor_total = collect($data)->sum(fn($row) => (float) ($row['Skor'] ?? 0));
                }

                return [
                    'filename'      => $filename,
                    'student_name'  => ucwords($studentName),
                    'exam_name'     => $examName,
                    'dinilai'       => $dinilai,
                    'skor_total'    => $skor_total,
                    'timestamp'     => $disk->lastModified($file)
                ];
            })
            ->sortByDesc('timestamp')
            ->values();

        // 2. Statistik
        $stats = [
            'total' => $files->count(),
            'dinilai' => $files->where('dinilai', true)->count(),
            'pending' => $files->where('dinilai', false)->count(),
            'avg_score' => $files->where('dinilai', true)->avg('skor_total') ?? 0
        ];

        // 3. Handle Detail View (Split View)
        $selectedFile = $request->input('namaberkas');
        $detailData = [];
        $detailScore = 0;
        
        if ($selectedFile) {
            $path = "{$this->folder}/{$selectedFile}.csv";
            if ($disk->exists($path)) {
                $detailData = $this->readCsv($disk->path($path));
                
                if (!empty($detailData) && isset($detailData[0]) && array_key_exists('Skor', $detailData[0])) {
                    $detailScore = collect($detailData)->sum(fn($row) => (float) ($row['Skor'] ?? 0));
                }
            }
        }

        return view('manajemenjawaban.index', compact(
            'terima_title',
            'files',
            'stats',
            'selectedFile',
            'detailData',
            'detailScore'
        ));
    }

    // method show() deprecated - logic moved to index
    /**
     * TRIGGER PENILAIAN (mirip generateRefrensi)
     */
    public function nilai(string $filename)
    {
        if (! $this->isValidFilename($filename)) {
            abort(403, 'Nama file tidak valid');
        }

        $disk = Storage::disk('public');
        $path = "{$this->folder}/{$filename}.csv";

        if (! $disk->exists($path)) {
            return back()->with('error', 'File jawaban tidak ditemukan');
        }

        $fullPath = $disk->path($path);

        try {
            // URL webhook kamu (biar kamu yang atur)
            $n8nUrl = $this->webHook('penilaian');

            $response = Http::timeout(600)
                ->attach(
                    'file',
                    file_get_contents($fullPath),
                    "{$filename}.csv"
                )
                ->post($n8nUrl);

            if (! $response->successful()) {
                return back()->with('error', 'Webhook gagal. Status: '.$response->status());
            }

            // Validasi response harus CSV
            // Content-type kadang text/csv; charset=utf-8 atau application/csv
            // Kita skip strict check content-type, cek body saja
            $body = $response->body();
            if (empty($body)) {
                 return back()->with('error', 'Respon n8n kosong');
            }

            // timpa file lama dengan hasil penilaian
            file_put_contents($fullPath, $body);

            return back()->with('success', 'Jawaban berhasil dinilai');

        } catch (\Throwable $e) {
            return back()->with('error', 'Error: '.$e->getMessage());
        }
    }

    public function destroy(string $filename)
    {
        if (! $this->isValidFilename($filename)) {
            abort(403, 'Nama file tidak valid');
        }

        $disk = Storage::disk('public');
        $path = "{$this->folder}/{$filename}.csv";

        if (! $disk->exists($path)) {
            return back()->with('error', 'File tidak ditemukan');
        }

        $disk->delete($path);

        return redirect()
            ->route('manajemenjawaban.index')
            ->with('success', "File {$filename} berhasil dihapus");
    }

    public function download(string $filename)
    {
        if (! $this->isValidFilename($filename)) {
            abort(403, 'Nama file tidak valid');
        }

        $path = "{$this->folder}/{$filename}.csv";
        $disk = Storage::disk('public');
        
        if (! $disk->exists($path)) {
             abort(404, 'File tidak ditemukan');
        }

        $fullPath = $disk->path($path);
        $data = $this->readCsv($fullPath);
        
        // Check if scored
        $hasScore = !empty($data) && isset($data[0]) && array_key_exists('Skor', $data[0]);
        
        if ($hasScore) {
            // Calculate total score
            $totalScore = collect($data)->sum(fn($row) => (float) ($row['Skor'] ?? 0));
            
            // Create temporary file with total score
            $tempPath = storage_path("app/temp_{$filename}.csv");
            $handle = fopen($tempPath, 'w');
            
            // Write header
            if (!empty($data)) {
                fputcsv($handle, array_keys($data[0]));
                
                // Write data rows
                foreach ($data as $row) {
                    fputcsv($handle, $row);
                }
                
                // Write total row
                $totalRow = array_fill(0, count($data[0]), '');
                $totalRow[0] = 'TOTAL';
                $totalRow[array_key_last($totalRow)] = $totalScore;
                fputcsv($handle, $totalRow);
            }
            
            fclose($handle);
            
            // Download and delete temp file
            return response()->download($tempPath, "{$filename}.csv")->deleteFileAfterSend(true);
        }
        
        // If not scored, download original
        return $disk->download($path);
    }
    /**
     * =====================
     * HELPER
     * =====================
     */

    protected function readCsv(string $fullPath): array
    {
        $rows = [];

        if (($handle = fopen($fullPath, 'r')) !== false) {
            $header = fgetcsv($handle);

             // Bersihkan BOM / karakter aneh dari header pertama
            if (isset($header[0])) {
                $header[0] = preg_replace('/[\x00-\x1F\x80-\xFF]/', '', $header[0]);
            }
            
            // Normalize headers to standard format
            $header = array_map(function($col) {
                $col = trim($col);
                // Map common variations to standard names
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
                // Pastikan jumlah kolom sama dengan header untuk menghindari error array_combine
                if (count($header) === count($data)) {
                    $rows[] = array_combine($header, $data);
                }
            }

            fclose($handle);
        }

        return $rows;
    }

    protected function isValidFilename(string $filename): bool
    {
        return preg_match('/^[a-zA-Z0-9_\-]+$/', $filename);
    }

    protected function webHook($apatuh): string
    {
        $toggle = '';
        if ($apatuh === 'Penilaian' | $apatuh === 'penilaian') {
            $url = 'http://localhost:5678/webhook'.$toggle.'/nilai-data';

            return $url;
        }

        return redirect()->back()->withErrors('Gagal mengambil data');

    }
}
