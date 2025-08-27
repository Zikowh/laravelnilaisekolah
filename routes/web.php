<?php
// routes/web.php
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// Controller untuk setiap role
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Guru\DashboardController as GuruDashboardController;
use App\Http\Controllers\Siswa\DashboardController as SiswaDashboardController;

Route::get('/', function () {
    return view('welcome');
});

Auth::routes();

// Redirect setelah login berdasarkan role
Route::get('/home', function() {
    $user = Auth::user();
    if ($user->role == 'admin') {
        return redirect()->route('admin.dashboard');
    } elseif ($user->role == 'guru') {
        return redirect()->route('guru.dashboard');
    } elseif ($user->role == 'siswa') {
        return redirect()->route('siswa.dashboard');
    } else {
        return redirect('/login');
    }
})->name('home');


// Grup Rute untuk ADMIN
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
    // Tambahkan rute CRUD untuk data siswa, guru, mapel di sini
    // Contoh: Route::resource('siswa', SiswaController::class);
});

// Grup Rute untuk GURU
Route::middleware(['auth', 'role:guru'])->prefix('guru')->name('guru.')->group(function () {
    Route::get('/dashboard', [GuruDashboardController::class, 'index'])->name('dashboard');
    // Tambahkan rute untuk input dan lihat nilai di sini
    // Contoh: Route::get('nilai/input/{mapel_id}', [NilaiController::class, 'create']);
});

// Grup Rute untuk SISWA
Route::middleware(['auth', 'role:siswa'])->prefix('siswa')->name('siswa.')->group(function () {
    Route::get('/dashboard', [SiswaDashboardController::class, 'index'])->name('dashboard');
    // Rute untuk melihat nilai
});