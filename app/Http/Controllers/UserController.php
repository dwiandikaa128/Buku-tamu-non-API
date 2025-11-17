<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
// Tambahkan Model untuk Guestbook jika diperlukan, misalnya:
// use App\Models\Guestbook; 

class UserController extends Controller
{
    public function index()
    {
        $users = User::paginate(10); 
        
        // 1. Tambahkan variabel statistik (seperti yang sudah Anda lakukan)
        $visitorCountMonth = 0; 
        $visitorCountYear = 0;   
        
        // 2. Tambahkan variabel $guestbooks yang dibutuhkan oleh tabel di dashboard/index.blade.php
        // Kita berikan array kosong agar loop @foreach tidak error
        $guestbooks = collect([]); 
        
        // Kirim semua variabel
        return view('pengguna.index', compact('users', 'visitorCountMonth', 'visitorCountYear', 'guestbooks'));
    }

    // ...
}