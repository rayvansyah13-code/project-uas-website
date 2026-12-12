<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - Dessert Store</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            min-height: 100vh;
            margin: 0;
            display: flex;
            align-items: center;
            justify-content: center;

            background-image: url("{{ asset('desserts/Background_login.jpeg') }}");
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            background-attachment: fixed;
        }

        .login-card {
            width: 100%;
            max-width: 420px;
            padding: 35px;
            border-radius: 15px;
            background: rgba(255, 255, 255, 0.93);
            backdrop-filter: blur(8px);
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.2);
        }

        .login-title {
            color: #8b4513;
            font-weight: bold;
        }

        .info-login {
            background: #fff5e8;
            border: 1px solid #f0d5bd;
            border-radius: 10px;
            padding: 12px 15px;
            font-size: 14px;
            color: #63300f;
        }

        .btn-warning {
            font-weight: bold;
        }

        @media (max-width: 480px) {
            .login-card {
                width: 92%;
                padding: 25px;
            }
        }
    </style>
</head>
<body>

<div class="login-card">

    <div class="text-center mb-4">
        <h2 class="login-title">Dessert Store</h2>
        <p class="text-muted">Login Administrator</p>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            {{ $errors->first() }}
        </div>
    @endif

    <form action="{{ url('/login') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label class="form-label">Username</label>
            <input
                type="text"
                name="username"
                class="form-control"
                value="{{ old('username') }}"
                placeholder="Masukkan username"
                required
            >
        </div>

        <div class="mb-3">
            <label class="form-label">Password</label>
            <input
                type="password"
                name="password"
                class="form-control"
                placeholder="Masukkan password"
                required
            >
        </div>

        <div class="info-login mb-4">
            <strong>Informasi Login Admin</strong>
            <hr class="my-2">
            <div>Username: <strong>admin</strong></div>
            <div>Password: <strong>admin12345</strong></div>
        </div>

        <button type="submit" class="btn btn-warning w-100">
            Login
        </button>
    </form>

    <div class="text-center mt-3">
        <small class="text-muted">Dessert Store Admin Panel</small>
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