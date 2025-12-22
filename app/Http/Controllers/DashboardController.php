<?php

// app/Http/Controllers/DashboardController.php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Guestbook; // Impor Model Buku Tamu
use Carbon\Carbon; // Untuk memudahkan manipulasi tanggal
use App\Exports\GuestbookExport;
use Maatwebsite\Excel\Facades\Excel;


class DashboardController extends Controller
{
    /**
     * Tampilkan dashboard dan data buku tamu dengan kontrol paginasi.
     * * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\View\View
     */
    public function index(Request $request)
    {
        // 1. Menentukan Jumlah Data Per Halaman (per_page)
        
        // Daftar nilai yang diizinkan
        $allowedPerPages = [10, 25, 35, 50];
        
        // Ambil nilai 'per_page' dari request. 
        // Lakukan validasi: jika nilai tidak ada atau tidak valid, gunakan default 10.
        $perPage = $request->get('per_page');
        
        // Konversi ke integer dan cek apakah termasuk dalam daftar yang diizinkan
        $perPage = in_array((int)$perPage, $allowedPerPages) ? (int)$perPage : 10;


        // 2. Menghitung Statistik Pengunjung
        // ... (Kode statistik Anda tetap sama) ...

        // Ambil tanggal awal dan akhir bulan ini
        $startOfMonth = Carbon::now()->startOfMonth();
        $endOfMonth = Carbon::now()->endOfMonth();

        // Ambil tanggal awal dan akhir tahun ini
        $startOfYear = Carbon::now()->startOfYear();
        $endOfYear = Carbon::now()->endOfYear();

        // Hitung pengunjung bulan ini
        $visitorCountMonth = Guestbook::whereBetween('tanggal', [$startOfMonth, $endOfMonth])
                                     ->count();

        // Hitung pengunjung tahun ini
        $visitorCountYear = Guestbook::whereBetween('tanggal', [$startOfYear, $endOfYear])
                                    ->count();

        // 3. Mengambil Data Buku Tamu untuk Tabel (dengan Pagination)

        // Gunakan variabel $perPage yang sudah divalidasi dan ditentukan
        $guestbooks = Guestbook::orderBy('tanggal', 'desc') // Urutkan dari yang terbaru
                               ->paginate($perPage); 

        // 4. Kirim semua data ke View
        return view('dashboard.index', compact('visitorCountMonth', 'visitorCountYear', 'guestbooks'));

        
    }
    
    // Asumsi: Method exportExcel ada di sini, jika ada
    public function exportExcel()
    {
        // return Excel::download(new GuestbookExport, 'guestbooks.xlsx');
    }
}