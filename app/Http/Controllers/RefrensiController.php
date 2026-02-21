<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class RefrensiController extends Controller
{
    public function index()
    {
        try {
            $n8nUrl = \App\Helpers\WebhookHelper::getUrl('getdata');
            $response = Http::timeout(5)->get($n8nUrl);
            if ($response->successful()) {
                $data = $response->json(); // Mengambil data JSON yang sudah diproses

                $terima_title = 'Refrensi';

                return view('refrensi.index', compact('data', 'terima_title')); // Kirimkan data ke view
            }

            return back()->with('error', 'Respon tidak Berhasil: '.$response);

        } catch (\Exception $e) {
            return back()->with('error', 'Gagal Mencari Data :  '.$e->getMessage());
        }
    }

    public function store(Request $request)
    {
        try {
            $request->validate([
                'jenisrefrensi' => 'required|string',
                'file' => 'required|file|mimes:pdf|max:100000',
            ]);

            $file = $request->file('file');
            $n8nUrl = \App\Helpers\WebhookHelper::getUrl('upload-refrensi');
            $response = Http::timeout(1200)->attach(
                'file',
                file_get_contents($file),
                $file->getClientOriginalName()
            )->post($n8nUrl, [
                'jenisrefrensi' => $request->input('jenisrefrensi'),
            ]);

            if ($response->successful()) {
                $n8nData = $response->json();

                return back()->with('success_data', $n8nData);
            } else {
                return back()->with('error', 'Gagal diproses n8n. Status: '.$response->status());
            }
        } catch (\Exception $e) {
            return back()->with('error', 'Koneksi error: '.$e->getMessage());
        }
    }
}
