<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\MapelController;
use App\Http\Controllers\PengampuController;
use App\Http\Controllers\GuruController;


/*
|--------------------------------------------------------------------------
| Public Route
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return view('welcome');
});

/*
|--------------------------------------------------------------------------
| Dashboard Redirect (SETELAH LOGIN)
|--------------------------------------------------------------------------
*/
Route::get('/dashboard', function () {
    $role = auth()->user()->role;

    if ($role === 'admin') {
        return redirect()->route('admin.dashboard');
    } elseif ($role === 'guru') {
        return redirect()->route('guru.dashboard');
    } else {
        return redirect()->route('user.dashboard');
    }
})->middleware('auth')->name('dashboard');

/*
|--------------------------------------------------------------------------
| ADMIN ROUTES (Dashboard + CRUD)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')   // otomatis semua route diawali /admin
    ->name('admin.')    // otomatis route name admin.*
    ->group(function () {

    // Dashboard Admin
    Route::view('/dashboard', 'admin.dashboard')->name('dashboard');

    // CRUD Users, Mapel, Pengampu (tanpa show karena modal)
    Route::resource('/users', UserController::class)->except(['show']);
    Route::resource('/mapel', MapelController::class)->except(['show']);
    Route::resource('/pengampu', PengampuController::class)->except(['show']);
});

/*
|--------------------------------------------------------------------------
| GURU ROUTES
|--------------------------------------------------------------------------
*/
Route::middleware(['auth','role:guru'])->prefix('guru')->name('guru.')->group(function(){
    Route::get('/dashboard', [GuruController::class,'dashboard'])->name('dashboard');

    // List mapel
    Route::get('/input-nilai', [GuruController::class,'inputNilai'])->name('input-nilai');

    // Halaman nilai per mapel
    Route::get('/mapel/{mapel}/nilai', [GuruController::class,'nilaiMapel'])->name('mapel.nilai');

    // CRUD Nilai
    Route::post('/nilai', [GuruController::class,'storeNilai'])->name('nilai.store');
    Route::put('/nilai/{nilai}', [GuruController::class,'updateNilai'])->name('nilai.update');
    Route::delete('/nilai/{nilai}', [GuruController::class,'destroyNilai'])->name('nilai.destroy');
});



/*
|--------------------------------------------------------------------------
| USER ROUTES
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:user'])->prefix('user')->name('user.')->group(function () {
    Route::view('/dashboard', 'user.dashboard')->name('dashboard');
});

/*
|--------------------------------------------------------------------------
| Profile (Breeze)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

/*
|--------------------------------------------------------------------------
| Auth Routes (Breeze)
|--------------------------------------------------------------------------
*/
require __DIR__.'/auth.php';
