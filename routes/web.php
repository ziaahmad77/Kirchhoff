<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RangkaianController;

Route::get('/', function () {
    return view('home');
});

Route::get('/rangkaian', [RangkaianController::class, 'index'])->name('rangkaian.index');
Route::post('/rangkaian/hitung', [RangkaianController::class, 'hitung'])->name('rangkaian.hitung');
Route::post('/rangkaian/export-pdf', [RangkaianController::class, 'exportPdf'])->name('rangkaian.pdf');
Route::get('/rangkaian/riwayat', [RangkaianController::class, 'riwayat'])->name('rangkaian.riwayat');
Route::get('/rangkaian/riwayat/{id}', [RangkaianController::class, 'lihatRiwayat'])->name('rangkaian.riwayat.detail');