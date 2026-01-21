@extends('layouts.app')

@section('title', 'Используется другими')

@section('content')
<div class="container py-4">
    <div class="mb-5">
        <h1 class="fw-bold">Переданные вещи</h1>
        <p class="text-muted">Объекты, владельцем которых вы являетесь, но используемые коллегами.</p>
    </div>

    <div class="row g-4">
        @forelse($things as $thing)
            <div class="col-md-6 col-lg-4">
                <div class="card h-100 border-0 shadow-sm" style="border-radius: 20px;">
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <h5 class="fw-bold text-dark mb-0">{{ $thing->name }}</h5>
                            <span class="badge bg-info-light text-info rounded-pill">У коллеги</span>
                        </div>
                        
                        <p class="text-muted small mb-4">{{ Str::limit($thing->description, 80) }}</p>
                        
                        @if($usage = $thing->currentUsage())
                        <div class="p-3 bg-light rounded-4 mb-3">
                            <div class="d-flex align-items-center mb-2">
                                <i class="fas fa-user-circle text-muted me-2 fs-5"></i>
                                <span class="small fw-bold">{{ $usage->user->name }}</span>
                            </div>
                            <div class="d-flex align-items-center small">
                                <i class="fas fa-map-marker-alt text-muted me-2 fw-fixed-width"></i>
                                <span>{{ $usage->place->name }}</span>
                            </div>
                        </div>
                        @endif
                    </div>
                    
                    <div class="card-footer bg-transparent border-0 p-4 pt-0 d-flex gap-2">
                        <a href="{{ route('things.show', $thing) }}" class="btn btn-light btn-sm flex-grow-1 rounded-pill">Детали</a>
                        @if($thing->master == Auth::id())
                            <form action="{{ route('things.return', $thing) }}" method="POST" class="flex-grow-1">
                                @csrf
                                <button type="submit" class="btn btn-outline-danger btn-sm w-100 rounded-pill" onclick="return confirm('Вернуть вещь на склад?')">
                                    Вернуть
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12 text-center py-5">
                <div class="text-muted opacity-50 mb-3"><i class="fas fa-box-open fa-4x"></i></div>
                <h5>Все ваши вещи при вас</h5>
            </div>
        @endforelse
    </div>

    <div class="mt-4">{{ $things->links() }}</div>
</div>
<style>.bg-info-light { background: #e0f7fa; color: #00acc1; }</style>
@endsection