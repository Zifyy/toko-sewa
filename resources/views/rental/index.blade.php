@extends('admin.layout.layout')

@section('content')
<h3>Daftar Rental Kendaraan</h3>

<table class="table table-bordered">
    <thead class="table-dark">
        <tr>
            <th>No</th>
            <th>Kendaraan</th>
            <th>Penyewa</th>
            <th>Tgl Mulai</th>
            <th>Tgl Selesai</th>
            <th>Total Harga</th>
            <th>Status</th>
            <th>Aksi (Admin)</th>
        </tr>
    </thead>
    <tbody>
        @foreach($rentals as $r)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $r->kendaraan->nama_kendaraan }}</td>
            <td>{{ $r->user->name ?? '-' }}</td>
            <td>{{ $r->tanggal_mulai }}</td>
            <td>{{ $r->tanggal_selesai }}</td>
            <td>Rp {{ number_format($r->total_harga, 0, ',', '.') }}</td>
            <td>
                <span class="badge bg-{{ $r->status == 'pending' ? 'warning' : ($r->status == 'done' ? 'success' : 'secondary') }}">
                    {{ ucfirst($r->status) }}
                </span>
            </td>
            <td>
                <form action="{{ route('rental.updateStatus', $r->id) }}" method="POST">
                    @csrf
                    <select name="status" class="form-select form-select-sm d-inline-block w-auto">
                        <option value="pending" {{ $r->status == 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="done" {{ $r->status == 'done' ? 'selected' : '' }}>Done</option>
                        <option value="tersedia" {{ $r->status == 'tersedia' ? 'selected' : '' }}>Tersedia</option>
                    </select>
                    <button type="submit" class="btn btn-sm btn-primary">Ubah</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection
