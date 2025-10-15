<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

Auth::routes();
Auth::routes(['register' => false]);

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
Route::resource('siswa', 'SiswaController')->middleware('auth');
Route::resource('kategori', 'KategoriController')->middleware('auth');
Route::resource('pelaporan', 'PelaporanController');
Route::resource('aspirasi', 'AspirasiController')->middleware('auth');
Route::get('/profile', 'PelaporanController@profile');
Route::get('/data', 'PelaporanController@search');
