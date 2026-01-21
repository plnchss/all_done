@extends('layouts.app')

@section('title', 'Вещи в работе')

@section('content')
<div class="container py-4">
    <div class="d-flex align-items-center mb-5">
        <div class="bg-success p-3 rounded-circle me-3 shadow-sm">
            <i class="fas fa-briefcase text-white"></i>
        </div>
        <div>
            <h1 class="fw-bold mb-0">Активные ресурсы</h1>
            <p class="text-muted mb-0">Оборудование, используемое в текущих проектах</p>
        </div>
    </div>

    <div class="row g-4">
        @forelse($things as $thing)
            <div class="col-md-6 col-lg-4">
                <div class="card h-100 border-0 shadow-sm hover-shadow transition-all" style="border-radius: 20px;">
                    <div class="card-body p-4">
                        <h5 class="fw-bold text-dark">{{ $thing->name }}</h5>
                        <hr class="my-3 opacity-5">
                        
                        <div class="row g-2 mb-3">
                            <div class="col-6">
                                <small class="text-muted d-block">Владелец</small>
                                <span class="small fw-bold text-primary">{{ $thing->owner->name }}</span>
                            </div>
                            <div class="col-6 border-start ps-3">
                                <small class="text-muted d-block">Кол-во</small>
                                <span class="small fw-bold">{{ $thing->currentUsage() ? $thing->currentUsage()->formatted_amount : '1 шт' }}</span>
                            </div>
                        </div>

                        <div class="d-flex align-items-center text-muted small">
                            <i class="fas fa-map-pin me-2 text-success"></i>
                            <span>{{ $thing->currentPlace()->name }}</span>
                        </div>
                    </div>
                    
                    <div class="card-footer bg-light border-0 px-4 py-3 d-flex justify-content-between align-items-center" style="border-bottom-left-radius: 20px; border-bottom-right-radius: 20px;">
                        <small class="text-muted">{{ $thing->currentUsage()->created_at->format('d.m / H:i') }}</small>
                        <a href="{{ route('things.show', $thing) }}" class="btn btn-dark btn-sm rounded-pill px-3">Управление</a>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12 text-center py-5">
                <p class="text-muted">Активных процессов не обнаружено.</p>
            </div>
        @endforelse
    </div>

    <div class="mt-5 d-flex justify-content-center">
        {{ $things->links('pagination::bootstrap-5') }}
    </div>
</div>
@endsection