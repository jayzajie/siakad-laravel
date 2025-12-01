<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Login - SIAKAD</title>
    @vite(['resources/css/app.css'])
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            overflow: hidden;
        }

        .login-container {
            display: flex;
            min-height: 100vh;
            background: #000;
        }

        /* Left Side - Gradient Background */
        .login-left {
            flex: 1;
            background: linear-gradient(135deg, 
                #1a0033 0%,
                #4a0e4e 20%,
                #7b2869 40%,
                #c9184a 60%,
                #ff4d6d 80%,
                #0066ff 100%
            );
            position: relative;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 3rem;
            color: white;
            overflow: hidden;
        }

        .login-left::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: 
                linear-gradient(45deg, transparent 30%, rgba(255,255,255,0.05) 50%, transparent 70%),
                linear-gradient(-45deg, transparent 30%, rgba(255,255,255,0.05) 50%, transparent 70%);
            background-size: 200% 200%;
            animation: gradientShift 15s ease infinite;
            pointer-events: none;
        }

        @keyframes gradientShift {
            0%, 100% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
        }

        .quote-section {
            position: relative;
            z-index: 1;
        }

        .quote-label {
            font-size: 0.75rem;
            letter-spacing: 3px;
            text-transform: uppercase;
            opacity: 0.7;
            margin-bottom: 2rem;
        }

        .main-heading {
            font-size: 4rem;
            font-weight: 700;
            line-height: 1.1;
            margin-bottom: 1.5rem;
            font-family: 'Playfair Display', serif;
        }

        .sub-text {
            font-size: 1rem;
            line-height: 1.6;
            opacity: 0.9;
            max-width: 400px;
        }

        /* Right Side - Login Form */
        .login-right {
            flex: 1;
            background: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem;
        }

        .login-form-container {
            width: 100%;
            max-width: 420px;
        }

        .logo-section {
            text-align: center;
            margin-bottom: 3rem;
        }

        .logo-text {
            font-size: 1.5rem;
            font-weight: 600;
            color: #1a1a1a;
        }

        .welcome-title {
            font-size: 2.5rem;
            font-weight: 700;
            text-align: center;
            margin-bottom: 0.5rem;
            color: #1a1a1a;
            font-family: 'Playfair Display', serif;
        }

        .welcome-subtitle {
            text-align: center;
            color: #666;
            margin-bottom: 2.5rem;
            font-size: 0.95rem;
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 500;
            color: #1a1a1a;
            font-size: 0.95rem;
        }

        .form-input {
            width: 100%;
            padding: 0.875rem 1rem;
            border: 1px solid #e0e0e0;
            border-radius: 8px;
            font-size: 0.95rem;
            transition: all 0.3s ease;
            background: #f8f8f8;
        }

        .form-input:focus {
            outline: none;
            border-color: #4a0e4e;
            background: #fff;
            box-shadow: 0 0 0 3px rgba(74, 14, 78, 0.1);
        }

        .form-options {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
        }

        .checkbox-label {
            display: flex;
            align-items: center;
            font-size: 0.9rem;
            color: #666;
            cursor: pointer;
        }

        .checkbox-label input {
            margin-right: 0.5rem;
        }

        .forgot-link {
            font-size: 0.9rem;
            color: #4a0e4e;
            text-decoration: none;
            font-weight: 500;
        }

        .forgot-link:hover {
            text-decoration: underline;
        }

        .submit-btn {
            width: 100%;
            padding: 1rem;
            background: #000;
            color: #fff;
            border: none;
            border-radius: 8px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .submit-btn:hover {
            background: #1a1a1a;
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        }

        .signup-text {
            text-align: center;
            margin-top: 2rem;
            color: #666;
            font-size: 0.95rem;
        }

        .signup-link {
            color: #4a0e4e;
            text-decoration: none;
            font-weight: 600;
        }

        .signup-link:hover {
            text-decoration: underline;
        }

        .error-message {
            background: #fee;
            border: 1px solid #fcc;
            color: #c33;
            padding: 0.75rem;
            border-radius: 6px;
            margin-bottom: 1rem;
            font-size: 0.9rem;
        }

        /* Mobile Responsive */
        @media (max-width: 768px) {
            .login-container {
                flex-direction: column;
            }

            .login-left {
                min-height: 40vh;
                padding: 2rem;
            }

            .main-heading {
                font-size: 2.5rem;
            }

            .login-right {
                min-height: 60vh;
            }

            .welcome-title {
                font-size: 2rem;
            }
        }
    </style>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>
    <div class="login-container">
        <!-- Left Side - Gradient Background -->
        <div class="login-left">
            <div class="quote-section">
                <div class="quote-label">SIAKAD SMK NEGERI 1</div>
                <h1 class="main-heading">Sistem Informasi Akademik</h1>
                <p class="sub-text">
                    Platform terpadu untuk mengelola seluruh kegiatan akademik sekolah dengan mudah dan efisien.
                </p>
            </div>
        </div>

        <!-- Right Side - Login Form -->
        <div class="login-right">
            <div class="login-form-container">
                <div class="logo-section">
                    <div class="logo-text">🎓 SIAKAD</div>
                </div>

                <h2 class="welcome-title">Welcome Back</h2>
                <p class="welcome-subtitle">Masukkan email/NIS dan password untuk mengakses akun Anda</p>

                <!-- Session Status -->
                @if (session('status'))
                    <div class="error-message">
                        {{ session('status') }}
                    </div>
                @endif

                <!-- Validation Errors -->
                @if ($errors->any())
                    <div class="error-message">
                        @foreach ($errors->all() as $error)
                            <div>{{ $error }}</div>
                        @endforeach
                    </div>
                @endif

                <form method="POST" action="{{ route('login') }}">
                    @csrf

                    <!-- Email/NIS -->
                    <div class="form-group">
                        <label for="email" class="form-label">Email atau NIS</label>
                        <input 
                            id="email" 
                            type="text" 
                            name="email" 
                            class="form-input" 
                            placeholder="Masukkan email atau NIS"
                            value="{{ old('email') }}" 
                            required 
                            autofocus
                        >
                    </div>

                    <!-- Password -->
                    <div class="form-group">
                        <label for="password" class="form-label">Password</label>
                        <input 
                            id="password" 
                            type="password" 
                            name="password" 
                            class="form-input" 
                            placeholder="Masukkan password"
                            required
                        >
                    </div>

                    <!-- Remember Me & Forgot Password -->
                    <div class="form-options">
                        <label class="checkbox-label">
                            <input type="checkbox" name="remember">
                            <span>Remember me</span>
                        </label>
                        @if (Route::has('password.request'))
                            <a href="{{ route('password.request') }}" class="forgot-link">
                                Forgot Password?
                            </a>
                        @endif
                    </div>

                    <!-- Submit Button -->
                    <button type="submit" class="submit-btn">
                        Sign In
                    </button>
                </form>

                <!-- Sign Up Link -->
                <div class="signup-text">
                    Belum punya akun? <a href="{{ route('pendaftar.form') }}" class="signup-link">Daftar Sekarang</a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
