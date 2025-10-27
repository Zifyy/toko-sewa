<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Toko Sewa</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">

    <div class="container mt-5 text-center">
        <h1>Selamat Datang, {{ $user->name }} 👑</h1>
        <h3>Anda login sebagai <strong>Admin</strong></h3>
        <hr>
        <a href="{{ url('/admin/kendaraan') }}" class="btn btn-primary">Kelola Kendaraan</a>
        <a href="{{ url('/admin/kategori') }}" class="btn btn-success">Kelola Kategori</a>
        <a href="{{ url('/admin/harga') }}" class="btn btn-warning">Kelola Harga</a>
        <br><br>
        <a href="{{ route('logout') }}" class="btn btn-danger">Logout</a>
    </div>

</body>
</html>
