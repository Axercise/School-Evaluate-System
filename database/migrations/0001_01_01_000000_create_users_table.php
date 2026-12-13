<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('prefix', 50)->default('');
            $table->string('firstname', 100);
            $table->string('lastname', 100);
            $table->string('class', 20)->nullable()->index();
            $table->string('no', 10)->nullable();
            $table->string('first_pass_id', 20)->unique();
            $table->string('citizen_id_masked', 25)->nullable();
            $table->string('password');
            $table->enum('role', ['admin', 'teacher', 'student'])->default('student')->index();
            $table->rememberToken();
            $table->timestamps();

            $table->index(['role', 'class']);
        });

        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sessions');
        Schema::dropIfExists('users');
    }
};
