<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('exam_results', function (Blueprint $table) {
            $table->id();
            $table->foreignId('exam_id')->constrained()->onDelete('cascade');
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->json('answers')->nullable(); // Jawaban siswa (JSON)
            $table->float('score')->nullable(); // Nilai akhir
            $table->integer('correct_answers')->default(0); // Jumlah benar
            $table->integer('total_questions')->default(0); // Total soal
            $table->datetime('started_at')->nullable(); // Waktu mulai
            $table->datetime('submitted_at')->nullable(); // Waktu selesai
            $table->boolean('is_completed')->default(false); // Sudah selesai?
            $table->timestamps();
            
            // Satu siswa hanya bisa satu hasil per ujian
            $table->unique(['exam_id', 'user_id']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('exam_results');
    }
};