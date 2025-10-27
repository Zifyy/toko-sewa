<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Toko Sewa Kendaraan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        header { background-color: #212529; color: white; padding: 2rem 0; text-align: center; }
        .card img { height: 180px; object-fit: cover; }
        footer { background-color: #212529; color: white; padding: 1rem 0; text-align: center; margin-top: 3rem; }
        section { padding: 3rem 0; }
        #tentang, #kontak { background-color: #fff; border-top: 1px solid #ddd; }
    </style>
</head>
<body>

    <!-- 🧭 Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold" href="{{ route('home') }}">🚗 TokoSewa</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item"><a class="nav-link active" href="#beranda">Beranda</a></li>
                    <li class="nav-item"><a class="nav-link" href="#kendaraan">Kendaraan</a></li>
                    <li class="nav-item"><a class="nav-link" href="#tentang">Tentang Kami</a></li>
                    <li class="nav-item"><a class="nav-link" href="#kontak">Kontak</a></li>
                </ul>
                <div class="d-flex">
                    <a href="{{ url('/login') }}" class="btn btn-outline-light me-2">Login</a>
                    <a href="{{ url('/register') }}" class="btn btn-warning text-dark">Daftar</a>
                </div>
            </div>
        </div>
    </nav>

    <!-- 🏠 Header -->
    <header id="beranda">
        <h1>Selamat Datang di Toko Sewa Kendaraan</h1>
        <p>Nikmati kenyamanan menyewa kendaraan favorit Anda dengan harga terjangkau dan pelayanan terbaik!</p>
    </header>

    <!-- 🚗 Daftar Kendaraan -->
    <section id="kendaraan" class="container">
        <h3 class="mb-4 text-center fw-bold">Daftar Kendaraan Tersedia</h3>

        <div class="row">
            @forelse($kendaraan as $item)
            <div class="col-md-4 mb-4">
                <div class="card shadow-sm h-100">
                    @if($item->gambar)
                        <img src="{{ asset('uploads/kendaraan/' . $item->gambar) }}" class="card-img-top" alt="{{ $item->nama_kendaraan }}">
                    @else
                        <img src="https://via.placeholder.com/350x180?text=Tidak+Ada+Gambar" class="card-img-top" alt="Gambar tidak tersedia">
                    @endif

                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title">{{ $item->nama_kendaraan }}</h5>
                        <p class="card-text flex-grow-1">
                            <strong>Kategori:</strong> {{ $item->kategori->nama_kategori ?? '-' }} <br>
                            <strong>Harga:</strong> Rp {{ number_format($item->harga->harga_per_hari ?? 0, 0, ',', '.') }}/hari
                        </p>
                        <a href="{{ route('rental.create', $item->id) }}" class="btn btn-primary mt-auto">Sewa Sekarang</a>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-12 text-center">
                <div class="alert alert-info">Belum ada kendaraan yang tersedia untuk disewa.</div>
            </div>
            @endforelse
        </div>
    </section>

    <!-- 💬 Tentang Kami -->
    <section id="tentang">
        <div class="container">
            <h3 class="text-center fw-bold mb-4">Tentang Kami</h3>
            <div class="row align-items-center">
                <div class="col-md-6">
                    <p>
                        <strong>Toko Sewa Kendaraan</strong> adalah layanan rental kendaraan berbasis web 
                        yang menyediakan berbagai jenis kendaraan mulai dari roda dua hingga roda empat. 
                        Kami berkomitmen untuk memberikan pengalaman sewa yang aman, cepat, dan terpercaya.
                    </p>
                    <p>
                        Dengan sistem online, Anda dapat melihat daftar kendaraan tersedia, melakukan pemesanan,
                        dan melacak status sewa Anda kapan saja dan di mana saja.
                    </p>
                </div>
                <div class="col-md-6 text-center">
                    <img src="https://img.freepik.com/free-vector/car-rental-concept-illustration_114360-9104.jpg" 
                         alt="Tentang Kami" class="img-fluid rounded shadow">
                </div>
            </div>
        </div>
    </section>

    <!-- ☎️ Kontak -->
    <section id="kontak" class="bg-light">
        <div class="container">
            <h3 class="text-center fw-bold mb-4">Hubungi Kami</h3>
            <div class="row justify-content-center">
                <div class="col-md-6">
                    <div class="card shadow-sm">
                        <div class="card-body">
                            <p><strong>Alamat:</strong> Jl. Merdeka No. 123, Bandung, Jawa Barat</p>
                            <p><strong>Telepon:</strong> +62 812 3456 7890</p>
                            <p><strong>Email:</strong> info@tokosewa.com</p>
                            <hr>
                            <form>
                                <div class="mb-3">
                                    <label>Nama</label>
                                    <input type="text" class="form-control" placeholder="Masukkan nama Anda">
                                </div>
                                <div class="mb-3">
                                    <label>Pesan</label>
                                    <textarea class="form-control" rows="3" placeholder="Tulis pesan..."></textarea>
                                </div>
                                <button class="btn btn-primary w-100" type="button">Kirim Pesan</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ⚙️ Footer -->
    <footer>
        <small>© {{ date('Y') }} Toko Sewa Kendaraan | Semua Hak Dilindungi</small>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
