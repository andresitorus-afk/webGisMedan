<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\UploadController;

// Route untuk menerima data dari Flutter (PINTU MASUK)
Route::post('/upload-place', [UploadController::class, 'storeFromMobile']);

// Route untuk mengirim data ke Peta Web (PINTU KELUAR)
Route::get('/places', [UploadController::class, 'getPlaces']);
// Route untuk MENGHAPUS data
Route::delete('/places/{id}', [UploadController::class, 'destroy']);