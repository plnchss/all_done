@extends('layouts.app')

@section('title', 'Уведомление')

@section('content')
<div class="container py-4">
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('notifications.index') }}" style="color: #85144b;">Список</a></li>
            <li class="breadcrumb-item active">Детали уведомления</li>
        </ol>
    </nav>

    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card border-0 shadow-lg overflow-hidden" style="border-radius: 20px;">
                <div class="card-header p-4 text-white d-flex justify-content-between align-items-center" 
                     style="background: linear-gradient(135deg, #2d0a1a 0%, #85144b 100%);">
                    <h4 class="mb-0 fw-bold">{{ $notification->title }}</h4>
                    <i class="fas fa-bell fa-lg opacity-50"></i>
                </div>
                
                <div class="card-body p-5">
                    <div class="mb-4 pb-4 border-bottom">
                        <p class="lead text-dark" style="font-size: 1.25rem;">{{ $notification->message }}</p>
                    </div>
                    
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="p-3 bg-light rounded-3">
                                <label class="small text-uppercase fw-bold text-muted d-block mb-1">Отправитель</label>
                                <span class="fw-bold"><i class="fas fa-user-circle me-2 text-pink"></i>{{ $notification->fromUser->name }}</span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="p-3 bg-light rounded-3">
                                <label class="small text-uppercase fw-bold text-muted d-block mb-1">Связанный объект</label>
                                <a href="{{ route('things.show', $notification->thing) }}" class="fw-bold text-decoration-none" style="color: #d63384;">
                                    <i class="fas fa-box me-2"></i>{{ $notification->thing->name }}
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="card-footer p-4 bg-white border-top-0 d-flex flex-column flex-md-row justify-content-between align-items-center">
                    <a href="{{ route('notifications.index') }}" class="btn btn-light rounded-pill px-4 mb-3 mb-md-0">
                        <i class="fas fa-arrow-left me-2"></i> Вернуться
                    </a>

                    @if(!$notification->read)
                        <form action="{{ route('notifications.read', $notification) }}" method="POST" id="mark-read-form">
                            @csrf
                            <button type="submit" class="btn rounded-pill px-4 text-white shadow-sm" style="background: #d63384;">
                                <i class="fas fa-check-double me-2"></i> Ознакомлен
                            </button>
                        </form>
                    @else
                        <div class="badge bg-light text-success p-2 rounded-3">
                            <i class="fas fa-check-circle me-1"></i> Прочитано {{ $notification->read_at->format('d.m.Y в H:i') }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Оставляем JS Максима, он функционально полезен, просто добавим ему красоты в алерты --}}
@if(!$notification->read)
<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('mark-read-form');
    if (form) {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            const button = form.querySelector('button');
            button.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span> Секунду...';
            button.disabled = true;
            
            fetch(this.action, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                }
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    button.innerHTML = '<i class="fas fa-heart me-2"></i> Принято!';
                    setTimeout(() => location.reload(), 800);
                }
            })
            .catch(() => {
                button.disabled = false;
                button.innerHTML = 'Ошибка';
            });
        });
    }
});
</script>
@endif
@endsection