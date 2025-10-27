@extends('admin.layout.layout')

@section('content')
<div class="d-flex justify-content-between mb-3">
    <h3>Data Harga Kendaraan</h3>
    <a href="{{ route('harga.create') }}" class="btn btn-primary">+ Tambah Harga</a>
</div>

<table class="table table-bordered table-striped">
    <thead class="table-dark">
        <tr>
            <th>No</th>
            <th>Kendaraan</th>
            <th>Harga/Hari</th>
            <th>Stok</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($harga as $h)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $h->kendaraan->nama_kendaraan ?? '-' }}</td>
            <td>Rp {{ number_format($h->harga_per_hari, 0, ',', '.') }}</td>
            <td>{{ $h->stok }}</td>
            <td>
                <a href="{{ route('harga.edit', $h->id) }}" class="btn btn-warning btn-sm">Edit</a>
                <form action="{{ route('harga.destroy', $h->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin hapus data ini?')">
                    @csrf @method('DELETE')
                    <button class="btn btn-danger btn-sm">Hapus</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection
