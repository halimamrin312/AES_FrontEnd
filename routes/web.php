<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BankSoalController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ManajemenJawabanController;
use App\Http\Controllers\PublishSoalController;
use App\Http\Controllers\RefrensiController;
use App\Http\Controllers\UjiController;
use App\Http\Controllers\EvaluasiController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Guest Routes (Login/Register)
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLinkLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
});

/*
|--------------------------------------------------------------------------
| Public / Student Routes (No Login Required)
|--------------------------------------------------------------------------
*/
Route::middleware(['exam.active'])->group(function () { 
    Route::get('/uji', [UjiController::class, 'index'])->name('uji.index');
    Route::post('/uji/cek-token', [UjiController::class, 'cekToken'])->name('uji.cek');
    Route::get('/uji/{token}', [UjiController::class, 'form'])->name('uji.form');
    Route::post('/uji/{token}', [UjiController::class, 'submit'])->name('uji.submit');
});

// Root Redirect Logic
Route::get('/', function () {
    if (auth()->check()) {
        return redirect()->route('dashboard');
    }
    return redirect()->route('uji.index');
})->name('index');

/*
|--------------------------------------------------------------------------
| Authenticated Routes (Pengajar Only)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:pengajar'])->group(function () {
    
    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Dashboard
    Route::get('/dashboard', [HomeController::class, 'index'])->name('dashboard');
    
    // Profile/Account Settings
    Route::get('/profile', [AuthController::class, 'showProfile'])->name('profile');
    Route::post('/profile', [AuthController::class, 'updateProfile'])->name('profile.update');

    // Toggle Exam Access
    Route::post('/system/toggle-exam', [UjiController::class, 'toggleExam'])->name('system.toggle-exam');

    // Refrensi
    Route::resource('refrensi', RefrensiController::class);

    // Bank Soal
    Route::resource('banksoal', BankSoalController::class);
    Route::get('/banksoal/generaterefrensi/{filename}', [BankSoalController::class, 'generaterefrensi'])->name('banksoal.generaterefrensi');
    Route::get('/banksoal/publishsoal/{filename}', [BankSoalController::class, 'publishSoal'])->name('banksoal.publishsoal');
    Route::post('/banksoal/csvstore', [BankSoalController::class, 'csvstore'])->name('banksoal.csvstore');
    Route::delete('/banksoal/{filename}', [BankSoalController::class, 'destroy'])->name('banksoal.destroy');

    // Publish Soal (Publisher)
    Route::resource('publishsoal', PublishSoalController::class);
    Route::post('/publishsoal/hidupkan/{filename}', [PublishSoalController::class, 'hidupkan'])->name('publishsoal.hidupkan');
    Route::get('/publishsoal/{filename}/detail', [PublishSoalController::class, 'detail'])->name('publishsoal.detail');

    // Manajemen Jawaban
    Route::get('/manajemen-jawaban', [ManajemenJawabanController::class, 'index'])->name('manajemenjawaban.index');
    Route::post('/manajemen-jawaban/nilai/{filename}', [ManajemenJawabanController::class, 'nilai'])->name('manajemenjawaban.nilai');
    Route::get('/manajemen-jawaban/download/{filename}', [ManajemenJawabanController::class, 'download'])->name('manajemenjawaban.download');
    Route::delete('/manajemen-jawaban/{filename}', [ManajemenJawabanController::class, 'destroy'])->name('manajemenjawaban.destroy');
    Route::get('/manajemen-jawaban/{filename}', [ManajemenJawabanController::class, 'show'])->name('manajemenjawaban.show'); 

    // Evaluasi AI
    Route::resource('evaluasi', EvaluasiController::class);
    Route::get('/evaluasi/upload/referensi', [EvaluasiController::class, 'uploadForm'])->name('evaluasi.upload');
    Route::post('/evaluasi/upload/referensi', [EvaluasiController::class, 'uploadReference'])->name('evaluasi.upload.store');
});
