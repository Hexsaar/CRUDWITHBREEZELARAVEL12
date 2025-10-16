<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
// ... bagian atas (use statements)

use App\Http\Controllers\StudentController; 
use App\Http\Controllers\TeacherController;
use App\Http\Controllers\InventoryController;

Route::resource('inventories', InventoryController::class);

Route::resource('teachers', TeacherController::class);

Route::middleware('auth')->group(function () {
    // Rute untuk CRUD Student
    Route::resource('students', StudentController::class);
    Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});
    
});

// Ini adalah rute root ('/') yang akan dilempar ke halaman login jika belum login, 
// dan ke dashboard/students jika sudah login.
// KITA AKAN UBAH INI DI LANGKAH 4!

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');



require __DIR__.'/auth.php';
