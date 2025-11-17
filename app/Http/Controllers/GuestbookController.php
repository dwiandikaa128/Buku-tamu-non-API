<?php
namespace App\Http\Controllers;
use App\Exports\GuestbooksExport;
use Maatwebsite\Excel\Facades\Excel; // Pastikan Facade ini ada
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
// ...

class GuestbookController extends Controller
{
    // ...

    public function exportExcel()
    {
        $fileName = 'Data_Buku_Tamu_' . now()->format('Ymd_His') . '.xlsx';
        
        // Memanggil class Export yang dibuat manual
        return Excel::download(new GuestbooksExport, $fileName);
    }
}