<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pengunjung; // Wajib: Import Model yang baru kita buat

class BukuTamuController extends Controller
{
    // Method untuk menampilkan form
    public function index()
    {
        // Sesuaikan dengan nama file blade Anda, misalnya 'form' di dalam folder 'bukutamu'
        return view('tamu'); 
    }

    // Method untuk memproses dan menyimpan data dari form
    public function store(Request $request)
    {
   // 1. Validasi Data Input
$request->validate([
    'tanggal'       => 'required|date',
    'nama'          => 'required|string|max:150',
    'no_tlp'        => 'required|string|max:30',
    // HAPUS BARIS 'alamat' DI SINI
    'asal_instansi' => 'required|string|max:150',
    'keperluan'     => 'required|string',
]);

// 2. Simpan Data ke Database menggunakan Model Pengunjung
Pengunjung::create([
    'tanggal'       => $request->tanggal,
    'nama'          => $request->nama,
    'no_tlp'        => $request->no_tlp,
    // HAPUS BARIS 'alamat' DI SINI
    'asal_instansi' => $request->asal_instansi,
    'keperluan'     => $request->keperluan,
]);
// 3. Redirect ke halaman form lagi (atau ke halaman sukses)
    // Gunakan nama route 'bukutamu.index' (dari Solusi 1 sebelumnya)
    return redirect()->route('bukutamu.index')->with('success', 'Data kunjungan berhasil disimpan! Terima kasih.');
    }
}