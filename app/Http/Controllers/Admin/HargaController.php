<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Harga;
use App\Models\Kendaraan;
use Illuminate\Http\Request;

class HargaController extends Controller
{
    public function index()
    {
        $harga = Harga::with('kendaraan')->get();
        return view('admin.harga.index', compact('harga'));
    }

    public function create()
    {
        $kendaraan = Kendaraan::all();
        return view('admin.harga.create', compact('kendaraan'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_kendaraan' => 'required|exists:kendaraan,id',
            'harga_per_hari' => 'required|numeric|min:0',
            'stok' => 'required|integer|min:0',
        ]);

        Harga::create($request->all());
        return redirect()->route('harga.index')->with('success', 'Harga berhasil ditambahkan!');
    }

    public function edit(Harga $harga)
    {
        $kendaraan = Kendaraan::all();
        return view('admin.harga.edit', compact('harga', 'kendaraan'));
    }

    public function update(Request $request, Harga $harga)
    {
        $request->validate([
            'id_kendaraan' => 'required|exists:kendaraan,id',
            'harga_per_hari' => 'required|numeric|min:0',
            'stok' => 'required|integer|min:0',
        ]);

        $harga->update($request->all());
        return redirect()->route('harga.index')->with('success', 'Harga berhasil diperbarui!');
    }

    public function destroy(Harga $harga)
    {
        $harga->delete();
        return redirect()->route('harga.index')->with('success', 'Harga berhasil dihapus!');
    }
}
