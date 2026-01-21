@extends('layouts.app')

@section('title', 'Редактировать: ' . $place->name)

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <nav aria-label="breadcrumb" class="mb-4">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('places.index') }}" style="color: #85144b;">Места</a></li>
                    <li class="breadcrumb-item active">{{ $place->name }}</li>
                </ol>
            </nav>

            <div class="card border-0 shadow-lg overflow-hidden" style="border-radius: 20px;">
                <div class="card-header p-4 text-white d-flex justify-content-between align-items-center" 
                     style="background: linear-gradient(135deg, #e67e22 0%, #d35400 100%);">
                    <h4 class="mb-0 fw-bold"><i class="fas fa-edit me-2"></i>Настройка локации</h4>
                    <span class="badge bg-white bg-opacity-25 rounded-pill px-3">ID: {{ $place->id }}</span>
                </div>
                
                <div class="card-body p-4 p-md-5">
                    <form method="POST" action="{{ route('places.update', $place) }}">
                        @csrf
                        @method('PUT')
                        
                        <div class="mb-4">
                            <label for="name" class="form-label fw-bold text-muted small text-uppercase">Название локации</label>
                            <input type="text" class="form-control form-control-lg @error('name') is-invalid @enderror" 
                                   id="name" name="name" value="{{ old('name', $place->name) }}" required
                                   style="border-radius: 12px; border: 2px solid #f8f9fa; background-color: #f8f9fa;">
                        </div>
                        
                        <div class="mb-4">
                            <label for="description" class="form-label fw-bold text-muted small text-uppercase">Описание</label>
                            <textarea class="form-control @error('description') is-invalid @enderror" 
                                      id="description" name="description" rows="3"
                                      style="border-radius: 12px; border: 2px solid #f8f9fa; background-color: #f8f9fa;">{{ old('description', $place->description) }}</textarea>
                        </div>
                        
                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <div class="p-3 border rounded-3 {{ $place->repair ? 'bg-danger bg-opacity-10 border-danger' : 'bg-light' }}">
                                    <div class="form-check form-switch">
                                        <input class="form-check-input custom-switch" type="checkbox" id="repair" name="repair" 
                                               value="1" {{ old('repair', $place->repair) ? 'checked' : '' }}>
                                        <label class="form-check-label fw-bold" for="repair">Ремонт / Мойка</label>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="p-3 border rounded-3 {{ $place->work ? 'bg-warning bg-opacity-10 border-warning' : 'bg-light' }}">
                                    <div class="form-check form-switch">
                                        <input class="form-check-input custom-switch" type="checkbox" id="work" name="work" 
                                               value="1" {{ old('work', $place->work) ? 'checked' : '' }}>
                                        <label class="form-check-label fw-bold" for="work">В работе</label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="bg-light rounded-4 p-4 mb-4">
                            <h6 class="fw-bold text-dark mb-3"><i class="fas fa-chart-pie me-2 text-pink"></i>Текущее состояние</h6>
                            <div class="d-flex justify-content-around text-center">
                                <div>
                                    <h3 class="fw-bold mb-0">{{ $place->usages()->count() }}</h3>
                                    <small class="text-muted text-uppercase">Вещей внутри</small>
                                </div>
                                <div class="border-start ps-4">
                                    <h3 class="fw-bold mb-0">{{ $place->created_at->format('d.m.y') }}</h3>
                                    <small class="text-muted text-uppercase">Дата создания</small>
                                </div>
                            </div>
                        </div>
                        
                        @if($place->usages()->count() > 0)
                            <div class="alert alert-warning border-0 rounded-4 p-3 d-flex align-items-center mb-5">
                                <i class="fas fa-exclamation-circle fa-2x me-3 opacity-50"></i>
                                <small>Внимание! В этом месте хранятся вещи. Изменение статуса локации мгновенно отразится на их отображении.</small>
                            </div>
                        @endif
                        
                        <div class="d-flex justify-content-between align-items-center">
                            <a href="{{ route('places.show', $place) }}" class="text-muted text-decoration-none">
                                <i class="fas fa-chevron-left me-1"></i> Отмена
                            </a>
                            <button type="submit" class="btn btn-lg px-5 text-white shadow-sm" style="background: #2d0a1a; border-radius: 12px;">
                                <i class="fas fa-save me-2"></i>Обновить данные
                            </button>
                        </div>
                    </form>

                    @can('delete', $place)
                        <div class="mt-5 pt-4 border-top">
                            <div class="d-flex justify-content-between align-items-center bg-danger bg-opacity-10 p-4 rounded-4">
                                <div>
                                    <h6 class="fw-bold text-danger mb-1">Опасная зона</h6>
                                    <small class="text-muted">Удаление места невозможно, если в нем есть вещи.</small>
                                </div>
                                <form action="{{ route('places.destroy', $place) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger px-4" 
                                            onclick="return confirm('Это действие необратимо. Удалить?')">
                                        Удалить локацию
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endcan
                </div>
            </div>
        </div>
    </div>
</div>
@endsection