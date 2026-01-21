@extends('layouts.app')

@section('title', 'Сервисное обслуживание')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-5">
        <div>
            <h1 class="fw-bold mb-1" style="color: #2d0a1a;">Техническое обслуживание</h1>
            <p class="text-muted mb-0">Вещи, находящиеся в ремонте, на мойке или ТО</p>
        </div>
        <div class="bg-light px-3 py-2 rounded-pill">
            <span class="badge bg-danger rounded-circle">{{ $things->total() }}</span>
            <small class="text-muted fw-bold ms-1">ОБЪЕКТОВ</small>
        </div>
    </div>

    <div class="row g-4">
        @forelse($things as $thing)
            <div class="col-md-6 col-lg-4">
                <div class="card h-100 border-0 shadow-sm" style="border-radius: 20px; background: linear-gradient(to bottom, #ffffff, #fdfbfb);">
                    <div class="card-body p-4">
                        <div class="d-flex align-items-center mb-3">
                            <div class="bg-warning bg-opacity-10 p-2 rounded-3 me-3">
                                <i class="fas fa-tools text-warning"></i>
                            </div>
                            <h5 class="fw-bold mb-0 text-dark">{{ $thing->name }}</h5>
                        </div>

                        <p class="text-muted small mb-4" style="min-height: 3em;">
                            {{ Str::limit($thing->description, 90) }}
                        </p>

                        <div class="small bg-light p-3 rounded-4 mb-3">
                            <div class="mb-2">
                                <span class="text-muted">Владелец:</span> 
                                <span class="fw-bold float-end">{{ $thing->owner->name }}</span>
                            </div>
                            <div class="mb-2">
                                <span class="text-muted">Гарантия:</span> 
                                <span class="float-end {{ $thing->wrnt && $thing->wrnt->isPast() ? 'text-danger fw-bold' : '' }}">
                                    {{ $thing->wrnt ? $thing->wrnt->format('d.m.Y') : 'нет' }}
                                </span>
                            </div>
                            @if($thing->currentUsage())
                                <div class="pt-2 border-top mt-2">
                                    <div class="text-primary fw-bold mb-1"><i class="fas fa-map-marker-alt me-1"></i> Текущая локация:</div>
                                    <div class="text-dark">{{ $thing->currentPlace()->name }}</div>
                                    <div class="text-muted mt-1">Отв: {{ $thing->currentUser()->name }}</div>
                                </div>
                            @endif
                        </div>
                    </div>
                    
                    <div class="card-footer bg-transparent border-0 p-4 pt-0">
                        <a href="{{ route('things.show', $thing) }}" class="btn btn-dark w-100 rounded-pill shadow-sm">
                            <i class="fas fa-search me-2"></i>Проверить статус
                        </a>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12 text-center py-5">
                <div class="display-1 text-light mb-4"><i class="fas fa-check-double"></i></div>
                <h3 class="fw-bold text-muted">Всё оборудование в строю!</h3>
                <p class="text-muted">На данный момент нет вещей, требующих ремонта или мойки.</p>
            </div>
        @endforelse
    </div>

    <div class="mt-5">
        {{ $things->links() }}
    </div>
</div>
@endsection