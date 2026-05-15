<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('welcome');
});


// =====================
// ROUTING TANPA PARAMETER
// =====================

Route::get('/home', function () {
    return 'Halaman Home';
});

Route::get('/about', function () {
    return 'Halaman About';
});


// =====================
// ROUTING DENGAN PARAMETER
// =====================

Route::get('/user/{nama}', function ($nama) {
    return 'Halo ' . $nama;
});

Route::get('/produk/{id}', function ($id) {
    return 'Produk dengan ID: ' . $id;
});

Route::get('/kelas/{kelas}/mahasiswa/{nama}', function ($kelas, $nama) {
    return 'Mahasiswa ' . $nama . ' dari kelas ' . $kelas;
});