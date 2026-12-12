<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Dessert - Admin</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <!-- DataTables -->
    <link href="https://cdn.datatables.net/2.3.4/css/dataTables.bootstrap5.min.css" rel="stylesheet">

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

        /* TOOLBAR */
        .toolbar-custom {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            flex-wrap: wrap;
            margin-bottom: 15px;
        }

        .search-custom {
            width: 220px;
            font-size: 13px;
        }

        .btn-add {
            background: #4d9de0;
            color: white;
        }

        .btn-add:hover {
            background: #3287d0;
            color: white;
        }

        /* TABLE */
        .table {
            font-size: 12px;
            margin-top: 10px;
        }

        .table th {
            white-space: nowrap;
            font-weight: 600;
            color: #555;
        }

        .dessert-image {
            width: 65px;
            height: 55px;
            object-fit: cover;
            border-radius: 5px;
        }

        .dataTables_wrapper {
            font-size: 13px;
        }

        .dataTables_info {
            padding-top: 10px !important;
        }

        .dt-paging {
            margin-top: 10px;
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

            .toolbar-custom {
                align-items: flex-start;
            }

            .search-custom {
                width: 100%;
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

        <!-- Dashboard -->
        <a href="{{ route('admin.dashboard') }}">
            <i class="bi bi-speedometer2"></i> Dashboard
        </a>

        <!-- Data Dessert -->
        <a href="{{ route('admin.desserts.index') }}" class="active">
            <i class="bi bi-grid"></i> Data Dessert
        </a>

        <div class="menu-label">LAINNYA</div>

        <!-- Menu Publik -->
        <a href="{{ route('home') }}">
            <i class="bi bi-shop"></i> Lihat Website
        </a>

        <!-- Logout -->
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

            <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
                <div class="page-heading mb-0">
                    DATA DESSERT
                </div>
            </div>

            <!-- PESAN SUKSES -->
            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            <!-- PESAN ERROR -->
            @if($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- DATA CARD -->
            <div class="data-card">

                <div class="data-title">
                    Data Menu Dessert
                </div>

                <!-- TOOLBAR -->
                <div class="toolbar-custom">

                    <div>
                        <input type="search"
                               id="customSearch"
                               class="form-control search-custom"
                               placeholder="Cari...">
                    </div>

                    <div class="d-flex gap-2 flex-wrap">

                        <!-- Tambah Data -->
                        <a href="{{ route('admin.desserts.create') }}"
                           class="btn btn-sm btn-add">
                            <i class="bi bi-plus-lg"></i> Tambah Data
                        </a>

                        <!-- Export PDF -->
                        <a href="{{ route('admin.desserts.exportPdf') }}"
                           target="_blank"
                           class="btn btn-sm btn-danger">
                            <i class="bi bi-file-earmark-pdf"></i> PDF
                        </a>

                    </div>

                </div>

                <!-- TABEL DESSERT -->
                <div class="table-responsive">

                    <table id="dessertTable"
                           class="table table-bordered table-hover align-middle w-100">

                        <thead>
                            <tr>
                                <th>No</th>
                                <th>ID Dessert</th>
                                <th>Gambar</th>
                                <th>Nama Dessert</th>
                                <th>Komposisi</th>
                                <th>Harga</th>
                                <th>Kategori</th>
                                <th>Action</th>
                            </tr>
                        </thead>

                        <tbody>

                            @foreach($desserts as $dessert)
                                <tr>

                                    <td></td>

                                    <td>{{ $dessert->id }}</td>

                                    <!-- GAMBAR -->
                                    <td>
                                        <img
                                            src="{{ asset('storage/' . ltrim($dessert->gambar, '/')) }}"
                                            class="dessert-image"
                                            alt="{{ $dessert->nama_dessert }}"
                                            onerror="this.style.display='none'; this.nextElementSibling.style.display='inline';">

                                        <span style="display:none; color:#999;">
                                            Gambar tidak tersedia
                                        </span>
                                    </td>

                                    <td>{{ $dessert->nama_dessert }}</td>

                                    <td>{{ $dessert->komposisi }}</td>

                                    <td>
                                        Rp{{ number_format($dessert->harga, 0, ',', '.') }}
                                    </td>

                                    <td>{{ $dessert->kategori }}</td>

                                    <!-- ACTION -->
                                    <td>
                                        <div class="d-flex gap-1">

                                            <a href="{{ route('admin.desserts.edit', $dessert->id) }}"
                                               class="btn btn-success btn-sm">
                                                Edit
                                            </a>

                                            <form
                                                action="{{ route('admin.desserts.destroy', $dessert->id) }}"
                                                method="POST"
                                                onsubmit="return confirm('Yakin ingin menghapus dessert ini?')">

                                                @csrf
                                                @method('DELETE')

                                                <button type="submit"
                                                        class="btn btn-danger btn-sm">
                                                    Delete
                                                </button>

                                            </form>

                                        </div>
                                    </td>

                                </tr>
                            @endforeach

                        </tbody>

                    </table>

                </div>

            </div>

        </main>

        <!-- FOOTER -->
        <footer class="footer">
            <span>2026 © Dessert Store</span>
            <span>Admin Dashboard</span>
        </footer>

    </div>

    <!-- JAVASCRIPT -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.datatables.net/2.3.4/js/dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/2.3.4/js/dataTables.bootstrap5.min.js"></script>

    <script>
        $(document).ready(function () {

            let table = $('#dessertTable').DataTable({

                language: {
                    url: 'https://cdn.datatables.net/plug-ins/2.3.4/i18n/id.json'
                },

                pageLength: 6,
                ordering: false,
                order: [],

                layout: {
                    topStart: null,
                    topEnd: null,
                    bottomStart: 'info',
                    bottomEnd: 'paging'
                },

                columnDefs: [
                    { targets: '_all', orderable: false }
                ],

                order: [[3, 'asc']]

            });

            // PENCARIAN CUSTOM
            $('#customSearch').on('input', function () {
                table.search(this.value).draw();
            });

            // NOMOR URUT OTOMATIS
            function updateNomor() {

                let info = table.page.info();

                table.column(0, {
                    search: 'applied',
                    order: 'applied',
                    page: 'current'
                }).nodes().each(function (cell, i) {

                    cell.innerHTML = info.start + i + 1;

                });

            }

            table.on('order.dt search.dt draw.dt', function () {
                updateNomor();
            });

            updateNomor();

        });
    </script>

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