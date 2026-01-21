@extends('layouts.app')

@section('title', 'Новая вещь')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-7">
            <nav aria-label="breadcrumb" class="mb-3">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="{{ route('things.index') }}" class="text-pink">Инвентарь</a></li>
                    <li class="breadcrumb-item active">Добавление</li>
                </ol>
            </nav>
            <h1 class="fw-bold mb-4" style="color: #2d0a1a;">Регистрация новой вещи</h1>

            <div class="card border-0 shadow-sm" style="border-radius: 24px; overflow: hidden;">
                <div class="card-body p-4 p-md-5">
                    <form method="POST" action="{{ route('things.store') }}">
                        @csrf
                        
                        <div class="mb-5">
                            <h5 class="fw-bold mb-4 d-flex align-items-center" style="color: #85144b;">
                                <span class="bg-pink text-white rounded-circle d-flex align-items-center justify-content-center me-2" style="width: 28px; height: 28px; font-size: 0.8rem;">1</span>
                                Основные данные
                            </h5>
                            
                            <div class="mb-4">
                                <label for="name" class="form-label fw-bold small text-muted text-uppercase">Название объекта *</label>
                                <input type="text" class="form-control form-control-lg bg-light border-0 @error('name') is-invalid @enderror" 
                                       id="name" name="name" value="{{ old('name') }}" placeholder="Напр: Ноутбук MacBook Pro" required autofocus>
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-4">
                                <label for="description" class="form-label fw-bold small text-muted text-uppercase">Описание и характеристики</label>
                                <textarea class="form-control bg-light border-0 @error('description') is-invalid @enderror" 
                                          id="description" name="description" rows="3" placeholder="Укажите серийный номер или особенности...">{{ old('description') }}</textarea>
                                @error('description')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-0">
                                <label for="wrnt" class="form-label fw-bold small text-muted text-uppercase">Срок гарантии до</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-0 text-muted"><i class="far fa-calendar-alt"></i></span>
                                    <input type="date" class="form-control form-control-lg bg-light border-0 @error('wrnt') is-invalid @enderror" 
                                           id="wrnt" name="wrnt" value="{{ old('wrnt') }}">
                                </div>
                                @error('wrnt')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-5">
                            <h5 class="fw-bold mb-4 d-flex align-items-center" style="color: #85144b;">
                                <span class="bg-pink text-white rounded-circle d-flex align-items-center justify-content-center me-2" style="width: 28px; height: 28px; font-size: 0.8rem;">2</span>
                                Логистика и учет
                            </h5>

                            <div class="row g-4">
                                <div class="col-md-12">
                                    <label for="place_id" class="form-label fw-bold small text-muted text-uppercase">Первичное место хранения</label>
                                    <select class="form-select form-select-lg bg-light border-0 @error('place_id') is-invalid @enderror" 
                                            id="place_id" name="place_id">
                                        <option value="">Без привязки к месту</option>
                                        @foreach(App\Models\Place::all() as $place)
                                            <option value="{{ $place->id }}" {{ old('place_id') == $place->id ? 'selected' : '' }}>
                                                {{ $place->name }} 
                                                @if(!$place->isAvailable()) (⚠️ Ограничен) @endif
                                            </option>
                                        @endforeach
                                    </select>
                                    <div class="form-text small">Если место на ремонте или в работе, добавление будет помечено статусом.</div>
                                </div>

                                <div class="col-md-6">
                                    <label for="amount" class="form-label fw-bold small text-muted text-uppercase">Количество</label>
                                    <input type="number" class="form-control form-control-lg bg-light border-0 @error('amount') is-invalid @enderror" 
                                           id="amount" name="amount" value="{{ old('amount', 1) }}" min="0.01" step="0.01">
                                    @error('amount')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6">
                                    <label for="unit_id" class="form-label fw-bold small text-muted text-uppercase">Ед. измерения</label>
                                    <select class="form-select form-select-lg bg-light border-0 @error('unit_id') is-invalid @enderror" 
                                            id="unit_id" name="unit_id">
                                        <option value="" disabled selected>Выбрать...</option>
                                        {{-- Здесь выводим единицы измерения из таблицы units --}}
                                        @foreach(App\Models\Unit::all() as $unit)
                                            <option value="{{ $unit->id }}" {{ old('unit_id') == $unit->id ? 'selected' : '' }}>
                                                {{ $unit->name }} {{-- Если в модели есть short_name, можно добавить его рядом --}}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('unit_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="d-grid gap-2 d-md-flex justify-content-md-end pt-3">
                            <a href="{{ route('things.index') }}" class="btn btn-link text-muted text-decoration-none px-4 py-2 me-md-2">Отмена</a>
                            <button type="submit" class="btn btn-dark btn-lg rounded-pill px-5 shadow-sm">
                                <i class="fas fa-save me-2"></i>Сохранить вещь
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .bg-pink { background-color: #85144b !important; }
    .text-pink { color: #85144b !important; }
    .form-control:focus, .form-select:focus {
        background-color: #fff !important;
        border-color: #85144b !important;
        box-shadow: 0 0 0 0.25rem rgba(133, 20, 75, 0.1);
    }
</style>
@endsection