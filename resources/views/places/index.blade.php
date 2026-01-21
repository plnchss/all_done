@extends('layouts.app')

@section('title', 'Места хранения')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="fw-bold mb-0" style="color: #2d0a1a;">Места хранения</h1>
            <p class="text-muted">Управление локациями и зонами размещения вещей</p>
        </div>
        <a href="{{ route('places.create') }}" class="btn btn-lg text-white shadow-sm" style="background: #85144b; border-radius: 12px;">
            <i class="fas fa-plus-circle me-2"></i>Добавить место
        </a>
    </div>

    <div class="row">
        @forelse($places as $place)
            <div class="col-md-6 col-lg-4 mb-4">
                <div class="card h-100 border-0 shadow-sm hover-shadow" style="border-radius: 20px; transition: 0.3s;">
                    <div style="height: 6px; background: {{ $place->repair ? '#dc3545' : ($place->work ? '#ffc107' : '#2d0a1a') }};"></div>
                    
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <h5 class="card-title fw-bold mb-0" style="color: #2d0a1a;">{{ $place->name }}</h5>
                            <div class="d-flex gap-1">
                                @if($place->repair)
                                    <span class="badge bg-danger-soft text-danger" title="На ремонте"><i class="fas fa-tools"></i></span>
                                @endif
                                @if($place->work)
                                    <span class="badge bg-warning-soft text-warning" title="В работе"><i class="fas fa-briefcase"></i></span>
                                @endif
                            </div>
                        </div>
                        
                        <p class="card-text text-muted mb-4" style="font-size: 0.9rem; min-height: 3rem;">
                            {{ Str::limit($place->description ?? 'Описание отсутствует', 80) }}
                        </p>
                        
                        <div class="d-flex align-items-center mb-3">
                            <div class="rounded-circle bg-light p-2 me-2 d-flex align-items-center justify-content-center" style="width: 35px; height: 35px;">
                                <i class="fas fa-box text-pink" style="font-size: 0.8rem;"></i>
                            </div>
                            <span class="small fw-bold text-dark">
                                Вещей: {{ $place->usages_count ?? $place->usages()->count() }}
                            </span>
                        </div>
                    </div>
                    
                    <div class="card-footer bg-white border-0 p-4 pt-0">
                        <div class="d-flex justify-content-between gap-2">
                            <a href="{{ route('places.show', $place) }}" class="btn btn-light flex-grow-1 rounded-pill btn-sm fw-bold">
                                <i class="fas fa-eye me-1"></i> Зайти
                            </a>
                            <a href="{{ route('places.edit', $place) }}" class="btn btn-outline-warning rounded-pill btn-sm">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('places.destroy', $place) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-outline-danger rounded-pill btn-sm" 
                                        onclick="return confirm('Удалить это место хранения?')">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="text-center py-5 bg-white rounded-4 shadow-sm">
                    <i class="fas fa-map-marker-alt fa-3x text-light mb-3"></i>
                    <h5 class="text-muted">Список мест пока пуст</h5>
                    <a href="{{ route('places.create') }}" class="btn btn-link" style="color: #85144b;">Создать первое место</a>
                </div>
            </div>
        @endforelse
    </div>

    <div class="mt-4">
        {{ $places->links() }}
    </div>
</div>

<style>
    .hover-shadow:hover { transform: translateY(-5px); box-shadow: 0 1rem 3rem rgba(0,0,0,0.1) !important; }
    .bg-danger-soft { background-color: rgba(220, 53, 69, 0.1); }
    .bg-warning-soft { background-color: rgba(255, 193, 7, 0.1); }
</style>
@endsection