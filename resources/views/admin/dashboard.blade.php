<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Dessert Store</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: #f4f6fb;
            font-family: 'Poppins', sans-serif;
            color: #293044;
        }

        /* SIDEBAR */
        .sidebar {
            width: 250px;
            min-height: 100vh;
            background: #293044;
            position: fixed;
            top: 0;
            left: 0;
            color: white;
            padding: 25px 18px;
            z-index: 10;
        }

        .brand {
            text-align: center;
            font-size: 21px;
            font-weight: 800;
            margin-bottom: 55px;
            letter-spacing: 2px;
        }

        .menu-label {
            font-size: 10px;
            color: #9299aa;
            margin: 25px 0 12px;
            letter-spacing: 1px;
        }

        .sidebar a {
            display: block;
            text-decoration: none;
            color: #b9c0d0;
            padding: 12px 13px;
            border-radius: 8px;
            font-size: 13px;
            margin-bottom: 6px;
            transition: .3s;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: #414c68;
            color: white;
        }

        .sidebar a.active {
            border-left: 3px solid #83baff;
        }

        .sidebar form button {
            transition: .3s;
            border-radius: 8px;
        }

        .sidebar form button:hover {
            background: #414c68;
            color: white !important;
        }

        /* MAIN CONTENT */
        .main-content {
            margin-left: 250px;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* TOPBAR */
        .topbar {
            height: 70px;
            background: white;
            display: flex;
            align-items: center;
            justify-content: flex-end;
            padding: 0 35px;
            box-shadow: 0 2px 15px rgba(0,0,0,.03);
        }

        .admin-profile {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 13px;
            font-weight: 600;
        }

        .profile-icon {
            width: 37px;
            height: 37px;
            border-radius: 50%;
            background: #e8efff;
            color: #4d72bd;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
        }

        /* CONTENT */
        .content {
            padding: 35px;
            flex: 1;
        }

        .welcome-section {
            margin-bottom: 30px;
        }

        .welcome-label {
            color: #7790b5;
            font-size: 11px;
            font-weight: 600;
            letter-spacing: 2px;
            margin-bottom: 9px;
        }

        .welcome-title {
            font-size: 25px;
            font-weight: 700;
            margin-bottom: 8px;
            color: #293044;
        }

        .welcome-description {
            color: #8b94a7;
            font-size: 13px;
            margin: 0;
        }

        /* STAT CARD */
        .stat-card {
            position: relative;
            overflow: hidden;
            max-width: 520px;
            min-height: 205px;
            padding: 30px;
            border-radius: 17px;
            background: linear-gradient(125deg, #293b62, #496da9);
            color: white;
            box-shadow: 0 12px 30px rgba(52, 78, 125, .17);
            transition: .3s;
        }

        .stat-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 17px 35px rgba(52, 78, 125, .23);
        }

        .stat-card::before {
            content: "";
            position: absolute;
            width: 190px;
            height: 190px;
            border-radius: 50%;
            background: rgba(255,255,255,.07);
            right: -45px;
            top: -65px;
        }

        .stat-card::after {
            content: "";
            position: absolute;
            width: 120px;
            height: 120px;
            border-radius: 50%;
            background: rgba(255,255,255,.06);
            right: 65px;
            bottom: -75px;
        }

        .stat-content {
            position: relative;
            z-index: 1;
        }

        .stat-label {
            font-size: 13px;
            font-weight: 500;
            color: #d9e5ff;
            letter-spacing: .5px;
        }

        .stat-number {
            font-size: 58px;
            font-weight: 800;
            line-height: 1.3;
            margin-top: 15px;
            letter-spacing: -2px;
        }

        .stat-line {
            width: 45px;
            height: 4px;
            border-radius: 5px;
            background: #9fc8ff;
            margin-top: 12px;
        }

        /* FOOTER */
        .footer {
            background: white;
            padding: 20px 35px;
            display: flex;
            justify-content: space-between;
            font-size: 11px;
            color: #9aa1af;
        }

        /* RESPONSIVE */
        @media (max-width: 768px) {
            .sidebar {
                width: 70px;
                padding: 20px 8px;
            }

            .brand {
                font-size: 12px;
            }

            .sidebar a {
                font-size: 0;
                text-align: center;
            }

            .sidebar a i {
                font-size: 18px;
            }

            .menu-label {
                display: none;
            }

            .main-content {
                margin-left: 70px;
            }

            .content {
                padding: 20px 15px;
            }

            .topbar {
                padding: 0 15px;
            }

            .welcome-title {
                font-size: 20px;
            }

            .stat-card {
                min-height: 180px;
                padding: 25px;
            }

            .stat-number {
                font-size: 48px;
            }

            .footer {
                padding: 18px 15px;
                gap: 10px;
                flex-wrap: wrap;
            }
        }
    </style>
</head>

<body>

    <!-- SIDEBAR -->
    <aside class="sidebar">

       <div class="brand">
    <i class="bi bi-cake2"></i> DESSERT
</div>

        <div class="menu-label">MENU UTAMA</div>

        <a href="{{ route('admin.dashboard') }}" class="active">
            <i class="bi bi-speedometer2"></i> Dashboard
        </a>

        <a href="{{ route('admin.desserts.index') }}">
            <i class="bi bi-grid"></i> Data Dessert
        </a>

        <div class="menu-label">LAINNYA</div>

        <a href="{{ route('home') }}">
            <i class="bi bi-shop"></i> Lihat Website
        </a>

        <form action="{{ route('logout') }}" method="POST">
            @csrf

            <button type="submit"
                    class="btn btn-link text-start text-decoration-none w-100"
                    style="color:#b9c0d0;font-size:13px;padding:11px 13px;">
                <i class="bi bi-box-arrow-right"></i> Logout
            </button>
        </form>

    </aside>

    <!-- MAIN CONTENT -->
    <div class="main-content">

        <!-- TOPBAR -->
        <nav class="topbar">
            <div class="admin-profile">
                <div class="profile-icon">
                    <i class="bi bi-person"></i>
                </div>

                <span>{{ Auth::user()->name }}</span>
            </div>
        </nav>

        <!-- CONTENT -->
        <main class="content">

            <!-- WELCOME -->
            <section class="welcome-section">

                <div class="welcome-label">
                    ADMIN PANEL
                </div>

                <h4 class="welcome-title">
                    Selamat Datang, {{ Auth::user()->name }}!
                </h4>

                <p class="welcome-description">
                    Kelola dan pantau data menu Dessert Store melalui dashboard ini.
                </p>

            </section>

            <!-- TOTAL DESSERT -->
            <div class="stat-card">

                <div class="stat-content">

                    <div class="stat-label">
                        TOTAL DATA DESSERT
                    </div>

                    <div class="stat-number">
                        {{ $totalDesserts }}
                    </div>

                    <div class="stat-line"></div>

                </div>

            </div>

        </main>

        <!-- FOOTER -->
        <footer class="footer">
            <span>2026 © Dessert Store</span>
            <span>Admin Dashboard</span>
        </footer>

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