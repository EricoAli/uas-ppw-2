<?php

namespace App\Http\Controllers;

use App\Models\Pekerjaan;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        // Ambil semua data pekerjaan n jumlah pegawainy
        // withCount('pegawai') otomatis membuat atribut 'pegawai_count'
        $data = Pekerjaan::withCount('pegawai')->get();

        // Pisahin data untuk sumbu X (Label) dan sumbu Y (Data Angka)
        $labels = $data->pluck('nama');          // Contoh: ['Manager', 'Staff', 'IT']
        $counts = $data->pluck('pegawai_count'); // Contoh: [1, 2, 3]

        return view('home', compact('labels', 'counts'));
    }
}