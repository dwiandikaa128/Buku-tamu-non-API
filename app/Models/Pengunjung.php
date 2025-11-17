<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pengunjung extends Model
{
    use HasFactory;
    
    protected $table = 'pengunjung';

    // PASTIKAN SEMUA NAMA FIELD FORM ADA DI SINI
    protected $fillable = [
    'tanggal',
    'nama',
    'no_tlp',
    // HAPUS 'alamat' DI SINI
    'asal_instansi',
    'keperluan',
];
}