<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;

Route::get('/ping', fn () => response('PING', 200));

Route::view('/', 'dashboard')->name('dashboard');
Route::view('/kasir', 'kasir')->name('kasir');
Route::view('/categories', 'categories')->name('categories');
Route::view('/reports', 'reports')->name('reports');

// ⬇️ INI WAJIB: aktifkan controller CRUD produk
Route::resource('products', ProductController::class);
