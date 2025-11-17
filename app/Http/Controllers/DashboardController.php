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
    public function index()
    {
        // 1. Menghitung Statistik Pengunjung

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
        // Karena data buku tamu pasti bertambah, jumlah pengunjung tahun ini 
        // bisa saja dihitung dari awal tahun
        $visitorCountYear = Guestbook::whereBetween('tanggal', [$startOfYear, $endOfYear])
                                   ->count();

        // 2. Mengambil Data Buku Tamu untuk Tabel (dengan Pagination)

        // Ambil data buku tamu terbaru, maksimal 10 data per halaman (sesuai permintaan)
        $guestbooks = Guestbook::orderBy('tanggal', 'desc') // Urutkan dari yang terbaru
                               ->paginate(10); // Maksimal 10 data per halaman

        // 3. Kirim semua data ke View
        return view('dashboard.index', compact('visitorCountMonth', 'visitorCountYear', 'guestbooks'));

        
    }
}
