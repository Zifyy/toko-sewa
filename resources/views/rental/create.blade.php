@extends('admin.layout.layout')

@section('content')
<h3>Sewa Kendaraan: {{ $kendaraan->nama_kendaraan }}</h3>

<div class="card p-4">
    <p><strong>Harga per hari:</strong> Rp {{ number_format($kendaraan->harga->harga_per_hari, 0, ',', '.') }}</p>
    <p><strong>Stok:</strong> {{ $kendaraan->harga->stok }}</p>

    <form action="{{ route('rental.store') }}" method="POST">
        @csrf
        <input type="hidden" name="id_kendaraan" value="{{ $kendaraan->id }}">

        <div class="mb-3">
            <label>Tanggal Mulai</label>
            <input type="date" name="tanggal_mulai" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Tanggal Selesai</label>
            <input type="date" name="tanggal_selesai" class="form-control" required>
        </div>

        <button type="submit" class="btn btn-success">Sewa Sekarang</button>
        <a href="{{ url('/rental') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection
