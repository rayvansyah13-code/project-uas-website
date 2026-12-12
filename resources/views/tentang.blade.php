<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tentang Kami - Dessert Store</title>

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

        .about-box {
            background: white;
            border-radius: 18px;
            padding: 40px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.07);
        }

        .about-image {
            width: 100%;
            height: 350px;
            object-fit: cover;
            border-radius: 15px;
        }

        .btn-dessert {
            background: #8b4513;
            color: white;
            border-radius: 25px;
            padding: 10px 25px;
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
                    <a class="nav-link" href="{{ route('menu') }}">Menu Dessert</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link active fw-bold" href="{{ route('about') }}">Tentang Kami</a>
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

<!-- TENTANG KAMI -->
<section class="container py-5">

    <div class="text-center mb-5">
        <h2 class="section-title">Tentang Dessert Store</h2>
        <p class="text-muted">
            Mengenal lebih dekat Dessert Store.
        </p>
    </div>

    <div class="about-box">
        <div class="row align-items-center g-4">

            <div class="col-lg-6">
                <img
                    src="https://images.unsplash.com/photo-1551024506-0bccd828d307?w=800"
                    class="about-image"
                    alt="Aneka dessert">
            </div>

            <div class="col-lg-6">

                <h3 class="section-title mb-3">
                    Sweet Moments, Delicious Desserts.
                </h3>

                <p class="text-muted">
                    Dessert Store merupakan toko yang menyediakan
                    berbagai pilihan makanan penutup dengan cita rasa
                    yang lezat dan tampilan menarik.
                </p>

                <p class="text-muted">
                    Kami menyediakan berbagai jenis dessert seperti
                    cake, cookies, pudding, chocolate, ice cream,
                    dan pastry untuk menemani berbagai momen spesial.
                </p>

                <p class="text-muted">
                    Melalui website ini, pengunjung dapat melihat
                    daftar menu, mengetahui harga, serta membaca
                    informasi lengkap mengenai setiap dessert.
                </p>

                <a href="{{ route('menu') }}" class="btn btn-dessert mt-2">
                    Lihat Menu Kami
                </a>

            </div>

        </div>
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