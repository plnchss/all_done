@extends('layouts.app')

@section('title', $thing->name)

@section('content')
<div class="container py-4">
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('things.index') }}" class="text-decoration-none">Каталог</a></li>
            <li class="breadcrumb-item active">{{ $thing->name }}</li>
        </ol>
    </nav>

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm mb-4" style="border-radius: 25px;">
                <div class="card-body p-4 p-md-5">
                    <div class="d-flex justify-content-between align-items-start mb-4">
                        <div>
                            <span class="badge bg-pink text-white mb-2 px-3 rounded-pill">ID #{{ $thing->id }}</span>
                            <h1 class="fw-bold text-dark display-6">{{ $thing->name }}</h1>
                        </div>
                        @can('update', $thing)
                            <a href="{{ route('things.edit', $thing) }}" class="btn btn-outline-warning rounded-pill px-4">
                                <i class="fas fa-edit me-2"></i>Правка
                            </a>
                        @endcan
                    </div>

                    <div class="mb-5">
                        <h5 class="fw-bold text-muted text-uppercase small mb-3">Текущее описание</h5>
                        <p class="fs-5 text-dark lh-base">
                            @php $currentDesc = $thing->descriptions->where('is_current', true)->first(); @endphp
                            {{ $currentDesc ? $currentDesc->description : ($thing->description ?? 'Описание отсутствует.') }}
                        </p>
                    </div>

                    <div class="card border-0 bg-light rounded-4">
                        <div class="card-body p-4">
                            @if($thing->currentUsage())
                                @php $usage = $thing->currentUsage(); @endphp
                                <div class="d-flex align-items-center mb-3">
                                    <div class="bg-warning p-3 rounded-circle me-3">
                                        <i class="fas fa-hand-holding-heart text-white fs-4"></i>
                                    </div>
                                    <div>
                                        <h5 class="mb-0 fw-bold">Вещь занята</h5>
                                        <small class="text-muted">Передана {{ $usage->created_at->diffForHumans() }}</small>
                                    </div>
                                </div>
                                <div class="row g-3">
                                    <div class="col-sm-6">
                                        <div class="p-3 bg-white rounded-3 shadow-sm">
                                            <small class="text-muted d-block mb-1">Пользователь</small>
                                            <span class="fw-bold text-dark">{{ $usage->user->name }}</span>
                                        </div>
                                    </div>
                                    <div class="col-sm-6">
                                        <div class="p-3 bg-white rounded-3 shadow-sm">
                                            <small class="text-muted d-block mb-1">Место хранения</small>
                                            <span class="fw-bold text-dark">{{ $usage->place->name }}</span>
                                        </div>
                                    </div>
                                </div>
                                
                                @if($thing->master == Auth::id())
                                    <form action="{{ route('things.return', $thing) }}" method="POST" class="mt-4">
                                        @csrf
                                        <button type="submit" class="btn btn-danger w-100 rounded-pill py-2 shadow-sm" onclick="return confirm('Вернуть вещь на склад?')">
                                            <i class="fas fa-undo me-2"></i>Изъять и вернуть на склад
                                        </button>
                                    </form>
                                @endif
                            @else
                                <div class="text-center py-3">
                                    <div class="bg-success bg-opacity-10 text-success p-3 rounded-circle d-inline-block mb-3">
                                        <i class="fas fa-check-circle fs-2"></i>
                                    </div>
                                    <h5 class="fw-bold text-success">Доступна для передачи</h5>
                                   @if($thing->master == Auth::id())
    <a href="{{ route('things.transfer.form', $thing) }}" class="btn btn-primary rounded-pill px-5 mt-3 shadow-sm">
        <i class="fas fa-exchange-alt me-2"></i>Передать сотруднику
    </a>
@endif
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            {{-- История состояний --}}
            <div class="card border-0 shadow-sm" style="border-radius: 25px;">
                <div class="card-header bg-white border-0 p-4 pb-0">
                    <h5 class="fw-bold"><i class="fas fa-history me-2 text-muted"></i>История состояний</h5>
                </div>
                <div class="card-body p-4">
                    <div class="timeline">
                        @forelse($thing->descriptions->sortByDesc('created_at') as $desc)
                            <div class="timeline-item pb-4 border-start ps-4 position-relative">
                                <div class="dot position-absolute bg-{{ $desc->is_current ? 'success' : 'secondary' }} rounded-circle" style="width:12px; height:12px; left:-6px; top:5px;"></div>
                                <div class="d-flex justify-content-between mb-2">
                                    <small class="text-muted fw-bold">{{ $desc->created_at->format('d M Y, H:i') }}</small>
                                    @if($desc->is_current)
                                        <span class="badge bg-success-light text-success rounded-pill px-2 small">Текущее</span>
                                    @endif
                                </div>
                                <p class="text-dark mb-2">{{ $desc->description }}</p>
                                <div class="d-flex align-items-center justify-content-between">
                                    <small class="text-muted"><i class="fas fa-user-edit me-1"></i> {{ $desc->creator->name }}</small>
                                    @can('update', $thing)
                                        <div class="d-flex gap-3">
                                            @if(!$desc->is_current)
                                                <form action="{{ route('things.set-current-description', ['thing' => $thing, 'description' => $desc]) }}" method="POST">
                                                    @csrf
                                                    <button type="submit" class="btn btn-link btn-sm text-decoration-none p-0">Восстановить</button>
                                                </form>
                                            @endif
                                        </div>
                                    @endcan
                                </div>
                            </div>
                        @empty
                            <p class="text-center text-muted py-4">История описаний пуста</p>
                        @endforelse
                    </div>

                    @can('update', $thing)
                        <div class="mt-4 p-4 border rounded-4 bg-light border-dashed">
                            <h6 class="fw-bold mb-3">Зафиксировать новое состояние</h6>
                            <form action="{{ route('things.add-description', $thing) }}" method="POST">
                                @csrf
                                <textarea class="form-control border-0 shadow-sm mb-3" name="description" rows="3" placeholder="Опишите текущее состояние вещи..." required></textarea>
                                <button type="submit" class="btn btn-dark btn-sm rounded-pill px-4">Добавить запись</button>
                            </form>
                        </div>
                    @endcan
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card border-0 shadow-sm mb-4" style="border-radius: 25px;">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-4">Характеристики</h5>
                    
                    <div class="mb-4 text-center">
                        <div class="small text-muted mb-1 text-uppercase">Владелец ресурса</div>
                        <div class="p-3 bg-light rounded-4">
                            <i class="fas fa-user-shield fa-2x mb-2 text-pink"></i>
                            <div class="fw-bold fs-5 text-dark">{{ $thing->owner->name }}</div>
                            <small class="text-muted">{{ $thing->owner->email }}</small>
                        </div>
                    </div>

                    <ul class="list-group list-group-flush border-top">
                        <li class="list-group-item d-flex justify-content-between align-items-center py-3 px-0 border-0 border-bottom">
                            <span class="text-muted">Гарантия до</span>
                            <span class="fw-bold {{ $thing->wrnt && $thing->wrnt->isPast() ? 'text-danger' : 'text-dark' }}">
                                {{ $thing->wrnt ? $thing->wrnt->format('d.m.Y') : 'Бессрочно' }}
                            </span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center py-3 px-0 border-0 border-bottom">
                            <span class="text-muted">Дата создания</span>
                            <span class="text-dark">{{ $thing->created_at->format('d.m.Y') }}</span>
                        </li>
                    </ul>
                </div>
            </div>
            
            <div class="alert alert-info border-0 p-4" style="border-radius: 25px;">
                <h6 class="fw-bold"><i class="fas fa-info-circle me-2"></i> Памятка</h6>
                <small class="d-block lh-sm">
                    При передаче вещи обязательно зафиксируйте её состояние в истории для предотвращения спорных ситуаций.
                </small>
            </div>
        </div>
    </div>
</div>

<style>
    .bg-pink { background-color: #85144b; }
    .bg-success-light { background-color: rgba(40, 167, 69, 0.1); }
    .border-dashed { border-style: dashed !important; }
    .timeline-item { border-left: 2px solid #e9ecef !important; }
    .timeline-item:last-child { border-left: 2px solid transparent !important; }
    .hover-shadow:hover { box-shadow: 0 .5rem 1rem rgba(0,0,0,.15)!important; }
</style>
@endsection