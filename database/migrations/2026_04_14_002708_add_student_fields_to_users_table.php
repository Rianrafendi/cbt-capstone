<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('nisn')->unique()->nullable()->after('email');
            $table->string('class')->nullable()->after('nisn');
            $table->string('phone')->nullable()->after('class');
            $table->text('address')->nullable()->after('phone');
            $table->enum('gender', ['L', 'P'])->nullable()->after('address');
            $table->enum('role', ['admin', 'student'])->default('student')->after('gender');
        });
    }

    public function down()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['nisn', 'class', 'phone', 'address', 'gender', 'role']);
        });
    }
};