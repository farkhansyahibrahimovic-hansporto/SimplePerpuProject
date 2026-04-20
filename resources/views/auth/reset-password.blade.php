<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Password Baru - Perpustakaan</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">

    <style>
        body {
            background-color: #1a1a1a;
            min-height: 100vh;
            display: flex;
            align-items: center;
        }

        .login-card {
            max-width: 400px;
            margin: 0 auto;
            background: #2d2d2d;
            border-radius: 8px;
            box-shadow: 0 2px 20px rgba(0,0,0,0.5);
            padding: 30px;
        }

        .login-header {
            text-align: center;
            margin-bottom: 25px;
        }

        .login-header i {
            font-size: 3rem;
            color: #9333ea;
            margin-bottom: 10px;
        }

        .login-header h4 {
            color: #e5e5e5;
            font-weight: 600;
        }

        .form-label {
            color: #b3b3b3;
        }

        .form-control {
            background-color: #1a1a1a;
            border: 1px solid #404040;
            border-radius: 5px;
            padding: 10px 12px;
            color: #e5e5e5;
        }

        .form-control:focus {
            background-color: #1a1a1a;
            border-color: #9333ea;
            box-shadow: 0 0 0 0.2rem rgba(147,51,234,0.25);
            color: #e5e5e5;
        }

        .btn-login {
            background-color: #9333ea;
            border: none;
            border-radius: 5px;
            padding: 10px;
            color: white;
            width: 100%;
        }

        .btn-login:hover {
            background-color: #7e22ce;
        }

        .back-link {
            color: #9333ea;
            text-decoration: none;
            font-size: 0.9rem;
        }

        .back-link:hover {
            color: #a855f7;
        }

        .alert-danger {
            background-color: #3d1a1a;
            border-color: #5a2a2a;
            color: #f8b4b4;
        }
    </style>
</head>

<body>

<div class="container">
    <div class="login-card">

        <a href="{{ url('/') }}" class="back-link">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>

        <div class="login-header">
            <i class="bi bi-shield-lock"></i>
            <h4>Buat Password Baru</h4>
        </div>

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0 ps-3">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('password.update') }}">
            @csrf

            <input type="hidden" name="token" value="{{ request()->route('token') }}">

            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email"
                       name="email"
                       class="form-control"
                       value="{{ old('email', request()->email) }}"
                       required autofocus>
            </div>

            <div class="mb-3">
                <label class="form-label">Password Baru</label>
                <input type="password"
                       name="password"
                       class="form-control"
                       required>
            </div>

            <div class="mb-3">
                <label class="form-label">Konfirmasi Password</label>
                <input type="password"
                       name="password_confirmation"
                       class="form-control"
                       required>
            </div>

            <button type="submit" class="btn btn-login">
                Reset Password
            </button>
        </form>

    </div>
</div>

</body>
</html>
