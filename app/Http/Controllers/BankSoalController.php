<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class BankSoalController extends Controller
{
    public function index(Request $request)
    {
        $disk = Storage::disk('public');
        $folder = 'private/soal';

        $list_files = collect($disk->files($folder))
            ->filter(fn ($file) => str_ends_with($file, '.csv'))
            ->map(fn ($file) => pathinfo($file, PATHINFO_FILENAME))
            ->values()
            ->toArray();
        $soal_aktif = [];
        $file_terpilih = $request->input('namaberkas');
        $terima_title = 'Bank Soal';

        if ($file_terpilih && \App\Helpers\FileValidationHelper::isValidFilename($file_terpilih)) {
            $path = "{$folder}/{$file_terpilih}.csv";

            if ($disk->exists($path)) {
                $soal_aktif = $this->readCsv(
                    $disk->path($path)
                );
            }
        }

        $n8nUrl = \App\Helpers\WebhookHelper::getUrl('getdata');
        $response = Http::get($n8nUrl);
        $data = $response->successful() ? $response->json() : [];

        return view('banksoal.index', compact('terima_title', 'list_files', 'soal_aktif', 'file_terpilih', 'data'));

    }

public function store(Request $request)
{
    $request->validate([
        'file' => 'required|file|mimes:csv,txt|max:2048',
    ]);

    $file = $request->file('file');

    try {
        // =====================
        // VALIDASI CSV
        // =====================
        $this->validateCsv($file->getRealPath());

        // =====================
        // NAMA FILE AMAN
        // =====================
        $originalName = pathinfo(
            $file->getClientOriginalName(),
            PATHINFO_FILENAME
        );

        $baseName = Str::slug($originalName, '_');
        $disk = Storage::disk('public');
        $folder = 'private/soal';

        // Cegah overwrite
        $filename = $baseName;
        $counter = 1;

        while ($disk->exists("{$folder}/{$filename}.csv")) {
            $filename = "{$baseName}_{$counter}";
            $counter++;
        }

        // =====================
        // SIMPAN FILE
        // =====================
        $disk->putFileAs(
            $folder,
            $file,
            "{$filename}.csv"
        );

    } catch (\Throwable $e) {
        return back()->with('error', $e->getMessage());
    }

    // =====================
    // REDIRECT + AUTO SELECT
    // =====================
    return redirect()
        ->route('banksoal.index', [
            'namaberkas' => $filename,
        ])
        ->with('success_data', [
            'message' => "File soal '{$filename}' berhasil di-upload",
        ]);
}


    public function csvStore(Request $request)
    {
        try {
            $request->validate([
                'jenissoal' => 'required|string',
                'soal' => 'required|array|min:1',
                'soal.*' => 'required|string',
                'bobot' => 'required|array',
                'bobot.*' => 'required|integer|min:0',
                'refrensi' => 'nullable|array',
                'refrensi.*' => 'nullable|string',
            ]);

            if (count($request->soal) !== count($request->bobot)) {
                throw new \Exception('Jumlah soal dan bobot tidak sama.');
            }

            $subNama = $request->input('sub_nama') ? '-' . Str::slug($request->input('sub_nama'), '_') : '';
            $subjectSlug = Str::slug($request->jenissoal, '_');
            
            $timestamp = now()->format('Ymd_His');
            $fileName = "{$subjectSlug}{$subNama}_{$timestamp}.csv";
            $folderPath = 'private/soal';
            $filePath = storage_path("app/public/{$folderPath}/{$fileName}");
            
            // Pastikan folder ada
            if (!Storage::disk('public')->exists($folderPath)) {
                Storage::disk('public')->makeDirectory($folderPath);
            }

            $file = fopen($filePath, 'w'); // Mode 'w' untuk write new file selalu karena nama file pakai timestamp baru

            $inputMode = $request->input('input_mode', 'simple');
            $useRefrensi = $inputMode === 'with_ref';

            if ($useRefrensi) {
                 // Header Fixed: No, Bobot, Soal, Refrensi
                fputcsv($file, ['No', 'Bobot', 'Soal', 'Refrensi']);
            } else {
                 // Header Simple: No, Bobot, Soal
                fputcsv($file, ['No', 'Bobot', 'Soal']);
            }

            foreach ($request->soal as $index => $soal) {
                $row = [
                    $index + 1,
                    $request->bobot[$index],
                    $soal,
                ];

                if ($useRefrensi) {
                    $row[] = isset($request->refrensi[$index]) ? $request->refrensi[$index] : '';
                }

                fputcsv($file, $row);
            }

            fclose($file);

            return back()->with('success_data', [
                'message' => 'Soal berhasil disimpan!',
            ]);

        } catch (\Throwable $e) {
            return back()->with('error', 'Error: '.$e->getMessage());
        }
    }

    private function uploadCsv(\Illuminate\Http\UploadedFile $file): string
    {
        $filename = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);

        // Ganti karakter yang tidak valid dengan underscore
        $filename = preg_replace('/[^a-zA-Z0-9_\-]/', '_', $filename);

        $timestamp = now()->format('Ymd_His');
        $savedFilename = "{$filename}_{$timestamp}.csv"; // tambahkan ekstensi CSV

        // Simpan file ke folder public/private
        $file->storeAs('private', $savedFilename, 'public');

        // Kembalikan nama file tanpa ekstensi
        return pathinfo($savedFilename, PATHINFO_FILENAME);
    }

    public function generateRefrensi(Request $request, $filename)
    {

        try {
            $request->validate([
                'jenisrefrensi' => 'required|string',
            ]);

            if (! \App\Helpers\FileValidationHelper::isValidFilename($filename)) {
                abort(403, 'Nama file tidak valid.');
            }

            $disk = Storage::disk('public');
            $folder = 'private/soal';
            $path = "{$folder}/{$filename}.csv";

            if (! $disk->exists($path)) {
                return back()->with('error', 'File tidak ditemukan.'.$disk->exists($path));
            }

            $fullPath = $disk->path($path);

            $n8nUrl = \App\Helpers\WebhookHelper::getUrl('augmented');
            $response = Http::timeout(600)
                ->attach(
                    'file',
                    file_get_contents($fullPath),
                    "{$filename}.csv"
                )
                ->post($n8nUrl, [
                    'jenisrefrensi' => $request->input('jenisrefrensi'),
                ]);

            if (! $response->successful()) {
                return back()->with('error', 'Gagal. Status: '.$response->status());
            }

            $contentType = $response->header('Content-Type');

            if (! str_contains($response->header('Content-Type'), 'text/csv')) {
                // Log lengkap untuk debug
                \Log::error('n8n Response Debug', [
                    'status' => $response->status(),
                    'headers' => $response->headers(),
                    'body' => $response->body(),
                ]);

                $responseBody = $response->body();

                $message = $responseBody ?: 'Tidak ada isi response';

                return back()->with('error', 'Response n8n bukan file CSV. Status: '.$response->status().'. Isi response: '.$message);
            }

            // Timpa file lama
            file_put_contents($fullPath, $response->body());

            return back()
                ->with('success_data', ['message' => 'Referensi berhasil ditambahkan!']);
        } catch (\Throwable $e) {

            return back()->with('error', 'Error: '.$e->getMessage());
        }
    }

    public function publishSoal(Request $request, $filename)
    {
        // Validasi nama file
        if (! \App\Helpers\FileValidationHelper::isValidFilename($filename)) {
            abort(403, 'Nama file tidak valid.');
        }

        $disk = Storage::disk('public');
        $sourceFolder = 'private/soal';
        $destinationFolder = 'private/publishsoal';

        $soalAktif = [];

        $fileTerpilih = $filename;

        if ($fileTerpilih && \App\Helpers\FileValidationHelper::isValidFilename($fileTerpilih)) {
            $sourcePath = "{$sourceFolder}/{$fileTerpilih}.csv";

            if ($disk->exists($sourcePath)) {
                // Membaca file CSV (opsional)
                $soalAktif = $this->readCsv($disk->path($sourcePath));

                // Membuat folder tujuan jika belum ada
                if (! $disk->exists($destinationFolder)) {
                    $disk->makeDirectory($destinationFolder);
                }

                // Path tujuan
                $destinationPath = "{$destinationFolder}/{$fileTerpilih}.csv";

                // Menyalin file ke folder publishsoal
                $disk->move($sourcePath, $destinationPath);
            } else {
                abort(404, 'File tidak ditemukan.');
            }
        }

        return redirect()->route('banksoal.index')->with('success_data', [
            'message' => 'Soal sudah dipublish, Siap digunakan!',
        ]);
    }
public function destroy(string $filename)
{
    if (! \App\Helpers\FileValidationHelper::isValidFilename($filename)) {
        abort(403, 'Nama file tidak valid.');
    }

    $disk = Storage::disk('public');
    $path = "private/soal/{$filename}.csv";

    if (! $disk->exists($path)) {
        return back()->with('error', 'File soal tidak ditemukan.');
    }

    $disk->delete($path);

    return redirect()
        ->route('banksoal.index')
        ->with('success_data', [
            'message' => "Soal '{$filename}' berhasil dihapus.",
        ]);
}

    private function validateCsv(string $path)
    {
        $handle = fopen($path, 'r');

        if ($handle === false) {
            throw new \Exception('File tidak bisa dibuka.');
        }

        // --- HEADER ---
        $header = fgetcsv($handle);
        if ($header === false) {
            fclose($handle);
            throw new \Exception('Header CSV tidak bisa dibaca.');
        }

        $header = array_map('trim', $header);

$requiredHeaders = ['No', 'Soal'];
$optionalHeaders = ['Bobot', 'Refrensi'];

        $allowedHeaders = array_merge($requiredHeaders, $optionalHeaders);

        // Validasi header wajib
        foreach ($requiredHeaders as $required) {
            if (! in_array($required, $header)) {
                fclose($handle);
                throw new \Exception("Header '{$required}' wajib ada.");
            }
        }

        // Validasi header tidak dikenal
        foreach ($header as $col) {
            if (! in_array($col, $allowedHeaders)) {
                fclose($handle);
                throw new \Exception("Header '{$col}' tidak dikenali.");
            }
        }

        $headerIndexes = array_flip($header);
        $rowNumber = 1;

        // --- DATA ---
        while (($row = fgetcsv($handle)) !== false) {
            $rowNumber++;

            // jumlah kolom valid
            if (count($row) !== count($header)) {
                fclose($handle);
                throw new \Exception("Jumlah kolom tidak valid di baris {$rowNumber}");
            }

            if (trim($row[$headerIndexes['No']]) === '') {
                fclose($handle);
                throw new \Exception("Kolom No kosong di baris {$rowNumber}");
            }

            if (trim($row[$headerIndexes['Soal']]) === '') {
                fclose($handle);
                throw new \Exception("Kolom Soal kosong di baris {$rowNumber}");
            }

            // Kolom opsional
            if (isset($headerIndexes['Refrensi'])) {
                $ref = trim($row[$headerIndexes['Refrensi']] ?? '');
            }
        }

        fclose($handle);
    }

    private function readCsv(string $path): array
    {
        $data = [];

        if (($handle = fopen($path, 'r')) !== false) {

            $header = fgetcsv($handle, 1000, ',');

            // Bersihkan BOM / karakter aneh
            if (isset($header[0])) {
                $header[0] = preg_replace('/[\x00-\x1F\x80-\xFF]/', '', $header[0]);
            }

            // Hapus header kosong
            $header = array_values(array_filter($header, fn ($v) => trim($v) !== ''));

            while (($row = fgetcsv($handle, 1000, ',')) !== false) {

                $row = array_slice($row, 0, count($header));

                if (count($row) === count($header)) {
                    $data[] = array_combine($header, $row);
                }
            }

            fclose($handle);
        }

        return $data;
    }

    // private function isValidFilename - REMOVED, use Helper instead
}
