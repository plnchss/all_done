@extends('layouts.app')

@section('title', 'Каталог ресурсов')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-end mb-5">
        <div>
            <h1 class="fw-bold mb-1" style="color: #2d0a1a;">Каталог вещей</h1>
            <p class="text-muted mb-0">Все доступные ресурсы организации в одном месте</p>
        </div>
        @auth
            <a href="{{ route('things.create') }}" class="btn btn-dark rounded-pill px-4 shadow-sm">
                <i class="fas fa-plus me-2"></i>Добавить вещь
            </a>
        @endauth
    </div>

    @guest
        <div class="alert border-0 shadow-sm d-flex align-items-center mb-5" style="background-color: #f8f9fa; border-radius: 15px;">
            <i class="fas fa-unlock-alt text-pink me-3 fs-4"></i>
            <div>
                Хотите забронировать вещь? <a href="{{ route('login') }}" class="fw-bold text-pink">Войдите</a> или <a href="{{ route('register') }}" class="fw-bold text-pink">создайте аккаунт</a>.
            </div>
        </div>
    @endguest

    <div class="row g-4">
        @forelse($things as $thing)
            <div class="col-md-6 col-lg-4">
                <div class="card h-100 border-0 shadow-sm hover-up" style="border-radius: 20px;">
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <h5 class="fw-bold text-dark mb-0">{{ Str::limit($thing->name, 40) }}</h5>
                            @if(Auth::check() && $thing->master == Auth::id())
                                <span class="badge bg-pink-light text-pink rounded-pill">Моя вещь</span>
                            @endif
                        </div>

                        <p class="text-muted small mb-4" style="height: 4.5em; overflow: hidden;">
                            {{ Str::limit($thing->description, 120) }}
                        </p>

                        <div class="d-flex align-items-center mb-3">
                            <div class="bg-light rounded-circle p-2 me-2">
                                <i class="fas fa-user-tie text-muted small"></i>
                            </div>
                            <div class="small">
                                <span class="text-muted d-block" style="font-size: 0.7rem; text-uppercase;">Владелец</span>
                                {{-- ИСПРАВЛЕНО: добавлена проверка owner --}}
                                <span class="fw-bold text-dark">{{ $thing->master == Auth::id() ? 'Вы' : ($thing->owner?->name ?? 'Неизвестен') }}</span>
                            </div>
                        </div>

                        @if($thing->isInUse())
                            <div class="p-2 px-3 bg-warning bg-opacity-10 border border-warning border-opacity-25 rounded-3 mb-2">
                                <small class="text-dark">
                                    <i class="fas fa-hand-holding-heart me-1"></i> 
                                    {{-- ИСПРАВЛЕНО: заменено на currentUser() и добавлен null-safe --}}
                                    У пользователя: <b>{{ $thing->currentUser()?->name ?? 'Не назначен' }}</b>
                                </small>
                            </div>
                        @else
                            <div class="p-2 px-3 bg-success bg-opacity-10 border border-success border-opacity-25 rounded-3 mb-2">
                                <small class="text-success fw-bold">
                                    <i class="fas fa-check-circle me-1"></i> Свободна
                                </small>
                            </div>
                        @endif
                    </div>

                    <div class="card-footer bg-white border-0 p-4 pt-0">
                        <div class="d-grid gap-2">
                            <a href="{{ route('things.show', $thing) }}" class="btn btn-outline-dark rounded-pill py-2 small">
                                Подробнее
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12 text-center py-5">
                <img src="https://cdn-icons-png.flaticon.com/512/4076/4076432.png" alt="Empty" style="width: 80px; opacity: 0.5;">
                <h4 class="mt-4 fw-bold">Вещей пока нет</h4>
                <p class="text-muted">Станьте первым, кто добавит ресурс в систему!</p>
            </div>
        @endforelse
    </div>

    <div class="mt-5 d-flex justify-content-center">
        {{ $things->links() }}
    </div>
</div>

<style>
    .hover-up { transition: transform 0.3s ease; }
    .hover-up:hover { transform: translateY(-5px); }
    .bg-pink-light { background-color: rgba(133, 20, 75, 0.1); }
    .text-pink { color: #85144b; }
</style>
@endsection