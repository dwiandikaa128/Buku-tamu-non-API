<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pengunjung; // Model untuk menyimpan data tamu
use Telegram\Bot\Laravel\Facades\Telegram; // PENTING: Import Facade Telegram

class BukuTamuController extends Controller
{
    /**
     * Array statis untuk menyimpan pemetaan Nama Pegawai ke Chat ID Telegram.
     * GANTI '123456789' dan '987654321' DENGAN CHAT ID ASLI.
     * Value (Nama Pegawai) harus SAMA PERSIS dengan tag <option value=""> di form HTML.
     */
    protected $employeeChats = [
        'I Kadek Dwi Andika' => '7953400918', // Ganti dengan Chat ID Kadek
      
        // Tambahkan semua pegawai di sini
    ];

    // Method untuk menampilkan form
    public function index()
    {
        // Asumsi form Anda tidak membutuhkan data pegawai dari database untuk sementara
        return view('tamu'); 
    }

    // Method untuk memproses dan menyimpan data dari form
    public function store(Request $request)
    {
        // 1. Validasi Data Input
        $validatedData = $request->validate([
            'tanggal'         => 'required|date',
            'nama'            => 'required|string|max:150',
            'no_tlp'          => 'required|string|max:30',
            'asal_instansi'   => 'required|string|max:150',
            'keperluan'       => 'required|string',
            // VALIDASI PENTING: Pastikan input tujuan_bertemu ada
            'tujuan_bertemu'  => 'required|string', 
        ]);

        // 2. Simpan Data Tamu ke Database menggunakan Model Pengunjung
        Pengunjung::create([
            'tanggal'         => $validatedData['tanggal'],
            'nama'            => $validatedData['nama'],
            'no_tlp'          => $validatedData['no_tlp'],
            'asal_instansi'   => $validatedData['asal_instansi'],
            'keperluan'       => $validatedData['keperluan'],
            // Jika ada kolom 'tujuan_bertemu' di tabel pengunjung, tambahkan di sini:
            // 'tujuan_bertemu' => $validatedData['tujuan_bertemu'], 
        ]);


        // 3. LOGIKA PENGIRIMAN NOTIFIKASI TELEGRAM
        
        $targetEmployeeName = $validatedData['tujuan_bertemu'];
        // Mengambil Chat ID dari array statis. Jika nama tidak ditemukan, nilainya null.
        $chatId = $this->employeeChats[$targetEmployeeName] ?? null; 

        if ($chatId) {
            
            // SUSUN PESAN TELEGRAM
            $message = "🔔 *NOTIFIKASI TAMU BARU* 🔔\n\n"
                     . "Kepada: *{$targetEmployeeName}*\n\n"
                     . "Anda memiliki tamu yang ingin bertemu di lobi BDI Denpasar.\n\n"
                     . "➖➖➖ DATA TAMU ➖➖➖\n"
                     . "*Nama Tamu:* " . $validatedData['nama'] . "\n"
                     . "*Nomor HP:* " . $validatedData['no_tlp'] . "\n"
                     . "*Instansi:* " . $validatedData['asal_instansi'] . "\n"
                     . "*Keperluan:* " . $validatedData['keperluan'] . "\n"
                     . "➖➖➖➖➖➖➖➖➖➖➖\n\n"
                     . "Mohon segera ke lobi untuk menyambut tamu Anda. Terima kasih.";

            try {
                // KIRIM PESAN KE CHAT ID TARGET
                Telegram::sendMessage([
                    'chat_id' => $chatId,
                    'text' => $message,
                    'parse_mode' => 'Markdown', // Untuk format teks tebal/bold
                ]);
                
            } catch (\Exception $e) {
                // Log error (penting untuk debugging jika telegram gagal terkirim)
                \Log::error("Gagal mengirim notifikasi Telegram ke {$targetEmployeeName} ({$chatId}). Error: " . $e->getMessage());
            }
        }
        
        // 4. Redirect ke halaman form lagi (atau ke halaman sukses)
        // Saya menambahkan with() untuk pesan sukses di notifikasi
        return redirect()->route('bukutamu.index')->with('success', 'Data kunjungan berhasil disimpan dan pegawai telah dinotifikasi!');
    }
}