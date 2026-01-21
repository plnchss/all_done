<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Вход — ВЕЩИ.КОМ</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #2d0a1a 0%, #85144b 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            font-family: 'Inter', sans-serif;
        }
        .login-card {
            border: none;
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.3);
            overflow: hidden;
        }
        .login-header {
            background: white;
            padding: 30px 30px 10px;
            text-align: center;
            border: none;
        }
        .brand-logo {
            color: #d63384;
            font-size: 2rem;
            font-weight: 800;
            letter-spacing: -1px;
            margin-bottom: 10px;
            display: block;
            text-decoration: none;
        }
        .form-control {
            border-radius: 10px;
            padding: 12px 15px;
            border: 1px solid #eee;
            background: #fdfdfd;
        }
        .form-control:focus {
            box-shadow: 0 0 0 3px rgba(214, 51, 130, 0.1);
            border-color: #d63384;
        }
        .btn-login {
            background: #d63384;
            color: white;
            border: none;
            border-radius: 10px;
            padding: 12px;
            font-weight: 600;
            transition: 0.3s;
        }
        .btn-login:hover {
            background: #85144b;
            color: white;
            transform: translateY(-2px);
        }
        .btn-link-custom {
            color: #85144b;
            text-decoration: none;
            font-size: 0.9rem;
            font-weight: 500;
        }
        .btn-link-custom:hover {
            color: #d63384;
        }
        .footer-credit {
            position: absolute;
            bottom: 20px;
            width: 100%;
            text-align: center;
            color: rgba(255,255,255,0.5);
            font-size: 0.8rem;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-5 col-lg-4">
                <div class="card login-card">
                    <div class="login-header">
                        <a href="/" class="brand-logo">
                            <i class="fas fa-gem me-2"></i>ВЕЩИ.КОМ
                        </a>
                        <h5 class="text-muted fw-normal">Авторизация</h5>
                    </div>
                    
                    <div class="card-body p-4 pt-2">
                        <form method="POST" action="{{ route('login') }}">
                            @csrf
                            <div class="mb-3">
                                <label for="email" class="form-label small fw-bold text-muted">EMAIL АДРЕС</label>
                                <input type="email" class="form-control @error('email') is-invalid @enderror" 
                                       id="email" name="email" value="{{ old('email') }}" 
                                       placeholder="example@mail.com" required autofocus>
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="mb-4">
                                <label for="password" class="form-label small fw-bold text-muted">ПАРОЛЬ</label>
                                <input type="password" class="form-control @error('password') is-invalid @enderror" 
                                       id="password" name="password" placeholder="••••••••" required>
                                @error('password')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="d-grid gap-2">
                                <button type="submit" class="btn btn-login">
                                    Войти в систему <i class="fas fa-sign-in-alt ms-2"></i>
                                </button>
                                <div class="text-center mt-3">
                                    <a href="{{ route('register') }}" class="btn btn-link-custom">
                                        Создать новый аккаунт
                                    </a>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="footer-credit">
        Назаренко Полина | Группа 241-3210
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>