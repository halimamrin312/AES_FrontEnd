<?php

namespace App\Http\Controllers;

use App\Models\PublishToken;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class UjiController extends Controller
{
    // halaman input token
    public function index()
    {
        return view('uji.token');
    }

    // validasi token
    public function cekToken(Request $request)
    {
        $request->validate([
            'token' => 'required|string',
        ]);

        $token = PublishToken::where('token', strtoupper($request->token))
            ->where('is_used', false)
            ->first();

        if (! $token) {
            return back()->with('error', 'Token tidak valid atau sudah digunakan');
        }

        return redirect()->route('uji.form', $token->token);
    }

    // tampilkan form soal
    public function form(string $token)
    {
        $dataToken = PublishToken::where('token', $token)
            ->where('is_used', false)
            ->firstOrFail();

        $path = "private/publishsoal/{$dataToken->publish_file}";

        if (! Storage::disk('public')->exists($path)) {
            abort(404, 'File soal tidak ditemukan');
        }

        $rows = [];
        $fullPath = Storage::disk('public')->path($path);

        if (($handle = fopen($fullPath, 'r')) !== false) {
            fgetcsv($handle); // buang header

            while (($data = fgetcsv($handle)) !== false) {
                // Pastikan baris memiliki data soal (index 2)
                if (isset($data[2]) && trim($data[2]) !== '') {
                    $rows[] = $data;
                }
            }

            fclose($handle);
        }

        shuffle($rows);

        return view('uji.form', [
            'token' => $token,
            'rows' => $rows,
        ]);
    }

    public function submit(Request $request, string $token)
    {
        $dataToken = PublishToken::where('token', $token)
            ->where('is_used', false)
            ->firstOrFail();

        $request->validate([
            'nama' => 'required|string',
            'soal' => 'required|array',
        ]);

        $nama = Str::slug($request->nama, '_');

        // nama file jawaban
        $jawabanFile = "{$nama}_{$dataToken->publish_file}";
        $jawabanPath = "private/jawaban/{$jawabanFile}";

        // pastikan folder ada
        Storage::disk('public')->makeDirectory('private/publishsoal/jawaban');

        $fullPath = Storage::disk('public')->path($jawabanPath);
        $handle = fopen($fullPath, 'w');

        // HEADER CSV
        fputcsv($handle, ['No', 'Bobot','Soal', 'Refrensi','Jawaban']);

        // Sort soal by 'no' field to restore original order
        $soalData = collect($request->soal)->sortBy(function($row) {
            // Extract numeric part from 'no' field for proper sorting
            return (int) preg_replace('/[^0-9]/', '', $row['no']);
        })->values()->all();

        foreach ($soalData as $row) {
            fputcsv($handle, [
                $row['no'],
                $row['bobot'],
                $row['soal'],
                $row['refrensi'],
                $row['jawaban'],
            ]);
        }

        fclose($handle);

        // token sekali pakai
        $dataToken->update([
            'is_used' => true,
        ]);

        return redirect()
            ->route('uji.index')
            ->with('success', 'Jawaban berhasil dikirim. Terima kasih 🙏');
    }

    public function toggleExam(Request $request)
    {
        $isActive = $request->input('active') === '1'; // Convert to boolean
        \Illuminate\Support\Facades\Cache::forever('exam_mode_active', $isActive);

        $status = $isActive ? 'Dihidupkan' : 'Dimatikan';
        return back()->with('success', "Mode Ujian Berhasil {$status}");
    }
}
