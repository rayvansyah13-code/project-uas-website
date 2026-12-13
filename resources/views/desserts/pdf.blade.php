<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Laporan Data Dessert</title>

    <style>
        @page {
            margin: 30px;
        }

        body {
            font-family: Arial, sans-serif;
            font-size: 11px;
            color: #333;
        }

        h2 {
            text-align: center;
            margin-bottom: 5px;
            font-size: 18px;
        }

        p {
            text-align: center;
            margin-bottom: 25px;
            font-size: 12px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
        }

        th, td {
            border: 1px solid #333;
            padding: 8px 6px;
            vertical-align: middle;
            overflow-wrap: break-word;
        }

        th {
            background-color: #ead8c0;
            text-align: center;
            font-weight: bold;
        }

        td.center {
            text-align: center;
        }

        .gambar {
            width: 65px;
            height: 55px;
        }

        th.no, td.no {
            width: 5%;
            text-align: center;
        }

        th.foto, td.foto {
            width: 14%;
            text-align: center;
        }

        th.nama, td.nama {
            width: 17%;
            text-align: center;
        }

        th.komposisi, td.komposisi {
            width: 27%;
            text-align: center;
        }

        th.harga, td.harga {
            width: 16%;
            text-align: center;
            white-space: nowrap;
        }

        td.harga {
            padding-right: 10px;
        }

        th.kategori, td.kategori {
            width: 15%;
            text-align: center;
        }

        thead {
            display: table-header-group;
        }

        tr {
            page-break-inside: avoid;
        }
    </style>
</head>
<body>

    <h2>LAPORAN DATA DESSERT</h2>
    <p>Daftar Menu Dessert</p>

    <table>
        <thead>
            <tr>
                <th class="no">No</th>
                <th class="foto">Gambar</th>
                <th class="nama">Nama Dessert</th>
                <th class="komposisi">Komposisi</th>
                <th class="harga">Harga</th>
                <th class="kategori">Kategori</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($desserts as $dessert)
                <tr>
                    <td class="no">
                        {{ $loop->iteration }}
                    </td>

                    <td class="foto">
                        @php
                            $pathGambar = public_path(
                                ltrim($dessert->gambar ?? '', '/')
                            );
                        @endphp

                        @if ($dessert->gambar && file_exists($pathGambar))
                            <img src="{{ $pathGambar }}" class="gambar">
                        @else
                            Tidak ada gambar
                        @endif
                    </td>

                    <td class="nama">
                        {{ $dessert->nama_dessert }}
                    </td>

                    <td class="komposisi">
                        {{ $dessert->komposisi }}
                    </td>

                    <td class="harga">
                        Rp {{ number_format($dessert->harga, 0, ',', '.') }}
                    </td>

                    <td class="kategori">
                        {{ $dessert->kategori }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="center">
                        Belum ada data dessert.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

</body>
</html>