@extends('layouts.app')

@section('title', 'Место: ' . $place->name)

@section('content')
<div class="container py-4">
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('places.index') }}" style="color: #85144b;">Места хранения</a></li>
            <li class="breadcrumb-item active">{{ $place->name }}</li>
        </ol>
    </nav>

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm mb-4" style="border-radius: 20px; overflow: hidden;">
                <div class="card-header p-4 border-0 d-flex justify-content-between align-items-center" 
                     style="background: linear-gradient(135deg, #2d0a1a 0%, #85144b 100%); color: white;">
                    <div>
                        <h2 class="fw-bold mb-0">{{ $place->name }}</h2>
                        <small class="opacity-75">ID локации: #{{ $place->id }}</small>
                    </div>
                    <div class="d-flex gap-2">
                        @if($place->repair)
                            <span class="badge rounded-pill bg-danger px-3 py-2 border border-light">Ремонт / Мойка</span>
                        @endif
                        @if($place->work)
                            <span class="badge rounded-pill bg-warning text-dark px-3 py-2">В работе</span>
                        @endif
                    </div>
                </div>
                
                <div class="card-body p-4 p-md-5">
                    <div class="mb-5">
                        <h5 class="fw-bold text-muted small text-uppercase mb-3">О месте</h5>
                        <p class="lead text-dark">{{ $place->description ?? 'Описание не заполнено.' }}</p>
                    </div>
                    
                    <div class="row g-4">
                        <div class="col-sm-6">
                            <div class="p-3 bg-light rounded-4 border-start border-4 border-pink">
                                <h6 class="text-muted small mb-2">Статистика</h6>
                                <div class="d-flex align-items-center mb-2">
                                    <i class="fas fa-cubes me-2 text-pink"></i>
                                    <span>Вещей: <strong>{{ $place->usages()->count() }}</strong></span>
                                </div>
                                <div class="d-flex align-items-center">
                                    <i class="fas fa-calendar-alt me-2 text-pink"></i>
                                    <span>Создано: {{ $place->created_at->format('d.m.Y') }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="p-3 bg-light rounded-4 border-start border-4 {{ $place->isAvailable() ? 'border-success' : 'border-danger' }}">
                                <h6 class="text-muted small mb-2">Статус доступа</h6>
                                <div class="d-flex align-items-center">
                                    <i class="fas {{ $place->isAvailable() ? 'fa-check-circle text-success' : 'fa-times-circle text-danger' }} fa-lg me-2"></i>
                                    <span class="fw-bold {{ $place->isAvailable() ? 'text-success' : 'text-danger' }}">
                                        {{ $place->isAvailable() ? 'Доступно для размещения' : 'Прием вещей закрыт' }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="card border-0 shadow-sm" style="border-radius: 20px;">
                <div class="card-header bg-white p-4 border-bottom-0">
                    <h5 class="fw-bold mb-0" style="color: #2d0a1a;">Содержимое локации</h5>
                </div>
                <div class="card-body p-0">
                    @if($place->usages()->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="bg-light text-muted small">
                                    <tr>
                                        <th class="ps-4 py-3">ВЕЩЬ</th>
                                        <th class="py-3">ВЛАДЕЛЕЦ / ПОЛЬЗОВАТЕЛЬ</th>
                                        <th class="py-3">КОЛИЧЕСТВО</th>
                                        <th class="pe-4 py-3 text-end">ДЕЙСТВИЯ</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($place->usages as $usage)
                                        <tr>
                                            <td class="ps-4">
                                                <div class="fw-bold text-dark">{{ $usage->thing->name }}</div>
                                            </td>
                                            <td>
                                                <div class="small">
                                                    <span class="text-muted">Вл:</span> {{ $usage->thing->owner->name }}<br>
                                                    <span class="text-muted">Исп:</span> {{ $usage->user->name }}
                                                </div>
                                            </td>
                                            <td>
                                                <span class="badge bg-light text-dark border rounded-pill px-3">{{ $usage->formatted_amount }}</span>
                                            </td>
                                            <td class="pe-4 text-end">
                                                <a href="{{ route('things.show', $usage->thing) }}" 
                                                   class="btn btn-sm rounded-pill px-3" 
                                                   style="background: #2d0a1a; color: white;">
                                                    Открыть <i class="fas fa-external-link-alt ms-1" style="font-size: 0.7rem;"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-5">
                            <i class="fas fa-box-open fa-3x text-light mb-3"></i>
                            <p class="text-muted">В этой локации пока пусто</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
        
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm sticky-top" style="top: 20px; border-radius: 20px;">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-4" style="color: #2d0a1a;">Управление</h5>
                    
                    <div class="d-grid gap-3">
                        @can('update', $place)
                            <a href="{{ route('places.edit', $place) }}" class="btn btn-warning btn-lg rounded-pill py-3 fw-bold">
                                <i class="fas fa-edit me-2"></i> Редактировать место
                            </a>
                        @endcan

                        <a href="{{ route('things.index') }}" class="btn btn-light btn-lg rounded-pill py-3 fw-bold border">
                            <i class="fas fa-plus me-2"></i> Добавить вещь сюда
                        </a>

                        <hr class="my-3">

                        <a href="{{ route('places.index') }}" class="btn btn-link text-muted text-decoration-none text-center">
                            <i class="fas fa-arrow-left me-1"></i> Ко всем местам
                        </a>

                        @can('delete', $place)
                            <form action="{{ route('places.destroy', $place) }}" method="POST" 
                                  onsubmit="return confirm('Вы уверены, что хотите полностью удалить это место? Это невозможно отменить.')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-outline-danger w-100 rounded-pill mt-4 py-2 small opacity-75">
                                    <i class="fas fa-trash me-2"></i> Удалить локацию
                                </button>
                            </form>
                        @endcan
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .border-pink { border-color: #85144b !important; }
    .text-pink { color: #85144b !important; }
    .table th { font-weight: 700; letter-spacing: 0.5px; }
    .table td { border-bottom-color: #f8f9fa; }
</style>
@endsection