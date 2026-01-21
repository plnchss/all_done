<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Регистрация — ВЕЩИ.КОМ</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #2d0a1a 0%, #85144b 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            font-family: 'Inter', sans-serif;
            padding: 40px 0;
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
            margin-bottom: 5px;
            display: block;
            text-decoration: none;
        }
        .form-control {
            border-radius: 10px;
            padding: 10px 15px;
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
            margin-top: 10px;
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
            text-align: center;
            color: rgba(255,255,255,0.5);
            font-size: 0.8rem;
            margin-top: 20px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-5">
                <div class="card login-card">
                    <div class="login-header">
                        <a href="/" class="brand-logo">
                            <i class="fas fa-gem me-2"></i>ВЕЩИ.КОМ
                        </a>
                        <h5 class="text-muted fw-normal">Создание аккаунта</h5>
                    </div>
                    
                    <div class="card-body p-4 pt-2">
                        <form method="POST" action="{{ route('register') }}">
                            @csrf
                            
                            <div class="mb-3">
                                <label for="name" class="form-label small fw-bold text-muted text-uppercase">Ваше имя</label>
                                <input type="text" class="form-control @error('name') is-invalid @enderror" 
                                       id="name" name="name" value="{{ old('name') }}" 
                                       placeholder="Иван Иванов" required autofocus>
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="mb-3">
                                <label for="email" class="form-label small fw-bold text-muted text-uppercase">Email адрес</label>
                                <input type="email" class="form-control @error('email') is-invalid @enderror" 
                                       id="email" name="email" value="{{ old('email') }}" 
                                       placeholder="example@mail.ru" required>
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="password" class="form-label small fw-bold text-muted text-uppercase">Пароль</label>
                                    <input type="password" class="form-control @error('password') is-invalid @enderror" 
                                           id="password" name="password" placeholder="••••••••" required>
                                    @error('password')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="password_confirmation" class="form-label small fw-bold text-muted text-uppercase">Повтор</label>
                                    <input type="password" class="form-control" 
                                           id="password_confirmation" name="password_confirmation" 
                                           placeholder="••••••••" required>
                                </div>
                            </div>

                            <div class="d-grid gap-2">
                                <button type="submit" class="btn btn-login">
                                    Создать профиль <i class="fas fa-user-plus ms-2"></i>
                                </button>
                                <div class="text-center mt-3">
                                    <a href="{{ route('login') }}" class="btn btn-link-custom">
                                        Уже есть аккаунт? Войти
                                    </a>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
                <div class="footer-credit">
                    Назаренко Полина | Группа 241-3210
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>