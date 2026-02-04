<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Perpustakaan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        body {
            background-color: #1a1a1a;
            min-height: 100vh;
            display: flex;
            align-items: center;
            padding: 20px 0;
        }
        
        .register-card {
            max-width: 450px;
            margin: 0 auto;
            background: #2d2d2d;
            border-radius: 8px;
            box-shadow: 0 2px 20px rgba(0, 0, 0, 0.5);
            padding: 30px;
        }
        
        .register-header {
            text-align: center;
            margin-bottom: 30px;
        }
        
        .register-header i {
            font-size: 3rem;
            color: #9333ea;
            margin-bottom: 10px;
        }
        
        .register-header h4 {
            color: #e5e5e5;
            font-weight: 600;
        }
        
        .form-label {
            color: #b3b3b3;
        }
        
        .form-control, .form-select {
            background-color: #1a1a1a;
            border: 1px solid #404040;
            border-radius: 5px;
            padding: 10px 12px;
            color: #e5e5e5;
        }
        
        .form-control:focus, .form-select:focus {
            background-color: #1a1a1a;
            border-color: #9333ea;
            box-shadow: 0 0 0 0.2rem rgba(147, 51, 234, 0.25);
            color: #e5e5e5;
        }
        
        .form-control::placeholder {
            color: #666;
        }
        
        textarea.form-control {
            min-height: 80px;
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
        
        .btn-register {
            background-color: #9333ea;
            border: none;
            border-radius: 5px;
            padding: 10px;
            color: white;
            width: 100%;
        }
        
        .btn-register:hover {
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
        
        .login-link {
            color: #9333ea;
            text-decoration: none;
            font-size: 0.9rem;
        }
        
        .login-link:hover {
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
        
        .terms-link {
            color: #9333ea;
            text-decoration: underline;
        }
        
        .terms-link:hover {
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
        <div class="register-card">
            <a href="{{ url()->previous() ?? url('/') }}" class="back-link">
                <i class="bi bi-arrow-left"></i> Kembali
            </a>
            
            <div class="register-header">
                <i class="bi bi-book"></i>
                <h4>Daftar Perpustakaan</h4>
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
            
            <form method="POST" action="{{ route('register') }}">
                @csrf
                
                <div class="mb-3">
                    <label for="name" class="form-label">Nama</label>
                    <input type="text" 
                           class="form-control" 
                           id="name" 
                           name="name" 
                           value="{{ old('name') }}" 
                           required 
                           autofocus 
                           autocomplete="name">
                </div>
                
                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" 
                           class="form-control" 
                           id="email" 
                           name="email" 
                           value="{{ old('email') }}" 
                           required 
                           autocomplete="username">
                </div>
                
                <div class="mb-3">
                    <label for="nomor_hp" class="form-label">Nomor HP</label>
                    <input type="text" 
                           class="form-control" 
                           id="nomor_hp" 
                           name="nomor_hp" 
                           value="{{ old('nomor_hp') }}" 
                           required 
                           autocomplete="tel">
                </div>
                
                <div class="mb-3">
                    <label for="nik" class="form-label">NIK</label>
                    <input type="text" 
                           class="form-control" 
                           id="nik" 
                           name="nik" 
                           value="{{ old('nik') }}" 
                           required 
                           autocomplete="off">
                </div>
                
                <div class="mb-3">
                    <label for="alamat" class="form-label">Alamat</label>
                    <textarea class="form-control" 
                              id="alamat" 
                              name="alamat" 
                              required>{{ old('alamat') }}</textarea>
                </div>
                
                <div class="mb-3">
                    <label for="password" class="form-label">Password</label>
                    <div class="password-wrapper">
                        <input type="password" 
                               class="form-control" 
                               id="password" 
                               name="password" 
                               required 
                               autocomplete="new-password">
                        <i class="bi bi-eye-slash password-toggle" id="togglePassword"></i>
                    </div>
                </div>
                
                <div class="mb-3">
                    <label for="password_confirmation" class="form-label">Konfirmasi Password</label>
                    <div class="password-wrapper">
                        <input type="password" 
                               class="form-control" 
                               id="password_confirmation" 
                               name="password_confirmation" 
                               required 
                               autocomplete="new-password">
                        <i class="bi bi-eye-slash password-toggle" id="togglePasswordConfirmation"></i>
                    </div>
                </div>
                
                @if (Laravel\Jetstream\Jetstream::hasTermsAndPrivacyPolicyFeature())
                    <div class="mb-3 form-check">
                        <input type="checkbox" class="form-check-input" id="terms" name="terms" required>
                        <label class="form-check-label" for="terms">
                            Saya setuju dengan 
                            <a href="{{ route('terms.show') }}" target="_blank" class="terms-link">Ketentuan Layanan</a> 
                            dan 
                            <a href="{{ route('policy.show') }}" target="_blank" class="terms-link">Kebijakan Privasi</a>
                        </label>
                    </div>
                @endif
                
                <div class="mb-3">
                    <a href="{{ route('login') }}" class="login-link">Sudah punya akun?</a>
                </div>
                
                <button type="submit" class="btn btn-register">Daftar</button>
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
        
        const togglePasswordConfirmation = document.getElementById('togglePasswordConfirmation');
        const passwordConfirmation = document.getElementById('password_confirmation');
        
        togglePasswordConfirmation.addEventListener('click', function() {
            const type = passwordConfirmation.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordConfirmation.setAttribute('type', type);
            
            this.classList.toggle('bi-eye');
            this.classList.toggle('bi-eye-slash');
        });
    </script>
</body>
</html>