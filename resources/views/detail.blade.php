<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $dessert->nama_dessert }} - Dessert Store</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #fffaf5;
            color: #4b3028;
        }

        .navbar {
            background: #5b382d;
        }

        .navbar-brand {
            color: #fff !important;
            font-weight: bold;
        }

        .detail-card {
            background: white;
            border-radius: 18px;
            padding: 30px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.08);
        }

        .dessert-image {
            width: 100%;
            height: 380px;
            object-fit: cover;
            border-radius: 15px;
        }

        .price {
            color: #a65d3b;
            font-size: 25px;
            font-weight: bold;
        }
    </style>
</head>

<body>

<nav class="navbar navbar-dark">
    <div class="container">
        <a class="navbar-brand" href="{{ route('home') }}">
            Dessert Store
        </a>
    </div>
</nav>

<div class="container py-5">

    <a href="{{ route('menu') }}" class="btn btn-outline-secondary mb-4">
        &larr; Kembali ke Menu
    </a>

    <div class="detail-card">
        <div class="row g-4 align-items-center">

            <div class="col-md-6">
                <img
                    src="{{ asset(ltrim($dessert->gambar, '/')) }}"
                    class="dessert-image"
                    alt="{{ $dessert->nama_dessert }}"
                >
            </div>

            <div class="col-md-6">

                <span class="badge bg-warning text-dark mb-3">
                    {{ $dessert->kategori }}
                </span>

                <h1 class="fw-bold mb-3">
                    {{ $dessert->nama_dessert }}
                </h1>

                <h4 class="price mb-4">
                    Rp {{ number_format($dessert->harga, 0, ',', '.') }}
                </h4>

                <h5>Komposisi</h5>

                <p class="text-secondary">
                    {{ $dessert->komposisi }}
                </p>

            </div>

        </div>
    </div>

</div>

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