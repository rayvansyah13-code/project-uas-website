<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Dessert - Admin</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: #f5f6fa;
            font-family: Arial, sans-serif;
            color: #343a40;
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
        }

        .brand {
            text-align: center;
            font-size: 21px;
            font-weight: bold;
            margin-bottom: 55px;
            letter-spacing: 1px;
        }

        .brand i {
            margin-right: 5px;
        }

        .menu-label {
            font-size: 10px;
            color: #9299aa;
            margin: 25px 0 12px;
        }

        .sidebar a {
            display: block;
            text-decoration: none;
            color: #b9c0d0;
            padding: 11px 13px;
            border-radius: 6px;
            font-size: 13px;
            margin-bottom: 5px;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: #39435d;
            color: white;
        }

        .sidebar a i {
            margin-right: 9px;
        }

        .logout-btn {
            color: #b9c0d0 !important;
            font-size: 13px !important;
            padding: 11px 13px !important;
        }

        .logout-btn:hover {
            background: #39435d !important;
            color: white !important;
        }

        /* MAIN CONTENT */
        .main-content {
            margin-left: 250px;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .topbar {
            height: 65px;
            background: white;
            display: flex;
            align-items: center;
            justify-content: flex-end;
            padding: 0 25px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.04);
        }

        .admin-name {
            font-size: 12px;
            color: #555;
        }

        .content {
            padding: 25px;
            flex: 1;
        }

        .page-heading {
            font-size: 14px;
            font-weight: bold;
            margin-bottom: 25px;
        }

        /* FORM CARD */
        .form-card {
            background: white;
            border-radius: 8px;
            padding: 30px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.04);
            max-width: 850px;
        }

        .form-title {
            font-size: 20px;
            font-weight: bold;
            margin-bottom: 8px;
            color: #293044;
        }

        .form-description {
            font-size: 12px;
            color: #9299aa;
            margin-bottom: 28px;
        }

        .form-label {
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 8px;
        }

        .form-control,
        .form-select {
            font-size: 13px;
            padding: 11px 13px;
            border-color: #e2e5ec;
            border-radius: 6px;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: #5368d5;
            box-shadow: 0 0 0 3px rgba(83,104,213,0.10);
        }

        .btn {
            font-size: 13px;
            padding: 10px 18px;
            border-radius: 6px;
        }

        /* TOMBOL SIMPAN KUNING */
        .btn-simpan {
            background: #ffb900;
            border: 1px solid #ffb900;
            color: #212529;
            font-weight: 600;
        }

        .btn-simpan:hover {
            background: #e5a700;
            border-color: #e5a700;
            color: #212529;
        }

        /* FOOTER */
        .footer {
            background: white;
            padding: 18px 25px;
            display: flex;
            justify-content: space-between;
            font-size: 11px;
            color: #888;
        }

        /* RESPONSIVE */
        @media (max-width: 768px) {
            .sidebar {
                width: 70px;
                padding: 20px 8px;
            }

            .brand {
                font-size: 12px;
                margin-bottom: 40px;
            }

            .brand i {
                display: block;
                margin-bottom: 5px;
            }

            .sidebar a {
                font-size: 0;
                text-align: center;
                padding: 12px 5px;
            }

            .sidebar a i {
                font-size: 18px;
                margin: 0;
            }

            .menu-label {
                display: none;
            }

            .logout-btn {
                font-size: 0 !important;
                text-align: center !important;
                padding: 12px 5px !important;
            }

            .logout-btn i {
                font-size: 18px;
            }

            .main-content {
                margin-left: 70px;
            }

            .content {
                padding: 15px;
            }

            .form-card {
                padding: 20px;
            }

            .footer {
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

        <a href="{{ route('admin.dashboard') }}">
            <i class="bi bi-speedometer2"></i> Dashboard
        </a>

        <a href="{{ route('admin.desserts.index') }}" class="active">
            <i class="bi bi-grid"></i> Data Dessert
        </a>

        <div class="menu-label">LAINNYA</div>

        <a href="{{ route('menu') }}">
            <i class="bi bi-shop"></i> Lihat Menu Publik
        </a>

        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit"
                    class="btn btn-link text-start text-decoration-none w-100 logout-btn">
                <i class="bi bi-box-arrow-right"></i> Logout
            </button>
        </form>

    </aside>

    <!-- MAIN CONTENT -->
    <div class="main-content">

        <!-- TOPBAR -->
        <div class="topbar">
            <span class="admin-name">
                <i class="bi bi-person-circle me-1"></i>
                {{ Auth::user()->name }}
            </span>
        </div>

        <main class="content">

            <div class="page-heading">
                <i class="bi bi-grid me-2"></i>
                Data Dessert / Tambah Dessert
            </div>

            <!-- FORM CARD -->
            <div class="form-card">

                <div class="form-title">
                    <i class="bi bi-plus-circle me-2"></i>
                    Tambah Menu Dessert
                </div>

                <div class="form-description">
                    Silakan lengkapi informasi dessert yang ingin ditambahkan.
                </div>

                @if ($errors->any())
                    <div class="alert alert-danger">
                        Terdapat kesalahan pada input. Silakan periksa kembali.
                    </div>
                @endif

                <form action="{{ route('admin.desserts.store') }}"
                      method="POST"
                      enctype="multipart/form-data">

                    @csrf

                    <!-- GAMBAR -->
                    <div class="mb-3">
                        <label class="form-label">Gambar Dessert</label>

                        <input type="file"
                               name="gambar"
                               class="form-control"
                               accept="image/*"
                               required>

                        @error('gambar')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <!-- NAMA -->
                    <div class="mb-3">
                        <label class="form-label">Nama Dessert</label>

                        <input type="text"
                               name="nama_dessert"
                               class="form-control"
                               value="{{ old('nama_dessert') }}"
                               required>

                        @error('nama_dessert')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <!-- KOMPOSISI -->
                    <div class="mb-3">
                        <label class="form-label">Komposisi</label>

                        <textarea name="komposisi"
                                  class="form-control"
                                  rows="3"
                                  required>{{ old('komposisi') }}</textarea>

                        @error('komposisi')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <!-- HARGA -->
                    <div class="mb-3">
                        <label class="form-label">Harga (Rp)</label>

                        <input type="number"
                               name="harga"
                               class="form-control"
                               value="{{ old('harga') }}"
                               min="0"
                               required>

                        @error('harga')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <!-- KATEGORI -->
                    <div class="mb-4">
                        <label class="form-label">Kategori</label>

                        <select name="kategori" class="form-select" required>
                            <option value="">-- Pilih Kategori --</option>

                            @foreach(['Cake', 'Cookies', 'Pudding', 'Chocolate', 'Ice Cream', 'Pastry'] as $kategori)
                                <option value="{{ $kategori }}"
                                    {{ old('kategori') == $kategori ? 'selected' : '' }}>
                                    {{ $kategori }}
                                </option>
                            @endforeach
                        </select>

                        @error('kategori')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <!-- TOMBOL -->
                    <div class="d-flex justify-content-between">

                        <a href="{{ route('admin.desserts.index') }}"
                           class="btn btn-secondary">
                            <i class="bi bi-arrow-left me-1"></i>
                            Kembali
                        </a>

                        <button type="submit" class="btn btn-simpan">
                            <i class="bi bi-save me-1"></i>
                            Simpan Dessert
                        </button>

                    </div>

                </form>

            </div>

        </main>

        <!-- FOOTER -->
        <footer class="footer">
            <span>© 2026 Dessert Store Admin</span>
            <span>Admin Panel</span>
        </footer>

    </div>

    <!-- BLOKIR CTRL + P -->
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