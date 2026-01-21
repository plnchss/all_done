<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'ВЕЩИ.КОМ')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary-bg: #2d0a1a;
            --accent-pink: #d63384;
            --deep-berry: #85144b;
        }

        body { 
            background-color: #fcf8f9; 
            font-family: 'Inter', sans-serif;
            color: #2d0a1a;
        }

        /* Навигация */
        .navbar { 
            background: linear-gradient(135deg, var(--primary-bg) 0%, var(--deep-berry) 100%) !important;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
            padding: 0.8rem 0;
        }
        .navbar-brand {
            font-weight: 800;
            letter-spacing: -0.5px;
            color: #fff !important;
        }
        .nav-link {
            font-weight: 500;
            color: rgba(255,255,255,0.8) !important;
            transition: 0.3s;
            padding: 0.5rem 1rem !important;
        }
        .nav-link:hover { color: #fff !important; }
        
        /* Стили для нашей директивы @active */
        .nav-link.active {
            color: #fff !important;
            background: rgba(255,255,255,0.15);
            border-radius: 8px;
        }

        .card { 
            border: none;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(45, 10, 26, 0.05); 
            margin-bottom: 20px; 
        }

        .my-thing-row {
            background-color: #fff0f6 !important;
            border-left: 4px solid var(--accent-pink) !important;
        }
        
        /* Уведомления Pusher */
        .pusher-notification {
            position: fixed;
            top: 80px;
            right: 20px;
            background: white;
            color: var(--primary-bg);
            padding: 20px;
            border-radius: 15px;
            z-index: 10000;
            width: 350px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.2);
            border-bottom: 4px solid var(--accent-pink);
            animation: slideIn 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }
        
        @keyframes slideIn {
            from { transform: translateX(120%); opacity: 0; }
            to { transform: translateX(0); opacity: 1; }
        }

        .alert { border-radius: 12px; border: none; }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark sticky-top">
    <div class="container">
        <a class="navbar-brand" href="{{ route('dashboard') }}">
            <i class="fas fa-gem me-2"></i>ВЕЩИ.КОМ
        </a>
        
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        
        <div class="collapse navbar-collapse" id="navbarNav">
            @auth
            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <a class="nav-link @active('dashboard')" href="{{ route('dashboard') }}">Главная</a>
                </li>
                
                <li class="nav-item dropdown">
                    {{-- Здесь проверяем, если маршрут начинается на things. --}}
                    <a class="nav-link dropdown-toggle @active('things.*')" href="#" id="thingsDropdown" data-bs-toggle="dropdown">Вещи</a>
                    <ul class="dropdown-menu shadow border-0">
                        <li><a class="dropdown-item" href="{{ route('things.index') }}">Общий список</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item" href="{{ route('things.my') }}">Мои вещи</a></li>
                        <li><a class="dropdown-item" href="{{ route('things.used') }}">Используемые другими</a></li>
                        <li><a class="dropdown-item" href="{{ route('things.borrowed') }}">Взятые мной</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item" href="{{ route('things.repair') }}">В ремонте</a></li>
                        <li><a class="dropdown-item" href="{{ route('things.work') }}">В работе</a></li>
                    </ul>
                </li>
                
                <li class="nav-item">
                    <a class="nav-link @active('places.*')" href="{{ route('places.index') }}">Места</a>
                </li>
                
                <li class="nav-item">
                    <a class="nav-link @active('archived.*')" href="{{ route('archived.index') }}">Архив</a>
                </li>

                @include('components.notifications')
            </ul>
            
            <ul class="navbar-nav align-items-center">
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle d-flex align-items-center" href="#" id="userDropdown" data-bs-toggle="dropdown">
                        <div class="avatar-sm me-2 bg-light text-dark rounded-circle text-center" style="width:30px; height:30px; line-height:30px; font-size: 14px; font-weight: bold;">
                            {{ substr(Auth::user()->name, 0, 1) }}
                        </div>
                        {{ Auth::user()->name }}
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end shadow border-0">
                        @can('admin')
                            <li><span class="dropdown-item-text text-danger fw-bold"><i class="fas fa-user-shield me-2"></i>Admin</span></li>
                            <li><hr class="dropdown-divider"></li>
                        @endcan
                        <li>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="dropdown-item text-muted">
                                    <i class="fas fa-sign-out-alt me-2"></i>Выйти
                                </button>
                            </form>
                        </li>
                    </ul>
                </li>
            </ul>
            @endauth
        </div>
    </div>
</nav>

<div class="container mt-4">
    @if(session('success'))
        <div class="alert alert-success shadow-sm border-start border-success border-4">
            <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
        </div>
    @endif
    
    @yield('content')
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://js.pusher.com/7.0/pusher.min.js"></script>

<script>
    const CURRENT_USER_ID = {{ Auth::id() ?? 'null' }};
    const pusher = new Pusher('{{ env("PUSHER_APP_KEY") }}', {
        cluster: '{{ env("PUSHER_APP_CLUSTER") }}',
        forceTLS: true
    });

    const channel = pusher.subscribe('things');
    channel.bind('thing.created', function(data) {
        showCustomNotification(data, 'thing');
    });

    const placesChannel = pusher.subscribe('places');
    placesChannel.bind('place.created', function(data) {
        showCustomNotification(data, 'place');
    });

    function showCustomNotification(data, type) {
        const isCreator = CURRENT_USER_ID && data.user_id == CURRENT_USER_ID;
        const notification = document.createElement('div');
        notification.className = `pusher-notification ${isCreator ? 'creator' : ''}`;
        
        const title = type === 'thing' ? (isCreator ? 'Вы создали вещь!' : 'Новая вещь!') : (isCreator ? 'Место создано!' : 'Новое место!');
        const name = type === 'thing' ? data.thing_name : data.place_name;

        notification.innerHTML = `
            <div class="d-flex align-items-center mb-2">
                <i class="fas ${type === 'thing' ? 'fa-box' : 'fa-map-marker-alt'} me-2 text-pink"></i>
                <h6 class="mb-0 fw-bold">${title}</h6>
            </div>
            <p class="small text-muted mb-2">"${name}"</p>
            <div class="d-flex justify-content-between align-items-center">
                <span class="small opacity-75">${data.time || 'Только что'}</span>
                <a href="${data.url}" class="btn btn-sm btn-outline-dark" style="border-radius:8px; font-size:12px">Открыть</a>
            </div>
        `;
        
        document.body.appendChild(notification);
        setTimeout(() => {
            notification.style.opacity = '0';
            notification.style.transform = 'translateX(100%)';
            notification.style.transition = '0.5s';
            setTimeout(() => notification.remove(), 500);
        }, 6000);
    }
</script>

@stack('scripts')
<footer class="text-center py-4 mt-5 text-muted small">
    Назаренко Полина | Группа 241-3210 | &copy; {{ date('Y') }}
</footer>
</body>
</html>