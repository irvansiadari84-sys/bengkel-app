<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Sistem Persediaan Barang Bengkel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        
        body {
            font-family: 'Inter', sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #e8edf5 0%, #d0dbe8 100%);
            position: relative;
            padding: 20px;
        }

        body::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-image: 
                radial-gradient(circle at 20% 50%, rgba(26, 60, 92, 0.03) 0%, transparent 50%),
                radial-gradient(circle at 80% 50%, rgba(26, 60, 92, 0.03) 0%, transparent 50%),
                radial-gradient(circle at 50% 0%, rgba(26, 60, 92, 0.02) 0%, transparent 30%);
            pointer-events: none;
        }

        .shape {
            position: absolute;
            border-radius: 50%;
            opacity: 0.05;
            pointer-events: none;
        }
        .shape-1 { width: 300px; height: 300px; background: #1a3c5c; top: -100px; right: -100px; }
        .shape-2 { width: 200px; height: 200px; background: #1a3c5c; bottom: -50px; left: -50px; }
        .shape-3 { width: 150px; height: 150px; background: #1a3c5c; top: 50%; left: 50%; transform: translate(-50%, -50%); }

        .login-card {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(20px);
            border-radius: 32px;
            box-shadow: 
                0 25px 50px -12px rgba(0, 0, 0, 0.15),
                0 0 0 1px rgba(255, 255, 255, 0.5) inset;
            overflow: hidden;
            width: 100%;
            max-width: 460px;
            position: relative;
            z-index: 1;
            animation: fadeUp 0.6s ease-out;
        }

        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .login-header {
            padding: 40px 32px 32px;
            text-align: center;
            background: linear-gradient(135deg, #1a3c5c 0%, #0f2c44 100%);
            position: relative;
            overflow: hidden;
        }

        .login-header::after {
            content: "";
            position: absolute;
            top: -50%;
            right: -50%;
            width: 100%;
            height: 100%;
            background: radial-gradient(circle, rgba(255,255,255,0.05) 0%, transparent 70%);
            pointer-events: none;
        }

        .login-icon {
            width: 80px;
            height: 80px;
            background: rgba(255, 255, 255, 0.12);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 16px;
            font-size: 36px;
            color: white;
            position: relative;
            z-index: 1;
            border: 1px solid rgba(255, 255, 255, 0.15);
        }

        .login-header h3 {
            color: white;
            font-weight: 700;
            font-size: 26px;
            letter-spacing: -0.5px;
            margin-bottom: 4px;
            position: relative;
            z-index: 1;
        }

        .login-header p {
            color: rgba(255, 255, 255, 0.6);
            font-size: 14px;
            font-weight: 400;
            position: relative;
            z-index: 1;
        }

        .login-body {
            padding: 32px 32px 36px;
        }

        .form-label {
            font-weight: 600;
            font-size: 13px;
            color: #1f3a5c;
            margin-bottom: 6px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .form-label i {
            color: #6a8aaa;
            font-size: 14px;
            width: 18px;
        }

        .form-control {
            border-radius: 14px;
            padding: 12px 18px;
            font-size: 15px;
            border: 1.5px solid #e2e9f2;
            background: #f8fafd;
            transition: all 0.25s ease;
            font-family: 'Inter', sans-serif;
        }

        .form-control:focus {
            border-color: #1a3c5c;
            box-shadow: 0 0 0 4px rgba(26, 60, 92, 0.1);
            background: white;
        }

        .form-control::placeholder {
            color: #b0c4d8;
            font-size: 14px;
        }

        .btn-login {
            background: linear-gradient(135deg, #1a3c5c 0%, #0f2c44 100%);
            border: none;
            padding: 14px;
            border-radius: 14px;
            font-weight: 600;
            font-size: 16px;
            width: 100%;
            color: white;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 28px -8px rgba(26, 60, 92, 0.4);
        }

        .btn-login:active {
            transform: translateY(0px);
        }

        .btn-login i {
            margin-right: 10px;
        }

        .alert {
            border-radius: 14px;
            border: none;
            font-size: 14px;
            padding: 12px 18px;
        }

        .alert-danger {
            background: #fef2f2;
            color: #b91c1c;
        }

        @media (max-width: 480px) {
            .login-header { padding: 32px 24px 24px; }
            .login-header h3 { font-size: 22px; }
            .login-body { padding: 24px 20px 28px; }
            .login-icon { width: 64px; height: 64px; font-size: 28px; }
            .form-control { padding: 10px 16px; font-size: 14px; }
            .btn-login { padding: 12px; font-size: 15px; }
        }

        .form-control:-webkit-autofill {
            -webkit-box-shadow: 0 0 0 1000px #f8fafd inset !important;
            -webkit-text-fill-color: #1f3a5c !important;
        }
    </style>
</head>
<body>

    {{-- Floating Shapes --}}
    <div class="shape shape-1"></div>
    <div class="shape shape-2"></div>
    <div class="shape shape-3"></div>

    <div class="login-card">
        {{-- HEADER --}}
        <div class="login-header">
            <div class="login-icon">
                <i class="fas fa-boxes"></i>
            </div>
            <h3>Sistem Persediaan Barang</h3>
            <p>Bengkel Maruli Motor</p>
        </div>

        {{-- BODY --}}
        <div class="login-body">

            {{-- ERROR MESSAGE --}}
            @if(session('error'))
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-circle me-2"></i> {{ session('error') }}
                </div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-circle me-2"></i> {{ $errors->first() }}
                </div>
            @endif

            {{-- FORM --}}
            <form method="POST" action="{{ route('login') }}">
                @csrf

                <div class="mb-4">
                    <label class="form-label"><i class="fas fa-user"></i> Username</label>
                    <input type="text" name="username" class="form-control @error('username') is-invalid @enderror" 
                           value="{{ old('username') }}" required autofocus placeholder="Masukkan username">
                    @error('username')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="form-label"><i class="fas fa-lock"></i> Password</label>
                    <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" 
                           required placeholder="Masukkan password">
                    @error('password')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <button type="submit" class="btn-login">
                    <i class="fas fa-sign-in-alt"></i> Masuk ke Sistem
                </button>
            </form>

        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>