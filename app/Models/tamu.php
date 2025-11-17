<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tamu extends Model
{
    use HasFactory;

    // Menetapkan nama tabel yang benar sesuai database Anda
    protected $table = 'pengunjung';

    // Menentukan kolom mana saja yang boleh diisi (mass assignment)
    protected $fillable = [
        // Sesuaikan dengan nama kolom di tabel Anda
        'tanggal_hari_ini', 
        'nama', 
        'no_hp', 
        'instansi', // Di form Anda 'asal_instansi', di DB 'instansi'
        'keperluan'
    ];
    
    // Nonaktifkan timestamps bawaan (created_at dan updated_at)
    // Jika Anda tidak memilikinya di tabel 'input_data_user'
    public $timestamps = false; 
}