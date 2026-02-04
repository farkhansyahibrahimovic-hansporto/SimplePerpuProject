<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Perpustakaan</title>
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
            box-shadow: 0 2px 20px rgba(0, 0, 0, 0.5);
            padding: 30px;
        }
        
        .login-header {
            text-align: center;
            margin-bottom: 30px;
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
            box-shadow: 0 0 0 0.2rem rgba(147, 51, 234, 0.25);
            color: #e5e5e5;
        }
        
        .form-control::placeholder {
            color: #666;
        }
        
        .password-wrapper {
            position: relative;
        }
        
        .password-toggle {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            color: #b3b3b3;
            font-size: 1.1rem;
        }
        
        .password-toggle:hover {
            color: #9333ea;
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
        
        .btn-register {
            background-color: transparent;
            border: 1px solid #9333ea;
            border-radius: 5px;
            padding: 10px;
            color: #9333ea;
            width: 100%;
            text-decoration: none;
            display: block;
            text-align: center;
        }
        
        .btn-register:hover {
            background-color: rgba(147, 51, 234, 0.1);
            color: #a855f7;
        }
        
        .back-link {
            color: #9333ea;
            text-decoration: none;
            font-size: 0.9rem;
        }
        
        .back-link:hover {
            color: #a855f7;
        }
        
        .forgot-link {
            color: #9333ea;
            text-decoration: none;
            font-size: 0.9rem;
        }
        
        .forgot-link:hover {
            color: #a855f7;
            text-decoration: underline;
        }
        
        .form-check-input {
            background-color: #1a1a1a;
            border-color: #404040;
        }
        
        .form-check-input:checked {
            background-color: #9333ea;
            border-color: #9333ea;
        }
        
        .form-check-input:focus {
            border-color: #9333ea;
            box-shadow: 0 0 0 0.2rem rgba(147, 51, 234, 0.25);
        }
        
        .form-check-label {
            color: #b3b3b3;
        }
        
        .alert-danger {
            background-color: #3d1a1a;
            border-color: #5a2a2a;
            color: #f8b4b4;
        }
        
        .alert-success {
            background-color: #1a3d1a;
            border-color: #2a5a2a;
            color: #b4f8b4;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="login-card">
            <a href="{{ url()->previous() ?? url('/') }}" class="back-link">
                <i class="bi bi-arrow-left"></i> Kembali
            </a>
            
            <div class="login-header">
                <i class="bi bi-book"></i>
                <h4>Login Perpustakaan</h4>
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
            
            @session('status')
                <div class="alert alert-success">
                    {{ $value }}
                </div>
            @endsession
            
            <form method="POST" action="{{ route('login') }}">
                @csrf
                
                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" 
                           class="form-control" 
                           id="email" 
                           name="email" 
                           value="{{ old('email') }}" 
                           required 
                           autofocus 
                           autocomplete="username">
                </div>
                
                <div class="mb-3">
                    <label for="password" class="form-label">Password</label>
                    <div class="password-wrapper">
                        <input type="password" 
                               class="form-control" 
                               id="password" 
                               name="password" 
                               required 
                               autocomplete="current-password">
                        <i class="bi bi-eye-slash password-toggle" id="togglePassword"></i>
                    </div>
                </div>
                
                <div class="mb-3 form-check">
                    <input type="checkbox" class="form-check-input" id="remember_me" name="remember">
                    <label class="form-check-label" for="remember_me">Ingat saya</label>
                </div>
                
                @if (Route::has('password.request'))
                    <div class="mb-3">
                        <a href="{{ route('password.request') }}" class="forgot-link">Lupa password?</a>
                    </div>
                @endif
                
                <button type="submit" class="btn btn-login mb-2">Login</button>
                
                @if (Route::has('register'))
                    <a href="{{ route('register') }}" class="btn btn-register">Daftar Akun Baru</a>
                @endif
            </form>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const togglePassword = document.getElementById('togglePassword');
        const password = document.getElementById('password');
        
        togglePassword.addEventListener('click', function() {
            const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
            password.setAttribute('type', type);
            
            this.classList.toggle('bi-eye');
            this.classList.toggle('bi-eye-slash');
        });
    </script>
</body>
</html>