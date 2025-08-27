<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        // Guru hanya bisa melihat mapel yang diajarnya
        $mapels = Auth::user()->mapel; // Menggunakan relasi yang sudah dibuat
        return view('guru.dashboard', compact('mapels'));
    }
}
