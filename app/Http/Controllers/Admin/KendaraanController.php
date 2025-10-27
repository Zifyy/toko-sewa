<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kendaraan;
use App\Models\Kategori;
use Illuminate\Http\Request;

class KendaraanController extends Controller
{
    public function index()
    {
        $kendaraan = Kendaraan::with('kategori')->get();
        return view('admin.kendaraan.index', compact('kendaraan'));
    }

    public function create()
    {
        $kategori = Kategori::all();
        return view('admin.kendaraan.create', compact('kategori'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_kategori' => 'required|exists:kategori,id',
            'nama_kendaraan' => 'required|string|max:255',
            'merk' => 'required|string|max:255',
            'plat_nomor' => 'required|string|unique:kendaraan,plat_nomor',
            'tahun' => 'required|integer',
            'status' => 'required',
            'gambar' => 'nullable|image|mimes:jpg,png,jpeg|max:2048',
            'deskripsi' => 'nullable|string',
        ]);

        $data = $request->all();

        if ($request->hasFile('gambar')) {
            $file = $request->file('gambar');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/kendaraan'), $filename);
            $data['gambar'] = $filename;
        }

        Kendaraan::create($data);
        return redirect()->route('kendaraan.index')->with('success', 'Kendaraan berhasil ditambahkan!');
    }

    public function edit(Kendaraan $kendaraan)
    {
        $kategori = Kategori::all();
        return view('admin.kendaraan.edit', compact('kendaraan', 'kategori'));
    }

    public function update(Request $request, Kendaraan $kendaraan)
    {
        $request->validate([
            'id_kategori' => 'required|exists:kategori,id',
            'nama_kendaraan' => 'required|string|max:255',
            'merk' => 'required|string|max:255',
            'tahun' => 'required|integer',
            'status' => 'required',
            'gambar' => 'nullable|image|mimes:jpg,png,jpeg|max:2048',
            'deskripsi' => 'nullable|string',
        ]);

        $data = $request->all();

        if ($request->hasFile('gambar')) {
            $file = $request->file('gambar');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/kendaraan'), $filename);
            $data['gambar'] = $filename;
        }

        $kendaraan->update($data);
        return redirect()->route('kendaraan.index')->with('success', 'Data kendaraan berhasil diperbarui!');
    }

    public function destroy(Kendaraan $kendaraan)
    {
        if ($kendaraan->gambar && file_exists(public_path('uploads/kendaraan/' . $kendaraan->gambar))) {
            unlink(public_path('uploads/kendaraan/' . $kendaraan->gambar));
        }
        $kendaraan->delete();
        return redirect()->route('kendaraan.index')->with('success', 'Kendaraan berhasil dihapus!');
    }
}
