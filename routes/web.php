<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UkmController;


Route::get('/login', [UkmController::class, 'showLogin'])->name('login');
Route::post('/login', [UkmController::class, 'login'])->name('login.auth');
Route::post('/logout', [UkmController::class, 'logout'])->name('logout');


Route::middleware(['auth'])->group(function () {
    
   
    Route::get('/', [UkmController::class, 'index'])->name('dashboard');
    

    Route::post('/mahasiswa/store', [UkmController::class, 'storeMahasiswa'])->name('mahasiswa.store');
    Route::put('/mahasiswa/update/{id}', [UkmController::class, 'updateMahasiswa'])->name('mahasiswa.update');
    Route::delete('/mahasiswa/delete/{id}', [UkmController::class, 'destroyMahasiswa'])->name('mahasiswa.destroy');


    Route::post('/ukm/store', [UkmController::class, 'storeUkm'])->name('ukm.store');
    Route::put('/ukm/update/{id}', [UkmController::class, 'updateUkm'])->name('ukm.update');
    Route::delete('/ukm/delete/{id}', [UkmController::class, 'destroyUkm'])->name('ukm.destroy');

    Route::post('/pendaftaran/store', [UkmController::class, 'storePendaftaran'])->name('pendaftaran.store');
    Route::delete('/pendaftaran/delete/{id}', [UkmController::class, 'destroyPendaftaran'])->name('pendaftaran.delete');
    

    Route::get('/cetak-data', [UkmController::class, 'cetak'])->name('cetak');
    Route::get('/export-excel', [UkmController::class, 'exportExcel'])->name('export');
});