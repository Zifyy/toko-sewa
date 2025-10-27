<?php

namespace App\Http\Controllers;

use App\Models\Rental;
use App\Models\Kendaraan;
use App\Models\Harga;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RentalController extends Controller
{
    public function index()
    {
        $rentals = Rental::with(['kendaraan', 'user'])->orderByDesc('id')->get();
        return view('rental.index', compact('rentals'));
    }

    public function create($id_kendaraan)
    {
        $kendaraan = Kendaraan::with('harga')->findOrFail($id_kendaraan);
        return view('rental.create', compact('kendaraan'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_kendaraan' => 'required|exists:kendaraan,id',
            'tanggal_mulai' => 'required|date|after_or_equal:today',
            'tanggal_selesai' => 'required|date|after:tanggal_mulai',
        ]);

        $kendaraan = Kendaraan::with('harga')->findOrFail($request->id_kendaraan);

        // Hitung total hari
        $totalHari = (strtotime($request->tanggal_selesai) - strtotime($request->tanggal_mulai)) / 86400;
        $totalHarga = $totalHari * $kendaraan->harga->harga_per_hari;

        $rental = Rental::create([
            'id_user' => Auth::id(), // nanti bisa diubah ke user login
            'id_kendaraan' => $request->id_kendaraan,
            'tanggal_mulai' => $request->tanggal_mulai,
            'tanggal_selesai' => $request->tanggal_selesai,
            'total_harga' => $totalHarga,
            'status' => 'pending',
        ]);

        // Ubah status kendaraan jadi pending
        $kendaraan->update(['status' => 'pending']);

        return redirect()->route('rental.index')->with('success', 'Pemesanan berhasil! Menunggu konfirmasi admin.');
    }

    public function updateStatus(Request $request, $id)
    {
        $rental = Rental::findOrFail($id);
        $kendaraan = $rental->kendaraan;

        $rental->status = $request->status;
        $rental->save();

        // Sinkronkan status kendaraan
        if ($request->status == 'done') {
            $kendaraan->update(['status' => 'tidak tersedia']);
        } elseif ($request->status == 'tersedia') {
            $kendaraan->update(['status' => 'tersedia']);
        }

        return redirect()->back()->with('success', 'Status rental diperbarui!');
    }
}
