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
        Schema::create('pegawais', function (Blueprint $table) {
            $table->id();
            
            // --- Kolom yang Ditambahkan ---
            $table->string('nama'); // Nama lengkap pegawai (Wajib diisi)
            $table->string('jabatan')->nullable(); // Jabatan pegawai (Opsional)
            
            // Kolom untuk menyimpan Chat ID Telegram
            $table->string('telegram_chat_id')->nullable()->unique(); 
            // 'nullable()' = Boleh kosong (jika ada pegawai yang tidak punya Telegram)
            // 'unique()' = Memastikan Chat ID tidak duplikat
            // -----------------------------
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pegawais');
    }
};