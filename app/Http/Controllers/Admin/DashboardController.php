<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index() {
        // Ambil data total siswa, guru, dll untuk ditampilkan di dashboard
        $totalSiswa = \App\Models\Siswa::count();
        $totalGuru = \App\Models\User::where('role', 'guru')->count();
        return view('admin.dashboard', compact('totalSiswa', 'totalGuru'));
    }

}
