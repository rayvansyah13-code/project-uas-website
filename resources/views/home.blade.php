<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Beranda - Dessert Store</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #fffaf5;
            font-family: Arial, sans-serif;
            color: #493126;
        }

        .navbar {
            background-color: white;
        }

        .navbar-brand {
            color: #8b4513;
            font-weight: bold;
            font-size: 25px;
        }

        .hero {
            background: linear-gradient(120deg, #f5dfcc, #fff0df);
            padding: 100px 20px;
            min-height: 530px;
            display: flex;
            align-items: center;
        }

        .hero h1 {
            font-size: 48px;
            font-weight: bold;
            color: #6b3825;
        }

        .hero p {
            color: #755846;
            font-size: 17px;
            line-height: 1.8;
        }

        .btn-dessert {
            background-color: #8b4513;
            color: white;
            border-radius: 25px;
            padding: 12px 28px;
        }

        .btn-dessert:hover {
            background-color: #63300f;
            color: white;
        }

        .hero-img {
            width: 100%;
            max-height: 370px;
            object-fit: cover;
            border-radius: 20px;
        }

        footer {
            background-color: #493126;
            color: white;
            padding: 25px;
        }

        @media (max-width: 768px) {
            .hero {
                padding: 65px 20px;
                text-align: center;
            }

            .hero h1 {
                font-size: 36px;
            }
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
                    <a class="nav-link active fw-bold" href="{{ route('home') }}">
                        Beranda
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="{{ route('menu') }}">
                        Menu Dessert
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="{{ route('about') }}">
                        Tentang Kami
                    </a>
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

<!-- HERO / BERANDA -->
<section class="hero">
    <div class="container">
        <div class="row align-items-center">

            <div class="col-lg-7">

                <h1>
                    Sweet Moments,<br>
                    Delicious Desserts.
                </h1>

                <p class="mt-3 mb-4">
                    Selamat datang di Dessert Store!
                    Temukan berbagai pilihan dessert lezat
                    dengan cita rasa istimewa dan tampilan menarik
                    untuk menemani setiap momen manis Anda.
                </p>

                <a href="{{ route('menu') }}" class="btn btn-dessert">
                    Jelajahi Menu Dessert
                </a>

            </div>

            <div class="col-lg-5 text-center mt-4 mt-lg-0">

                <img
                    src="https://images.unsplash.com/photo-1551024506-0bccd828d307?w=700"
                    class="hero-img shadow"
                    alt="Dessert Store">

            </div>

        </div>
    </div>
</section>

<!-- FOOTER -->
<footer class="text-center">
    <small>
        &copy; {{ date('Y') }} Dessert Store. All Rights Reserved.
    </small>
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