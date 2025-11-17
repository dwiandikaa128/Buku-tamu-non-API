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
        // Pastikan nama tabel adalah 'pengunjung'
        Schema::create('pengunjung', function (Blueprint $table) {
            $table->id();
            // 1. Field untuk Tanggal
            $table->date('tanggal')->nullable(false);
            // 2. Field untuk Nama
            $table->string('nama', 150)->nullable(false);
            // 3. Field untuk Nomor Telepon
            $table->string('no_tlp', 30)->nullable(false);
            // 4. Field untuk Alamat
            $table->text('alamat')->nullable(false);
            // 5. Field untuk Asal Instansi
            $table->string('asal_instansi', 150)->nullable(false);
            // 6. Field untuk Keperluan
            $table->text('keperluan')->nullable(false);
            
            $table->timestamps(); // kolom created_at dan updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pengunjung');
    }
};