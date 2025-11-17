<?php

// app/Models/Guestbook.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Guestbook extends Model
{
    use HasFactory;

    // Pastikan nama tabel benar, jika Anda menggunakan nama default laravel (plural: guestbooks)
    protected $table = 'pengunjung'; 

    // Kolom-kolom yang boleh diisi
    protected $fillable = [
        'tanggal', 
        'nama', 
        'no_tlp', 
        'asal_instansi', 
        'keperluan'
    ];
}