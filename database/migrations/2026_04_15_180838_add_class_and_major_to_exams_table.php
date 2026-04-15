<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('exams', function (Blueprint $table) {
            if (!Schema::hasColumn('exams', 'class_level')) {
                $table->enum('class_level', ['X', 'XI', 'XII'])->nullable()->after('subject_id');
            }
            if (!Schema::hasColumn('exams', 'major')) {
                $table->enum('major', ['IPA', 'IPS', 'Bahasa', 'Umum'])->nullable()->after('class_level');
            }
        });
    }

    public function down()
    {
        Schema::table('exams', function (Blueprint $table) {
            $table->dropColumn(['class_level', 'major']);
        });
    }
};