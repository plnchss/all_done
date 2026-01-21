@extends('layouts.app')

@section('title', 'Архив удаленных вещей')

@section('content')
<style>
    .archive-card {
        border: none;
        border-radius: 20px;
        box-shadow: 0 10px 30px rgba(45, 10, 26, 0.05);
        background: white;
        overflow: hidden;
    }
    .table thead {
        background-color: #fce4ec;
        color: #85144b;
        text-transform: uppercase;
        font-size: 0.75rem;
        letter-spacing: 1px;
    }
    .table td {
        vertical-align: middle;
        padding: 1.2rem 0.75rem;
        border-bottom: 1px solid #f8f0f3;
    }
    .status-badge {
        padding: 0.5rem 1rem;
        border-radius: 30px;
        font-weight: 600;
        font-size: 0.7rem;
    }
    .btn-restore {
        background-color: #d63384;
        color: white;
        border: none;
        border-radius: 8px;
        transition: 0.3s;
    }
    .btn-restore:hover {
        background-color: #85144b;
        color: white;
        transform: scale(1.05);
    }
    .page-title {
        color: #2d0a1a;
        font-weight: 800;
        position: relative;
        display: inline-block;
    }
    .page-title::after {
        content: '';
        position: absolute;
        bottom: -5px;
        left: 0;
        width: 40px;
        height: 3px;
        background: #d63384;
    }
</style>

<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-5">
        <div>
            <h1 class="page-title">Архив объектов</h1>
            <p class="text-muted small mb-0 mt-2">Реестр удаленных и восстановленных позиций</p>
        </div>
        <a href="{{ route('things.index') }}" class="btn btn-outline-secondary rounded-pill px-4">
            <i class="fas fa-arrow-left me-2"></i> Вернуться к списку
        </a>
    </div>

    <div class="archive-card">
        @if($archivedThings->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th class="ps-4">Наименование</th>
                            <th>Владелец</th>
                            <th>Пользователь</th>
                            <th>Локация</th>
                            <th>Кол-во</th>
                            <th>Действия</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($archivedThings as $archived)
                            <tr style="{{ $archived->restored ? 'background-color: #f0fff4;' : '' }}">
                                <td class="ps-4">
                                    <div class="fw-bold text-dark">{{ $archived->name }}</div>
                                    @if($archived->description)
                                        <div class="text-muted small text-truncate" style="max-width: 200px;">
                                            {{ $archived->description }}
                                        </div>
                                    @endif
                                    <div class="mt-1">
                                        <small class="text-secondary" style="font-size: 0.65rem;">
                                            Удалено: {{ $archived->formatted_deleted_at }}
                                        </small>
                                    </div>
                                </td>
                                <td>
                                    <span class="fw-semibold text-dark">{{ $archived->owner_name }}</span><br>
                                    <small class="text-muted">{{ $archived->owner_email }}</small>
                                </td>
                                <td>
                                    @if($archived->last_user_name)
                                        <span class="text-dark">{{ $archived->last_user_name }}</span>
                                    @else
                                        <span class="text-muted italic small">Нет данных</span>
                                    @endif
                                </td>
                                <td class="small">{{ $archived->place_full }}</td>
                                <td class="fw-bold text-center">{{ $archived->amount }}</td>
                                <td class="pe-4">
                                    <div class="d-flex gap-2">
                                        @if($archived->restored)
                                            <span class="status-badge bg-success text-white">
                                                <i class="fas fa-check me-1"></i> Ок
                                            </span>
                                        @else
                                            <form action="{{ route('archived.restore', $archived) }}" method="POST">
                                                @csrf
                                                <button type="submit" class="btn btn-restore btn-sm px-3" 
                                                        onclick="return confirm('Восстановить объект?')">
                                                    Восстановить
                                                </button>
                                            </form>
                                        @endif

                                        <a href="{{ route('archived.show', $archived) }}" class="btn btn-light btn-sm rounded-circle">
                                            <i class="fas fa-eye text-muted"></i>
                                        </a>

                                        @can('admin')
                                            <form action="{{ route('archived.force-delete', $archived) }}" method="POST">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-link text-danger btn-sm p-0" 
                                                        onclick="return confirm('Удалить навсегда?')">
                                                    <i class="fas fa-trash-alt"></i>
                                                </button>
                                            </form>
                                        @endcan
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            
            @if($archivedThings->hasPages())
                <div class="p-4 border-top">
                    {{ $archivedThings->links() }}
                </div>
            @endif
        @else
            <div class="text-center py-5">
                <div class="mb-3">
                    <i class="fas fa-box-open fa-4x" style="color: #fce4ec;"></i>
                </div>
                <h5 class="text-muted">Архив пока пуст</h5>
                <p class="small text-secondary">Удаленные вещи будут храниться здесь для истории</p>
            </div>
        @endif
    </div>
</div>
@endsection