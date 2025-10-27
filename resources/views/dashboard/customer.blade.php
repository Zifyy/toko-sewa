<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Pelanggan - Toko Sewa</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">

    <div class="container mt-5 text-center">
        <h1>Halo, {{ $user->name }} 👋</h1>
        <h3>Selamat datang di Toko Sewa Kendaraan</h3>
        <hr>
        <a href="{{ url('/rental') }}" class="btn btn-primary">Lihat Daftar Kendaraan</a>
        <br><br>
        <a href="{{ route('logout') }}" class="btn btn-danger">Logout</a>
    </div>

</body>
</html>
