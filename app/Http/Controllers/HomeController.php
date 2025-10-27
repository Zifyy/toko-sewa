<?php

namespace App\Http\Controllers;

use App\Models\Kendaraan;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        // Ambil kendaraan yang status-nya "tersedia"
        $kendaraan = Kendaraan::with(['harga', 'kategori'])
            ->where('status', 'tersedia')
            ->get();

        return view('home', compact('kendaraan'));
    }
}
