<?php


use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;

Route::get('/', [HomeController::class, 'ShowProfilPage']);
Route::get('/cek-data', [HomeController::class, 'ShowCekDataPage']);
Route::get('/data-kelurahan', [HomeController::class, 'ShowDataKelurahanPage']);
Route::get('/kontak', [HomeController::class, 'ShowKontakPage']);
Route::get('/parawisata', [HomeController::class, 'ShowParawisataPage']);
Route::get('/pengaduan', [HomeController::class, 'ShowPengaduanPage']);
Route::get('/publikasi', [HomeController::class, 'ShowPublikasiPage']);
Route::get('/surat-online', [HomeController::class, 'ShowSuratOnlinePage']);
Route::get('/umkm', [HomeController::class, 'ShowUmkmPage']);