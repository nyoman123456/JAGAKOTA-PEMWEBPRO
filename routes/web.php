<?php
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ReportController; // Pindahkan semua use ke atas agar rapi
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// --- AUTH SECTION ---

Route::get('/', function () {
    return view('login');
});
Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
Route::put('/profile/update', [ProfileController::class, 'update'])->name('profile.update');
// HAPUS: Bagian ini duplikat dengan baris di bawahnya
// Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
// Route::post('/login', [AuthController::class, 'login']);

Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);

// TAMBAH: Sebaiknya gunakan Controller untuk Register jika ada logikanya nanti
Route::get('/register', function () {
    return view('register');
})->name('register');

// TAMBAH: Rute Logout sangat penting
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// --- PUBLIC SECTION (TANPA AUTH) ---
// Rute untuk melihat laporan (bisa diakses tanpa login)
Route::get('/laporan', [ReportController::class, 'index'])->name('laporan.index');
Route::get('/laporan/{id}', [ReportController::class, 'show'])->name('laporan.show');

// --- USER SECTION (DILINDUNGI AUTH) ---

Route::middleware('auth')->group(function () {
    
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    // Rute Buat Laporan
  Route::get('/buat-laporan', [ReportController::class, 'create'])->name('laporan.create');

// Jalur untuk memproses penyimpanan laporan
Route::post('/laporan/store', [ReportController::class, 'store'])->name('laporan.store');

    // Profile & Leaderboard
    Route::get('/profile', function () { return view('profile'); })->name('profile');
    // Rute untuk menampilkan halaman edit
Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');

// Rute untuk memproses update (Ini yang menyebabkan error jika tidak ada)
Route::put('/profile/update', [ProfileController::class, 'update'])->name('profile.update');
Route::get('/profile/riwayat', [ProfileController::class, 'riwayat'])->name('profile.riwayat');
    Route::get('/leaderboard', function () { return view('leaderboard'); });
});


// --- ADMIN SECTION ---
// TAMBAH: Sebaiknya kelompokkan admin agar bisa diberi middleware khusus admin nanti
Route::prefix('admin')->group(function () {
    Route::get('/dashboard', function () { return view('admin_dashboard'); });
    Route::get('/laporan', function () { return view('admin_laporan'); });
    Route::get('/progress', function () { return view('admin_progress'); });
});