<?php

use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'welcome']);
Route::get('/profil', [HomeController::class, 'ShowProfilPage']);
Route::get('/cek-data', [HomeController::class, 'ShowCekDataPage']);
Route::get('/data-kelurahan', [HomeController::class, 'ShowDataKelurahanPage']);
Route::get('/kontak', [HomeController::class, 'ShowKontakPage']);
Route::get('/parawisata', [HomeController::class, 'ShowParawisataPage']);
Route::get('/pengaduan', [HomeController::class, 'ShowPengaduanPage']);
Route::get('/publikasi', [HomeController::class, 'ShowPublikasiPage']);
Route::get('/surat-online', [HomeController::class, 'ShowSuratOnlinePage']);
Route::get('/umkm', [HomeController::class, 'ShowUmkmPage']);
