@extends('layouts.app')

@section('title', 'Создание локации')

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-7">
            <nav aria-label="breadcrumb" class="mb-4">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('places.index') }}" style="color: #85144b;">Места хранения</a></li>
                    <li class="breadcrumb-item active">Добавление</li>
                </ol>
            </nav>

            <div class="card border-0 shadow-lg" style="border-radius: 20px; overflow: hidden;">
                <div class="card-header p-4 text-white border-0" style="background: linear-gradient(135deg, #2d0a1a 0%, #85144b 100%);">
                    <div class="d-flex align-items-center">
                        <div class="rounded-circle bg-white bg-opacity-25 p-3 me-3">
                            <i class="fas fa-map-marked-alt fa-lg"></i>
                        </div>
                        <h4 class="mb-0 fw-bold">Новое место хранения</h4>
                    </div>
                </div>
                
                <div class="card-body p-4 p-md-5">
                    <form method="POST" action="{{ route('places.store') }}">
                        @csrf
                        
                        <div class="mb-4">
                            <label for="name" class="form-label fw-bold text-muted small text-uppercase">Название локации <span class="text-danger">*</span></label>
                            <input type="text" class="form-control form-control-lg @error('name') is-invalid @enderror" 
                                   id="name" name="name" placeholder="Например: Склад №1 или Мастерская"
                                   value="{{ old('name') }}" required autofocus 
                                   style="border-radius: 12px; border: 2px solid #f8f9fa; background-color: #f8f9fa;">
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="mb-4">
                            <label for="description" class="form-label fw-bold text-muted small text-uppercase">Описание (необязательно)</label>
                            <textarea class="form-control @error('description') is-invalid @enderror" 
                                      id="description" name="description" rows="3" 
                                      placeholder="Краткое пояснение, где это находится..."
                                      style="border-radius: 12px; border: 2px solid #f8f9fa; background-color: #f8f9fa;">{{ old('description') }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <hr class="my-4 opacity-50">
                        
                        <h6 class="fw-bold mb-3 text-dark"><i class="fas fa-sliders-h me-2 text-pink"></i>Статус и свойства</h6>

                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <div class="p-3 border rounded-3 h-100" style="background-color: #fffafb;">
                                    <div class="form-check form-switch">
                                        <input class="form-check-input custom-switch" type="checkbox" id="repair" name="repair" 
                                               value="1" {{ old('repair') ? 'checked' : '' }}>
                                        <label class="form-check-label fw-bold" for="repair">
                                            <i class="fas fa-tools text-danger me-1"></i> Ремонт / Мойка
                                        </label>
                                    </div>
                                    <p class="small text-muted mt-2 mb-0">Вещи в этом месте помечаются красным статусом.</p>
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="p-3 border rounded-3 h-100" style="background-color: #fffcf8;">
                                    <div class="form-check form-switch">
                                        <input class="form-check-input custom-switch" type="checkbox" id="work" name="work" 
                                               value="1" {{ old('work') ? 'checked' : '' }}>
                                        <label class="form-check-label fw-bold" for="work">
                                            <i class="fas fa-briefcase text-warning me-1"></i> В работе
                                        </label>
                                    </div>
                                    <p class="small text-muted mt-2 mb-0">Вещи в этом месте помечаются оранжевым статусом.</p>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex flex-column flex-md-row justify-content-between align-items-center gap-3 mt-5">
                            <a href="{{ route('places.index') }}" class="btn btn-link text-muted text-decoration-none order-2 order-md-1">
                                <i class="fas fa-chevron-left me-1"></i> Отмена
                            </a>
                            
                            <button type="submit" class="btn btn-lg px-5 text-white order-1 order-md-2 shadow-sm" 
                                    style="background: #2d0a1a; border-radius: 12px; font-weight: 600;">
                                <i class="fas fa-save me-2"></i> Сохранить локацию
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    /* Кастомный стиль для переключателей, чтобы они были в цвет бренда */
    .custom-switch:checked {
        background-color: #d63384;
        border-color: #d63384;
    }
    .form-control:focus {
        border-color: #d63384 !important;
        box-shadow: 0 0 0 0.25rem rgba(214, 51, 132, 0.1) !important;
        background-color: #fff !important;
    }
</style>
@endsection