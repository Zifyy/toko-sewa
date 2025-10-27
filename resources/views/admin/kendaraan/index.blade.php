@extends('admin.layout.layout')

@section('content')
<div class="d-flex justify-content-between mb-3">
    <h3>Data Kendaraan</h3>
    <a href="{{ route('kendaraan.create') }}" class="btn btn-primary">+ Tambah Kendaraan</a>
</div>

<table class="table table-bordered table-striped">
    <thead class="table-dark">
        <tr>
            <th>No</th>
            <th>Nama</th>
            <th>Merk</th>
            <th>Kategori</th>
            <th>Tahun</th>
            <th>Status</th>
            <th>Gambar</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($kendaraan as $k)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $k->nama_kendaraan }}</td>
            <td>{{ $k->merk }}</td>
            <td>{{ $k->kategori->nama_kategori ?? '-' }}</td>
            <td>{{ $k->tahun }}</td>
            <td>{{ ucfirst($k->status) }}</td>
            <td>
                @if($k->gambar)
                    <img src="{{ asset('uploads/kendaraan/'.$k->gambar) }}" width="70">
                @endif
            </td>
            <td>
                <a href="{{ route('kendaraan.edit', $k->id) }}" class="btn btn-warning btn-sm">Edit</a>
                <form action="{{ route('kendaraan.destroy', $k->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus kendaraan ini?')">
                    @csrf @method('DELETE')
                    <button class="btn btn-danger btn-sm">Hapus</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection
