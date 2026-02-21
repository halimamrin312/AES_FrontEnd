<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('evaluations', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // Evaluation name/title
            $table->string('ai_answer_file'); // File jawaban yang dinilai AI
            $table->string('human_reference_file'); // File referensi penilaian manusia
            $table->integer('total_questions'); // Jumlah soal yang dievaluasi
            $table->decimal('rmse', 10, 4); // Root Mean Square Error
            $table->decimal('mae', 10, 4); // Mean Absolute Error
            $table->json('details')->nullable(); // Detail per soal (JSON)
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('evaluations');
    }
};
