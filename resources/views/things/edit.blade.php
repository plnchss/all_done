@extends('layouts.app')

@section('title', 'Редактировать: ' . $thing->name)

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            
            @can('update', $thing)
            <div class="d-flex align-items-center justify-content-between mb-4">
                <div>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb mb-1">
                            <li class="breadcrumb-item"><a href="{{ route('things.index') }}" class="text-pink">Инвентарь</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('things.show', $thing) }}" class="text-pink">{{ Str::limit($thing->name, 20) }}</a></li>
                            <li class="breadcrumb-item active">Редактирование</li>
                        </ol>
                    </nav>
                    <h2 class="fw-bold m-0" style="color: #2d0a1a;">Настройка параметров</h2>
                </div>
                <span class="badge bg-light text-dark border p-2">ID: #{{ $thing->id }}</span>
            </div>

            <div class="card border-0 shadow-sm mb-4" style="border-radius: 24px;">
                <div class="card-body p-4 p-md-5">
                    
                    @if($thing->isInUse())
                        <div class="alert border-0 bg-warning bg-opacity-10 d-flex align-items-center mb-4" style="border-radius: 15px;">
                            <i class="fas fa-info-circle text-warning fs-4 me-3"></i>
                            <div>
                                <span class="fw-bold">Внимание!</span> Вещь сейчас находится у пользователя 
                                <span class="badge bg-warning text-dark">{{ $thing->latest_user->name ?? 'Пользователь' }}</span>.
                                Убедитесь, что изменения не запутают текущего владельца.
                            </div>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('things.update', $thing) }}">
                        @csrf
                        @method('PUT')
                        
                        <div class="row g-4">
                            <div class="col-md-7">
                                <div class="mb-4">
                                    <label for="name" class="form-label fw-bold small text-muted text-uppercase">Название *</label>
                                    <input type="text" class="form-control form-control-lg bg-light border-0 @error('name') is-invalid @enderror" 
                                           id="name" name="name" value="{{ old('name', $thing->name) }}" required>
                                    @error('name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-0">
                                    <label for="description" class="form-label fw-bold small text-muted text-uppercase">Описание</label>
                                    <textarea class="form-control bg-light border-0 @error('description') is-invalid @enderror" 
                                              id="description" name="description" rows="5">{{ old('description', $thing->description) }}</textarea>
                                    @error('description')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-5">
                                <div class="p-4 rounded-4" style="background-color: #f8f9fa;">
                                    <div class="mb-4">
                                        <label for="wrnt" class="form-label fw-bold small text-muted text-uppercase">Гарантия до</label>
                                        <input type="date" class="form-control border-0 @error('wrnt') is-invalid @enderror" 
                                               id="wrnt" name="wrnt" value="{{ old('wrnt', $thing->wrnt ? $thing->wrnt->format('Y-m-d') : '') }}">
                                    </div>

                                    <div class="mb-4">
                                        <label class="form-label fw-bold small text-muted text-uppercase d-block">Владелец (Master)</label>
                                        <div class="d-flex align-items-center p-2 bg-white rounded border">
                                            <div class="bg-pink text-white rounded-circle d-flex align-items-center justify-content-center me-2" style="width: 24px; height: 24px; font-size: 0.7rem;">
                                                {{ strtoupper(substr($thing->owner->name, 0, 1)) }}
                                            </div>
                                            <span class="small fw-bold">{{ $thing->owner->name }}</span>
                                            <i class="fas fa-lock ms-auto text-muted small" title="Нельзя изменить"></i>
                                        </div>
                                    </div>

                                    <div class="small text-muted italic">
                                        <i class="fas fa-info-circle me-1"></i> История перемещений сохраняется автоматически.
                                    </div>
                                </div>
                            </div>
                        </div>

                        <hr class="my-5 opacity-5">

                        <div class="d-flex justify-content-between align-items-center">
                            <a href="{{ route('things.show', $thing) }}" class="btn btn-link text-muted text-decoration-none">
                                <i class="fas fa-chevron-left me-1"></i> Отмена
                            </a>
                            <button type="submit" class="btn btn-dark btn-lg rounded-pill px-5 shadow-sm">
                                <i class="fas fa-save me-2"></i>Сохранить изменения
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            @if($thing->master == Auth::id() || Auth::user()->isAdmin())
            <div class="card border-0 shadow-sm mt-5" style="border-radius: 24px; border: 1px solid rgba(220, 53, 69, 0.2) !important;">
                <div class="card-body p-4 p-md-5">
                    <div class="d-flex align-items-center mb-4">
                        <div class="bg-danger bg-opacity-10 p-3 rounded-circle me-3">
                            <i class="fas fa-trash-alt text-danger"></i>
                        </div>
                        <div>
                            <h5 class="fw-bold mb-1 text-danger">Удаление ресурса</h5>
                            <p class="text-muted small mb-0">Это действие безвозвратно удалит вещь и всю историю её перемещений.</p>
                        </div>
                    </div>
                    
                    <form action="{{ route('things.destroy', $thing) }}" method="POST" 
                          onsubmit="return confirm('Вы уверены? Это действие нельзя отменить.')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-outline-danger rounded-pill px-4">
                            Удалить вещь навсегда
                        </button>
                    </form>
                </div>
            </div>
            @endif

            @else
            <div class="text-center py-5">
                <div class="mb-4">
                    <i class="fas fa-shield-alt fa-4x text-light"></i>
                </div>
                <h2 class="fw-bold">Доступ ограничен</h2>
                <p class="text-muted">Только владелец ({{ $thing->owner->name }}) имеет право редактировать параметры этой вещи.</p>
                <a href="{{ route('things.show', $thing) }}" class="btn btn-dark rounded-pill px-5 mt-3">Вернуться</a>
            </div>
            @endcan

        </div>
    </div>
</div>

<style>
    .bg-pink { background-color: #85144b !important; }
    .text-pink { color: #85144b !important; }
    .form-control:focus {
        background-color: #fff !important;
        border-color: #85144b !important;
        box-shadow: 0 0 0 0.25rem rgba(133, 20, 75, 0.1);
    }
</style>
@endsection