<?php

use Illuminate\Database\Migrations\Migration; // <--- BARIS INI DITAMBAHKAN
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->rememberToken();
            $table->timestamps();
        });

        // Hapus atau sesuaikan jika file Anda memiliki fungsi down()
        // public function down(): void
        // {
        //    Schema::dropIfExists('users');
        // }
    }
};