<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('exams', function (Blueprint $table) {
            $table->id();
            $table->string('title'); // Judul ujian
            $table->text('description')->nullable(); // Deskripsi
            $table->foreignId('subject_id')->nullable()->constrained()->onDelete('set null');
            $table->integer('duration')->comment('Durasi dalam menit'); // Durasi pengerjaan
            $table->datetime('start_time'); // Waktu mulai
            $table->datetime('end_time'); // Waktu selesai
            $table->integer('passing_score')->default(70); // Nilai KKM
            $table->boolean('show_score')->default(true); // Tampilkan nilai?
            $table->boolean('randomize_questions')->default(false); // Acak soal?
            $table->boolean('is_active')->default(true); // Ujian aktif?
            $table->foreignId('created_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('exams');
    }
};