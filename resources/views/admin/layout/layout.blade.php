<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin | Sewa Kendaraan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
  <div class="container">
    <a class="navbar-brand" href="#">Sewa Kendaraan</a>
    <ul class="navbar-nav ms-auto">
      <li class="nav-item"><a href="{{ route('kategori.index') }}" class="nav-link">Kategori</a></li>
      <li class="nav-item"><a href="{{ route('kendaraan.index') }}" class="nav-link">Kendaraan</a></li>
      <li class="nav-item"><a href="{{ route('harga.index') }}" class="nav-link">Harga</a></li>
    </ul>
  </div>
</nav>

<div class="container">
    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @yield('content')
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
