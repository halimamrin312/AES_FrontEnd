<?php

namespace App\Http\Controllers;

use App\Models\PublishToken;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Http\Request;

class PublishSoalController extends Controller
{

    public function index(Request $request)
    {
        $disk = Storage::disk('public');
        $files = collect($disk->files('private/publishsoal'))
            ->filter(fn ($f) => str_ends_with($f, '.csv'))
            ->map(fn ($f) => basename($f));
        
        $terima_title = 'Manajemen Publisher';
        
        $filename = $request->input('namaberkas');
        $tokens = [];
        $soal_aktif = [];

        if ($filename) {
             if (! \App\Helpers\FileValidationHelper::isValidFilenameWithExtension($filename)) {
                abort(403, 'Nama file tidak valid.');
            }

            // Get Tokens
            $baseFilename = Str::of($filename)->replace('.csv', '').'.csv';
            $tokens = PublishToken::where('publish_file', $baseFilename)
                ->orderBy('created_at')
                ->get();

            // Get CSV Content
            $path = "private/publishsoal/{$filename}";
            if ($disk->exists($path)) {
                $soal_aktif = $this->readCsv($disk->path($path));
            }
        }

        return view('publishsoal.index', [
            'files' => $files,
            'terima_title' => $terima_title,
            'file_terpilih' => $filename,
            'tokens' => $tokens,
            'soal_aktif' => $soal_aktif
        ]);
    }

    // public function detail - DEPRECATED / REMOVED (Merged to index)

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

    public function hidupkan(string $filename)
    {
        if (! \App\Helpers\FileValidationHelper::isValidFilename($filename)) {
            abort(403, 'Nama file mengandung karakter ilegal.');
        }

        $disk = Storage::disk('public');

        // pastikan tidak double .csv
        $filename = Str::of($filename)->replace('.csv', '');
        $sourcePath = "private/soal/{$filename}.csv";

        if (! $disk->exists($sourcePath)) {
            return back()->with('error', 'File soal tidak ditemukan');
        }

        // nama file publish
        $publishName = 'publish_'.$filename.'.csv';
        $publishPath = "private/publishsoal/{$publishName}";

        // copy soal ke folder publish
        $disk->copy($sourcePath, $publishPath);

        // generate 10 token
        for ($i = 0; $i < 10; $i++) {
            PublishToken::create([
                'publish_file' => $publishName,
                'token' => strtoupper(Str::random(6)),
            ]);
        }

        return redirect()
            ->route('publishsoal.index')
            ->with('success_data', [
                'message' => 'Soal berhasil dihidupkan & token berhasil dibuat',
            ]);
    }

    public function destroy(string $filename)
    {
        if (! \App\Helpers\FileValidationHelper::isValidFilenameWithExtension($filename)) {
            abort(403, 'Nama file tidak valid.');
        }

        $disk = Storage::disk('public');

        // pastikan .csv
        $filename = Str::of($filename)->replace('.csv', '').'.csv';

        $publishPath = "private/publishsoal/{$filename}";
        $jawabanPath = "private/jawaban/{$filename}";

        // hapus file soal publish
        if ($disk->exists($publishPath)) {
            $disk->delete($publishPath);
        }

        // hapus semua token
        PublishToken::where('publish_file', $filename)->delete();

        // (opsional) hapus semua jawaban siswa
        if ($disk->exists($jawabanPath)) {
            $disk->deleteDirectory($jawabanPath);
        }

        return redirect()
            ->route('publishsoal.index')
            ->with('success', 'Soal publish & token berhasil dihapus');
    }
}
