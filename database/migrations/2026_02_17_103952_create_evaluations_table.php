<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('evaluations', function (Blueprint $table) {
            $table->id();
            $table->string('name');                   // Nama sesi evaluasi
            $table->integer('file_count');             // Jumlah file yang dibandingkan (1-5)
            $table->decimal('rmse_avg', 10, 4);       // Rata-rata RMSE semua pasangan
            $table->decimal('mae_avg', 10, 4);        // Rata-rata MAE semua pasangan
            $table->json('pairs');                     // Detail per pasangan file
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('evaluations');
    }
};
