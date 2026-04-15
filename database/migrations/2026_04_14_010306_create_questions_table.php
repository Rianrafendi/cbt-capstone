<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('questions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('subject_id')->nullable()->constrained()->onDelete('set null');
            $table->text('question'); // Pertanyaan
            $table->text('option_a'); // Opsi A
            $table->text('option_b'); // Opsi B
            $table->text('option_c'); // Opsi C
            $table->text('option_d'); // Opsi D
            $table->text('option_e')->nullable(); // Opsi E (opsional)
            $table->enum('answer_key', ['A', 'B', 'C', 'D', 'E']); // Kunci jawaban
            $table->enum('level', ['Mudah', 'Sedang', 'Sulit'])->default('Sedang'); // Tingkat kesulitan
            $table->text('explanation')->nullable(); // Pembahasan (opsional)
            $table->foreignId('created_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('questions');
    }
};