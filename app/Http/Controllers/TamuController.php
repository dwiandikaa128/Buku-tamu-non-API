<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class TamuController extends Controller
{
    public function showForm()
{
    // Akan merender file resources/views/tamu.blade.php
    return view('tamu');
}
}
