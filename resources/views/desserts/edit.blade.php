<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Dessert - Admin</title>

    <!-- Bootstrap -->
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

        .sidebar form button:hover {
            background: #39435d;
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
            height: 65px;
            background: white;
            display: flex;
            align-items: center;
            justify-content: flex-end;
            padding: 0 25px;
            box-shadow: 0 2px 8px rgba(0,0,0,.03);
        }

        .admin-name {
            font-size: 12px;
            color: #555;
        }

        /* CONTENT */
        .content {
            padding: 25px;
            flex: 1;
        }

        .page-heading {
            font-size: 14px;
            font-weight: bold;
            margin-bottom: 25px;
        }

        .data-card {
            background: white;
            border-radius: 5px;
            padding: 25px;
            box-shadow: 0 3px 15px rgba(0,0,0,.03);
        }

        .data-title {
            font-size: 15px;
            font-weight: bold;
            margin-bottom: 20px;
        }

        .form-label {
            font-size: 13px;
            font-weight: 600;
        }

        .form-control,
        .form-select {
            font-size: 13px;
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
                padding: 15px;
            }

            .data-card {
                padding: 15px;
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
            <div class="admin-name">
                <i class="bi bi-person-circle fs-5 me-2"></i>
                {{ Auth::user()->name }}
            </div>
        </nav>

        <!-- CONTENT -->
        <main class="content">

            <div class="page-heading">
                EDIT DESSERT
            </div>

            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- FORM CARD -->
            <div class="data-card">

                <div class="data-title">
                    Edit Data Menu Dessert
                </div>

                <form action="{{ route('admin.desserts.update', $dessert->id) }}"
                      method="POST"
                      enctype="multipart/form-data">

                    @csrf
                    @method('PUT')

                    <!-- GAMBAR -->
                    <div class="mb-3">
                        <label class="form-label">Gambar Dessert</label>

                        <div class="mb-2">
                            <img src="{{ asset(ltrim($dessert->gambar, '/')) }}"
                                 width="120"
                                 height="100"
                                 style="object-fit:cover;"
                                 class="rounded"
                                 alt="Gambar {{ $dessert->nama_dessert }}">
                        </div>

                        <input type="file"
                               name="gambar"
                               class="form-control"
                               accept="image/jpeg,image/png,image/webp">

                        <small class="text-muted">
                            Kosongkan jika tidak ingin mengganti gambar.
                        </small>

                        @error('gambar')
                            <div class="text-danger small">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- NAMA DESSERT -->
                    <div class="mb-3">
                        <label class="form-label">Nama Dessert</label>

                        <input type="text"
                               name="nama_dessert"
                               class="form-control"
                               value="{{ old('nama_dessert', $dessert->nama_dessert) }}"
                               required>

                        @error('nama_dessert')
                            <div class="text-danger small">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- KOMPOSISI -->
                    <div class="mb-3">
                        <label class="form-label">Komposisi</label>

                        <textarea name="komposisi"
                                  class="form-control"
                                  rows="4"
                                  required>{{ old('komposisi', $dessert->komposisi) }}</textarea>

                        @error('komposisi')
                            <div class="text-danger small">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- HARGA -->
                    <div class="mb-3">
                        <label class="form-label">Harga (Rp)</label>

                        <input type="number"
                               name="harga"
                               class="form-control"
                               value="{{ old('harga', $dessert->harga) }}"
                               min="0"
                               required>

                        @error('harga')
                            <div class="text-danger small">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- KATEGORI -->
                    <div class="mb-4">
                        <label class="form-label">Kategori</label>

                        <select name="kategori" class="form-select" required>
                            @foreach(['Cake', 'Cookies', 'Pudding', 'Chocolate', 'Ice Cream', 'Pastry'] as $kategori)
                                <option value="{{ $kategori }}"
                                    {{ old('kategori', $dessert->kategori) == $kategori ? 'selected' : '' }}>
                                    {{ $kategori }}
                                </option>
                            @endforeach
                        </select>

                        @error('kategori')
                            <div class="text-danger small">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- BUTTON -->
                    <div class="d-flex justify-content-between">

                        <a href="{{ route('admin.desserts.index') }}"
                           class="btn btn-secondary btn-sm">
                            <i class="bi bi-arrow-left"></i> Kembali
                        </a>

                        <button type="submit" class="btn btn-warning btn-sm">
                            <i class="bi bi-save"></i> Update Dessert
                        </button>

                    </div>

                </form>

            </div>

        </main>

        <!-- FOOTER -->
        <footer class="footer">
            <span>2026 © Dessert Store</span>
            <span>Admin Dashboard</span>
        </footer>

    </div>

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