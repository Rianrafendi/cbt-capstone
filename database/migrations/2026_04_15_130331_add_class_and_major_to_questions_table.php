<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('questions', function (Blueprint $table) {
            $table->enum('class_level', ['X', 'XI', 'XII'])->nullable()->after('level');
            $table->enum('major', ['IPA', 'IPS', 'Bahasa', 'Umum'])->nullable()->after('class_level');
        });
    }

    public function down()
    {
        Schema::table('questions', function (Blueprint $table) {
            $table->dropColumn(['class_level', 'major']);
        });
    }
};