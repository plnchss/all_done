<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ВЕЩИ.КОМ — Учет и контроль</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --bg-dark: #2d0a1a; 
            --primary-pink: #d63384;
            --accent-magenta: #85144b;
            --soft-rose: #fce4ec;
        }
        
        body { 
            background-color: #fdfafd; 
            font-family: 'Inter', system-ui, -apple-system, sans-serif; 
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        .content-wrapper { flex: 1 0 auto; }
        
        .navbar { 
            background: var(--bg-dark) !important; 
            border-bottom: 3px solid var(--primary-pink);
            padding: 15px 0;
        }

        .hero-banner {
            background: linear-gradient(135deg, rgba(133, 20, 75, 0.95) 0%, rgba(214, 51, 132, 0.9) 100%), 
                        url('https://images.unsplash.com/photo-1506645292803-579c17d4ba6a?auto=format&fit=crop&w=1350&q=80');
            background-size: cover;
            color: white;
            padding: 80px 0 100px 0;
            text-align: center;
            clip-path: polygon(0 0, 100% 0, 100% 85%, 0% 100%);
        }

        .stats-card {
            background: white;
            border: none;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(133, 20, 75, 0.1);
            border-left: 6px solid var(--primary-pink);
            margin-top: -50px;
        }

        .thing-card {
            border: 1px solid rgba(214, 51, 132, 0.1);
            border-radius: 16px;
            transition: all 0.4s ease;
            background: white;
            height: 100%;
        }
        .thing-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 15px 35px rgba(133, 20, 75, 0.15);
        }

        .owner-badge {
            background: var(--soft-rose);
            color: var(--accent-magenta);
            padding: 5px 12px;
            border-radius: 30px;
            font-size: 0.8rem;
            font-weight: 600;
        }

        .btn-pink {
            background-color: var(--primary-pink);
            color: white;
            border-radius: 8px;
            padding: 8px 20px;
        }
        .btn-pink:hover { background-color: var(--accent-magenta); color: white; }

        /* ФУТЕР */
        footer {
            flex-shrink: 0;
            background: var(--bg-dark);
            color: white;
            padding: 30px 0;
            border-top: 4px solid var(--primary-pink);
            margin-top: 50px;
        }
        .footer-text { opacity: 0.8; font-weight: 300; letter-spacing: 1px; }
        .footer-name { color: var(--primary-pink); font-weight: 600; }
    </style>
</head>
<body>
    <div class="content-wrapper">
        <nav class="navbar navbar-expand-lg navbar-dark">
            <div class="container">
                <a class="navbar-brand fw-bold" href="/"><i class="fas fa-gem me-2"></i> </a>
                <div class="navbar-nav ms-auto">
                    <a class="nav-link text-white me-3" href="{{ route('login') }}">Войти</a>
                    <a class="btn btn-pink" href="{{ route('register') }}">Регистрация</a>
                </div>
            </div>
        </nav>

        <header class="hero-banner">
            <div class="container">
                <h1 class="display-4 fw-bold mb-3">Онлайн-склад</h1>
                <p class="lead">Система контроля имущества и инструментов</p>
            </div>
        </header>

        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-10">
                    <div class="card stats-card p-2 mb-5">
                        <div class="card-body d-flex align-items-center justify-content-between">
                            <h4 class="mb-0 fw-bold" style="color: var(--accent-magenta)">{{ $totalThings }} единиц в базе</h4>
                        </div>
                    </div>

                    <h3 class="text-center mb-4 fw-bold" style="color: var(--bg-dark)">Новые поступления</h3>
                    
                    <div class="row g-4 mb-5">
                        @forelse($recentThings as $thing)
                            <div class="col-md-6">
                                <div class="thing-card card">
                                    <div class="card-body p-4">
                                        <div class="d-flex justify-content-between align-items-start mb-3">
                                            <h5 class="fw-bold text-dark mb-0">{{ $thing->name }}</h5>
                                            <span class="owner-badge">{{ $thing->owner->name }}</span>
                                        </div>
                                        <p class="text-muted small mb-4">{{ Str::limit($thing->description, 100) }}</p>
                                        <div class="d-flex justify-content-between align-items-center pt-3 border-top">
                                            <span class="small text-secondary">{{ $thing->created_at->format('d.m.Y') }}</span>
                                            @if($thing->currentUsage())
                                                <span class="badge bg-light text-danger border border-danger">Занято</span>
                                            @else
                                                <span class="badge bg-light text-success border border-success">Свободно</span>
                                            @endif
                                        </div>
                                        <a href="{{ route('things.show', $thing) }}" class="stretched-link"></a>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <p class="text-center text-muted">Пока записей нет</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>

    <footer>
        <div class="container text-center">
            <div class="row">
                <div class="col-12">
                    <h5 class="mb-0">Выполнила: <span class="footer-name">Назаренко Полина</span></h5>
                    <p class="mt-2 mb-0 opacity-50 small">Группа: 241-3210 </p>
                </div>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>