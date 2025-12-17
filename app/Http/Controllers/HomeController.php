<?php

namespace App\Http\Controllers;

use App\Models\Pekerjaan; // Jangan lupa import model ini
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        // Ambil semua data pekerjaan beserta jumlah pegawainya
        // withCount('pegawai') akan otomatis membuat atribut 'pegawai_count'
        $data = Pekerjaan::withCount('pegawai')->get();

        // Pisahkan data untuk sumbu X (Label) dan sumbu Y (Data Angka)
        $labels = $data->pluck('nama');          // Contoh: ['Manager', 'Staff', 'IT']
        $counts = $data->pluck('pegawai_count'); // Contoh: [5, 10, 3]

        return view('home', compact('labels', 'counts'));
    }
}