@extends('layouts.app')

@section('title', 'На руках')

@section('content')
<div class="container py-4">
    <div class="row mb-4">
        <div class="col-md-8">
            <h1 class="fw-bold" style="color: #2d0a1a;">
                <i class="fas fa-briefcase me-2 text-warning"></i>У меня в использовании
            </h1>
            <p class="text-muted">Вещи, за которые вы несете материальную ответственность в данный момент</p>
        </div>
    </div>

    <div class="row">
        @forelse($usages as $usage)
            <div class="col-md-6 col-lg-4 mb-4">
                <div class="card h-100 border-0 shadow-sm hover-card" style="border-radius: 20px; transition: 0.3s;">
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <h5 class="fw-bold mb-0 text-dark">{{ $usage->thing->name }}</h5>
                            <span class="badge rounded-pill bg-warning text-dark px-3">В использовании</span>
                        </div>
                        
                        <p class="text-muted small mb-4" style="min-height: 40px;">
                            {{ Str::limit($usage->thing->description, 90) }}
                        </p>

                        <div class="p-3 rounded-4 mb-3" style="background-color: #fcfcfc; border: 1px dashed #ddd;">
                            <div class="d-flex justify-content-between mb-2 small">
                                <span class="text-muted">Количество:</span>
                                <span class="fw-bold">{{ $usage->formatted_amount }}</span>
                            </div>
                            <div class="d-flex justify-content-between mb-2 small">
                                <span class="text-muted">Владелец:</span>
                                <span class="fw-bold">{{ $usage->thing->owner->name }}</span>
                            </div>
                            <div class="d-flex justify-content-between small">
                                <span class="text-muted">Где находится:</span>
                                <span class="fw-bold text-pink text-end">{{ $usage->place->name }}</span>
                            </div>
                        </div>

                        <div class="d-flex align-items-center text-muted small mt-3">
                            <i class="far fa-clock me-2"></i>
                            Взято: {{ $usage->created_at->format('d.m.Y H:i') }}
                        </div>
                    </div>
                    
                    <div class="card-footer bg-white border-0 p-4 pt-0">
                        <a href="{{ route('things.show', $usage->thing) }}" class="btn btn-dark w-100 rounded-pill py-2 shadow-sm">
                            Смотреть детали <i class="fas fa-arrow-right ms-2 small"></i>
                        </a>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="text-center py-5 bg-white rounded-5 shadow-sm">
                    <div class="mb-3">
                        <i class="fas fa-mug-hot fa-4x opacity-25" style="color: #85144b;"></i>
                    </div>
                    <h4 class="text-dark fw-bold">У вас пока пусто</h4>
                    <p class="text-muted">Все вещи на своих местах. Можно отдыхать!</p>
                    <a href="{{ route('things.index') }}" class="btn btn-outline-dark rounded-pill px-4 mt-2">Найти вещь</a>
                </div>
            </div>
        @endforelse
    </div>

    <div class="mt-4">
        {{ $usages->links() }}
    </div>
</div>

<style>
    .hover-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 1rem 3rem rgba(133, 20, 75, 0.1) !important;
    }
    .text-pink { color: #85144b; }
</style>
@endsection