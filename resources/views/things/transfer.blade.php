@extends('layouts.app')

@section('title', 'Передача вещи')

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-7">
            <div class="card border-0 shadow-sm" style="border-radius: 20px;">
                <div class="card-header bg-white border-0 pt-4 px-4">
                    <h4 class="fw-bold mb-0">
                        <i class="fas fa-exchange-alt text-primary me-2"></i>Передача: {{ $thing->name }}
                    </h4>
                </div>
                
                <div class="card-body p-4">
                    <form method="POST" action="{{ route('things.transfer', $thing) }}">
                        @csrf
                        
                        <div class="mb-4">
                            <label for="user_id" class="form-label text-muted small fw-bold">ПОЛУЧАТЕЛЬ</label>
                            <select name="user_id" id="user_id" class="form-select @error('user_id') is-invalid @enderror rounded-3">
                                <option value="">Выберите сотрудника...</option>
                                @foreach($users as $user)
                                    <option value="{{ $user->id }}" {{ old('user_id') == $user->id ? 'selected' : '' }}>
                                        {{ $user->name }} ({{ $user->email }})
                                    </option>
                                @endforeach
                            </select>
                            @error('user_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        
                        <div class="mb-4">
                            <label for="place_id" class="form-label text-muted small fw-bold">ЛОКАЦИЯ НАЗНАЧЕНИЯ</label>
                            <select name="place_id" id="place_id" class="form-select @error('place_id') is-invalid @enderror rounded-3">
                                <option value="">Где будет находиться вещь?</option>
                                @foreach($places as $place)
                                    <option value="{{ $place->id }}" {{ old('place_id') == $place->id ? 'selected' : '' }}>
                                        {{ $place->name }} 
                                        {{ $place->repair ? ' (Ремонт)' : '' }} {{ $place->work ? ' (В работе)' : '' }}
                                    </option>
                                @endforeach
                            </select>
                            @error('place_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        
                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <label for="amount" class="form-label text-muted small fw-bold">КОЛИЧЕСТВО</label>
                                <input type="number" name="amount" id="amount" class="form-control rounded-3" value="{{ old('amount', 1) }}" min="1">
                            </div>
                            <div class="col-md-6">
                                <label for="unit_id" class="form-label text-muted small fw-bold">ЕД. ИЗМЕРЕНИЯ</label>
                                <select name="unit_id" id="unit_id" class="form-select rounded-3">
                                    @foreach($units as $unit)
                                        <option value="{{ $unit->id }}" {{ old('unit_id') == $unit->id ? 'selected' : '' }}>
                                            {{ $unit->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="bg-light p-3 rounded-4 mb-4 border-start border-primary border-4">
                            <small class="text-dark">
                                <i class="fas fa-info-circle me-1 text-primary"></i> 
                                Получатель увидит эту вещь в своем личном кабинете. Ответственность за сохранность перейдет к нему до момента возврата.
                            </small>
                        </div>
                        
                        <div class="d-flex justify-content-between align-items-center pt-3 border-top">
                            <a href="{{ route('things.show', $thing) }}" class="btn btn-link text-decoration-none text-muted">Отмена</a>
                            <button type="submit" class="btn btn-primary px-4 rounded-pill shadow-sm">
                                Подтвердить передачу <i class="fas fa-chevron-right ms-2"></i>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection