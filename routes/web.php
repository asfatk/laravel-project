<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/beranda', function () {
    //return 'Hello World';
    return view('user.beranda');
});
Route::get('/tentang', function () {
    return view('user.tentang');
});
Route::get('/berita', function () {
    return view('user.berita');
});
Route::get('/event', function () {
    return view('user.event');
});
Route::get('/galeri', function () {
    return view('user.galeri');
});

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
// Route Group Middleware Auth untuk bagian backend Admin
Route::middleware(['auth'])->group(function () {

    Route::get('/admin/dashboard', function () {
        return view('admin.dashboard');
    });

});