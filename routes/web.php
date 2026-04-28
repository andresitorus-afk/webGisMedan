<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\MapController;

// URL untuk membuka halaman peta
Route::get('/peta', [MapController::class, 'index']);