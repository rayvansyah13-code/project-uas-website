<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menu Dessert - Dessert Store</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #fffaf5;
            color: #493126;
            font-family: Arial, sans-serif;
        }

        .navbar {
            background: white;
        }

        .navbar-brand {
            color: #8b4513;
            font-size: 25px;
            font-weight: bold;
        }

        .section-title {
            color: #6b3825;
            font-weight: bold;
        }

        .dessert-card {
            border: none;
            border-radius: 15px;
            overflow: hidden;
            height: 100%;
            transition: 0.3s;
        }

        .dessert-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.12);
        }

        .dessert-img {
            width: 100%;
            height: 220px;
            object-fit: cover;
        }

        .price {
            color: #a0522d;
            font-weight: bold;
            font-size: 18px;
        }

        .btn-dessert {
            background: #8b4513;
            color: white;
            border-radius: 25px;
            padding: 10px 20px;
        }

        .btn-dessert:hover {
            background: #63300f;
            color: white;
        }

        footer {
            background: #493126;
            color: white;
            padding: 25px;
        }
    </style>
</head>

<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg shadow-sm sticky-top">
    <div class="container">

        <a class="navbar-brand" href="{{ route('home') }}">
            Dessert Store
        </a>

        <button class="navbar-toggler" type="button"
                data-bs-toggle="collapse" data-bs-target="#navbarMenu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarMenu">
            <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-3">

                <li class="nav-item">
                    <a class="nav-link" href="{{ route('home') }}">Beranda</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link active fw-bold" href="{{ route('menu') }}">Menu Dessert</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="{{ route('about') }}">Tentang Kami</a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('login') }}" class="btn btn-dessert">
                        Login Admin
                    </a>
                </li>

            </ul>
        </div>
    </div>
</nav>

<!-- DAFTAR MENU -->
<section class="container py-5">

    <div class="text-center mb-5">
        <h2 class="section-title">Semua Menu Dessert</h2>
        <p class="text-muted">
            Jelajahi berbagai pilihan dessert favorit kami.
        </p>
    </div>

    <div class="row g-4">

        @forelse($desserts as $dessert)

            <div class="col-md-6 col-lg-4">

                <div class="card dessert-card shadow-sm">

                    <img
                        src="{{ asset('storage/' . $dessert->gambar) }}"
                        class="dessert-img"
                        alt="{{ $dessert->nama_dessert }}">

                    <div class="card-body p-4">

                        <span class="badge bg-warning text-dark mb-2">
                            {{ $dessert->kategori }}
                        </span>

                        <h5 class="fw-bold">
                            {{ $dessert->nama_dessert }}
                        </h5>

                        <p class="text-muted">
                            {{ $dessert->komposisi }}
                        </p>

                        <p class="price mb-3">
                            Rp{{ number_format($dessert->harga, 0, ',', '.') }}
                        </p>

                        <a href="{{ route('dessert.show', $dessert->id) }}"
                           class="btn btn-dessert w-100">
                            Lihat Detail
                        </a>

                    </div>
                </div>

            </div>

        @empty

            <div class="col-12 text-center py-5">
                <h5 class="text-muted">
                    Belum ada menu dessert tersedia.
                </h5>
            </div>

        @endforelse

    </div>

    <!-- PAGINATION -->
    <div class="d-flex justify-content-center mt-5">
        {{ $desserts->links('pagination::bootstrap-5') }}
    </div>

</section>

<!-- FOOTER -->
<footer class="text-center">
    <small>&copy; {{ date('Y') }} Dessert Store. All Rights Reserved.</small>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
    document.addEventListener('keydown', function(event) {
        if (
            (event.ctrlKey || event.metaKey) &&
            event.key.toLowerCase() === 'p'
        ) {
            event.preventDefault();
            alert('Maaf, fitur cetak halaman tidak diizinkan!');
        }
    });
</script>

</body>
</html>