@extends('layouts.app')

@section('title', 'Панель управления')

@section('content')
<style>
    .dash-card {
        border: none;
        border-radius: 15px;
        box-shadow: 0 5px 20px rgba(133, 20, 75, 0.05);
        margin-bottom: 2rem;
        overflow: hidden;
    }
    .dash-card .card-header {
        background: linear-gradient(45deg, #2d0a1a, #85144b);
        color: white;
        padding: 1.2rem;
        border: none;
    }
    .list-group-item {
        border-left: none;
        border-right: none;
        transition: 0.3s;
        padding: 1rem 1.25rem;
    }
    .list-group-item:hover {
        background-color: #fff0f6;
    }
    .btn-action {
        border-radius: 8px;
        padding: 0.5rem 1rem;
        font-weight: 600;
        transition: 0.3s;
    }
    .badge-status {
        padding: 0.5em 1em;
        border-radius: 30px;
    }
    .icon-box {
        width: 40px;
        height: 40px;
        background: #fce4ec;
        color: #d63384;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 10px;
        margin-right: 15px;
    }
</style>

<div class="container py-4">
    <div class="row mb-4">
        <div class="col-12">
            <h2 class="fw-bold" style="color: #2d0a1a;">Добро пожаловать, {{ auth()->user()->name }}!</h2>
            <p class="text-muted">Сегодня {{ now()->translatedFormat('j F Y') }}</p>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-6">
            <div class="card dash-card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="fas fa-boxes me-2"></i> Моё имущество</h5>
                    <span class="badge bg-white text-dark rounded-pill">{{ $myThings->count() }}</span>
                </div>
                <div class="card-body p-0">
                    @if($myThings->count() > 0)
                        <div class="list-group list-group-flush">
                            @foreach($myThings as $thing)
                                <a href="{{ route('things.show', $thing) }}" class="list-group-item list-group-item-action d-flex align-items-center">
                                    <div class="icon-box">
                                        <i class="fas fa-tools"></i>
                                    </div>
                                    <div class="flex-grow-1">
                                        <div class="d-flex w-100 justify-content-between">
                                            <h6 class="mb-0 fw-bold">{{ $thing->name }}</h6>
                                            <small>
                                                @if($thing->usages->count() > 0)
                                                    <span class="badge bg-warning text-dark badge-status">Занято</span>
                                                @else
                                                    <span class="badge bg-success badge-status">Свободно</span>
                                                @endif
                                            </small>
                                        </div>
                                        <div class="text-muted small mt-1">{{ Str::limit($thing->description, 45) }}</div>
                                    </div>
                                </a>
                            @endforeach
                        </div>
                    @else
                        <div class="p-5 text-center">
                            <i class="fas fa-box-open fa-3x text-light mb-3"></i>
                            <p class="text-muted">У вас пока нет зарегистрированных вещей</p>
                        </div>
                    @endif
                    
                    <div class="p-3 bg-light border-top d-flex gap-2">
                        <a href="{{ route('things.create') }}" class="btn btn-pink btn-sm btn-action">
                            <i class="fas fa-plus me-1"></i> Добавить
                        </a>
                        <a href="{{ route('things.my') }}" class="btn btn-outline-secondary btn-sm btn-action">
                            Смотреть все
                        </a>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-lg-6">
            <div class="card dash-card">
                <div class="card-header d-flex justify-content-between align-items-center" style="background: linear-gradient(45deg, #85144b, #d63384);">
                    <h5 class="mb-0"><i class="fas fa-hand-holding-heart me-2"></i> Взято в работу</h5>
                </div>
                <div class="card-body p-0">
                    @if($borrowedThings->count() > 0)
                        <div class="list-group list-group-flush">
                            @foreach($borrowedThings as $usage)
                                <div class="list-group-item d-flex align-items-start">
                                    <div class="icon-box" style="background: #e3f2fd; color: #1976d2;">
                                        <i class="fas fa-user-tag"></i>
                                    </div>
                                    <div class="flex-grow-1">
                                        <div class="d-flex w-100 justify-content-between">
                                            <h6 class="mb-0 fw-bold">{{ $usage->thing->name }}</h6>
                                            <span class="text-primary fw-bold">{{ $usage->amount }} ед.</span>
                                        </div>
                                        <div class="mt-2" style="font-size: 0.85rem;">
                                            <span class="text-muted"><i class="fas fa-user me-1"></i> Владелец:</span> 
                                            <span class="fw-semibold">{{ $usage->thing->owner->name }}</span>
                                            <br>
                                            <span class="text-muted"><i class="fas fa-map-marker-alt me-1"></i> Локация:</span> 
                                            <span class="fw-semibold">{{ $usage->place->name }}</span>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="p-5 text-center">
                            <i class="fas fa-search fa-3x text-light mb-3"></i>
                            <p class="text-muted">Вы пока не брали чужих вещей</p>
                        </div>
                    @endif
                    
                    <div class="p-3 bg-light border-top d-flex gap-2">
                        <a href="{{ route('things.index') }}" class="btn btn-success btn-sm btn-action" style="background-color: #2e7d32;">
                            <i class="fas fa-search me-1"></i> Найти
                        </a>
                        <a href="{{ route('things.borrowed') }}" class="btn btn-outline-secondary btn-sm btn-action">
                            История
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection