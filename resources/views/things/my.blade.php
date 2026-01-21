@extends('layouts.app')

@section('title', 'Мой инвентарь')

@section('content')
<div class="container py-4">
    <div class="row align-items-center mb-5">
        <div class="col">
            <h1 class="fw-bold mb-1" style="color: #2d0a1a;">Мой инвентарь</h1>
            <p class="text-muted mb-0">Ресурсы, которыми вы управляете как владелец</p>
        </div>
        <div class="col-auto">
            <a href="{{ route('things.create') }}" class="btn btn-pink rounded-pill px-4 shadow-sm text-white">
                <i class="fas fa-plus me-2"></i>Новая вещь
            </a>
        </div>
    </div>

    <div class="row g-4">
        @forelse($things as $thing)
            <div class="col-md-6 col-lg-4">
                <div class="card h-100 border-0 shadow-sm" style="border-radius: 20px; border-left: 5px solid #85144b !important;">
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between mb-3">
                            <h5 class="fw-bold mb-0 text-dark">{{ $thing->name }}</h5>
                            <small class="text-muted">#{{ $thing->id }}</small>
                        </div>
                        
                        <div class="small text-muted mb-4">
                             <i class="fas fa-calendar-alt me-1"></i> Гарантия: 
                             <span class="{{ $thing->wrnt && $thing->wrnt->isPast() ? 'text-danger fw-bold' : '' }}">
                                {{ $thing->wrnt ? $thing->wrnt->format('d.m.Y') : 'не указана' }}
                             </span>
                        </div>

                        <div class="rounded-4 p-3 mb-4 {{ $thing->isInUse() ? 'bg-light border' : 'bg-success bg-opacity-10' }}">
                            @if($thing->isInUse())
                                @php $usage = $thing->currentUsage(); @endphp
                                <div class="d-flex align-items-center">
                                    <div class="bg-warning rounded-circle me-3" style="width: 10px; height: 10px;"></div>
                                    <div>
                                        <div class="small text-muted">Сейчас у:</div>
                                        <div class="fw-bold small text-dark">{{ $usage->user->name }}</div>
                                    </div>
                                </div>
                            @else
                                <div class="d-flex align-items-center text-success">
                                    <i class="fas fa-warehouse me-3"></i>
                                    <div class="small fw-bold">Находится на складе</div>
                                </div>
                            @endif
                        </div>

                        <div class="d-flex gap-2">
                            <a href="{{ route('things.show', $thing) }}" class="btn btn-light btn-sm flex-grow-1 rounded-pill">
                                <i class="fas fa-eye me-1"></i> Обзор
                            </a>
                            <a href="{{ route('things.edit', $thing) }}" class="btn btn-light btn-sm flex-grow-1 rounded-pill">
                                <i class="fas fa-pen me-1"></i> Правка
                            </a>
                            <form action="{{ route('things.destroy', $thing) }}" method="POST" class="d-inline">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-outline-danger btn-sm rounded-circle" 
                                        onclick="return confirm('Удалить эту вещь из системы навсегда?')"
                                        style="width: 32px; height: 32px; padding: 0;">
                                    <i class="fas fa-trash-alt"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12 text-center py-5">
                <div class="mb-4">
                    <i class="fas fa-box-open fa-4x text-light"></i>
                </div>
                <h4 class="fw-bold">Вы еще ничего не добавили</h4>
                <p class="text-muted">Начните наполнять базу своими вещами прямо сейчас.</p>
                <a href="{{ route('things.create') }}" class="btn btn-dark rounded-pill px-5 mt-2">Зарегистрировать вещь</a>
            </div>
        @endforelse
    </div>
</div>

<style>
    .btn-pink { background-color: #85144b; border-color: #85144b; }
    .btn-pink:hover { background-color: #6d103d; border-color: #6d103d; color: white; }
</style>
@endsection