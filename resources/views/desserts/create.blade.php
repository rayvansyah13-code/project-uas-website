<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Dessert - Admin</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5">

    <div class="card shadow-sm border-0 mx-auto" style="max-width: 700px;">
        <div class="card-body p-4">

            <div class="d-flex justify-content-between align-items-center mb-4">
                <h3 class="fw-bold mb-0">Tambah Menu Dessert</h3>

                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-danger btn-sm">
                        Logout
                    </button>
                </form>
            </div>

            <form action="{{ route('admin.desserts.store') }}"
                  method="POST"
                  enctype="multipart/form-data">

                @csrf

                <div class="mb-3">
                    <label class="form-label">Gambar Dessert</label>
                    <input type="file" name="gambar" class="form-control"
                           accept="image/*" required>

                    @error('gambar')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Nama Dessert</label>
                    <input type="text" name="nama_dessert"
                           class="form-control"
                           value="{{ old('nama_dessert') }}" required>

                    @error('nama_dessert')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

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

                <div class="mb-3">
                    <label class="form-label">Harga (Rp)</label>
                    <input type="number" name="harga"
                           class="form-control"
                           value="{{ old('harga') }}"
                           min="0" required>

                    @error('harga')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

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

                <div class="d-flex justify-content-between">
                    <a href="{{ route('admin.desserts.index') }}"
                       class="btn btn-secondary">
                        Kembali
                    </a>

                    <button type="submit" class="btn btn-primary">
                        Simpan Dessert
                    </button>
                </div>

            </form>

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