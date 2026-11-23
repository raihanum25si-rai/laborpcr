<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun - Politeknik Caltex Riau</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body {
            min-height: 100vh;
            background: linear-gradient(180deg, #0b3b75 0%, #07254d 100%);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            padding: 20px;
        }
        .brand-title {
            color: #ffffff;
            font-weight: 700;
            font-size: 2rem;
            margin-bottom: 1.5rem;
            text-align: center;
        }
        .auth-card {
            background: #ffffff;
            border-radius: 20px;
            padding: 2.5rem 2.25rem;
            width: 100%;
            max-width: 420px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.25);
        }
        .input-line {
            border: none;
            border-bottom: 1.5px solid #cbd5e1;
            border-radius: 0;
            padding-left: 0.5rem;
            box-shadow: none !important;
        }
        .input-line:focus {
            border-bottom-color: #0b3b75;
        }
        .input-group-text-line {
            background: transparent;
            border: none;
            border-bottom: 1.5px solid #cbd5e1;
            border-radius: 0;
            color: #94a3b8;
        }
        .btn-pcr {
            background-color: #0b3b75;
            color: #ffffff;
            font-weight: 600;
            border-radius: 10px;
            padding: 0.7rem;
            border: none;
        }
        .btn-pcr:hover {
            background-color: #082b56;
            color: #ffffff;
        }
    </style>
</head>
<body>

    <h1 class="brand-title">Politeknik Caltex Riau</h1>

    <div class="auth-card">
        <h3 class="text-center fw-bold mb-4">Daftar Akun</h3>

        @if ($errors->any())
            <div class="alert alert-danger py-2 px-3 small rounded-3">
                <ul class="mb-0 ps-3">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('register.post') }}" method="POST">
            @csrf

            <div class="input-group mb-3">
                <span class="input-group-text input-group-text-line">
                    <i class="bi bi-person"></i>
                </span>
                <input type="text" name="name" class="form-control input-line" placeholder="Nama Lengkap" value="{{ old('name') }}" required>
            </div>

            <div class="input-group mb-3">
                <span class="input-group-text input-group-text-line">
                    <i class="bi bi-envelope"></i>
                </span>
                <input type="email" name="email" class="form-control input-line" placeholder="Email PCR" value="{{ old('email') }}" required>
            </div>

            <div class="input-group mb-3">
                <span class="input-group-text input-group-text-line">
                    <i class="bi bi-lock"></i>
                </span>
                <input type="password" name="password" class="form-control input-line" placeholder="Password (min. 6 karakter)" required>
            </div>

            <div class="input-group mb-4">
                <span class="input-group-text input-group-text-line">
                    <i class="bi bi-lock-fill"></i>
                </span>
                <input type="password" name="password_confirmation" class="form-control input-line" placeholder="Konfirmasi Password" required>
            </div>

            <button type="submit" class="btn btn-pcr w-100 mb-3">Daftar</button>

            <p class="text-center small mb-0 text-muted">
                Sudah punya akun? <a href="{{ route('login') }}" class="fw-semibold text-decoration-underline">Masuk</a>
            </p>
        </form>
    </div>

</body>
</html>
