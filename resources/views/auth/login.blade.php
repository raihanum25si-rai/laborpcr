<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Politeknik Caltex Riau</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Inter', sans-serif;
        }

        body {
            min-height: 100vh;
            background-color: #1d5ba8;
            background-image: linear-gradient(to top right, rgba(0, 20, 50, 0.65), rgba(0, 40, 90, 0.15)),
                              url("{{ asset('images/bg-pcr.jpg') }}");
            background-repeat: no-repeat;
            background-position: center center;
            background-size: cover;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 24px;
            padding: 40px 20px;
        }

        .campus-title {
            color: #ffffff;
            font-size: 2.15rem;
            font-weight: 700;
            text-align: center;
            letter-spacing: 0.3px;
            text-shadow: 0 2px 10px rgba(0, 0, 0, 0.45);
        }

        .login-card {
            background: #ffffff;
            width: 100%;
            max-width: 410px;
            padding: 55px 42px;
            border-radius: 16px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.25);
        }

        .login-card h2 {
            text-align: center;
            font-size: 1.75rem;
            font-weight: 700;
            color: #111827;
            margin-bottom: 42px;
        }

        .input-group {
            position: relative;
            display: flex;
            align-items: center;
            border-bottom: 1.5px solid #e5e7eb;
            padding-bottom: 10px;
            margin-bottom: 30px;
            transition: border-color 0.2s;
        }

        .input-group:focus-within {
            border-bottom-color: #0d3b75;
        }

        .input-group svg {
            width: 18px;
            height: 18px;
            color: #9ca3af;
            margin-right: 12px;
            flex-shrink: 0;
        }

        .input-group input {
            width: 100%;
            border: none;
            outline: none;
            font-size: 0.95rem;
            color: #1f2937;
            background: transparent;
        }

        .input-group input::placeholder {
            color: #9ca3af;
        }

        .error-text {
            color: #dc2626;
            font-size: 0.82rem;
            margin-top: -22px;
            margin-bottom: 18px;
        }

        .btn-login {
            width: 100%;
            background-color: #0d3b75;
            color: #ffffff;
            border: none;
            padding: 13px;
            border-radius: 8px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            margin-top: 10px;
            transition: background-color 0.2s;
        }

        .btn-login:hover {
            background-color: #092a54;
        }

        .register-link {
            text-align: center;
            margin-top: 22px;
            font-size: 0.875rem;
            color: #374151;
        }

        .register-link a {
            color: #1d68d1;
            text-decoration: none;
            font-weight: 600;
        }

        .register-link a:hover {
            text-decoration: underline;
        }

        /* Penyesuaian ukuran font judul di layar HP agar tetap 1 baris */
        @media (max-width: 480px) {
            .campus-title {
                font-size: 1.5rem;
            }
        }
    </style>
</head>
<body>

    <h1 class="campus-title">Politeknik Caltex Riau</h1>

    <div class="login-card">
        <h2>Login</h2>

        <form action="{{ route('login.process') }}" method="POST">
            @csrf

            <div class="input-group">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                </svg>
                <input type="email" name="email" placeholder="Email" value="{{ old('email') }}" required autofocus>
            </div>
            @error('email')
                <div class="error-text">{{ $message }}</div>
            @enderror

            <div class="input-group">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                </svg>
                <input type="password" name="password" placeholder="Password" required>
            </div>
            @error('password')
                <div class="error-text">{{ $message }}</div>
            @enderror

            <button type="submit" class="btn-login">Masuk</button>

            <div class="register-link">
                Belum punya akun? <a href="#">Daftar</a>
            </div>
        </form>
    </div>
</body>
</html>
