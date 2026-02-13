<?php

namespace App\Http\Controllers;

class HomeController extends Controller
{
    public function welcome()
    {
        return view('welcome');
    }

    public function ShowProfilPage()
    {
        return view('profil');
    }

    public function ShowCekDataPage()
    {
        return view('cek_data');
    }

    public function ShowDataKelurahanPage()
    {
        return view('data_kelurahan');
    }

    public function ShowKontakPage()
    {
        return view('kontak');
    }

    public function ShowParawisataPage()
    {
        return view('parawisata');
    }

    public function ShowPengaduanPage()
    {
        return view('pengaduan');
    }

    public function ShowPublikasiPage()
    {
        return view('publikasi');
    }

    public function ShowSuratOnlinePage()
    {
        return view('surat_online');
    }

    public function ShowUmkmPage()
    {
        return view('umkm');
    }
}
