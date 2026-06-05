<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BukuController; // Deklarasi lokasi Controller

Route::get('/', function () {
    return view('welcome');
});

// Jalur komunikasi otomatis untuk seluruh operasi CRUD
Route::resource('/buku', BukuController::class);
