@extends('layouts.app')

@section('title', 'Архив: ' . $archivedThing->name)

@section('content')
<style>
    .info-label { color: #85144b; font-weight: 600; font-size: 0.85rem; text-transform: uppercase; letter-spacing: 0.5px; }
    .info-value { color: #2d0a1a; font-size: 1.1rem; margin-bottom: 1.2rem; }
    .detail-card { border: none; border-radius: 20px; box-shadow: 0 10px 30px rgba(133, 20, 75, 0.05); }
    .status-panel { border-radius: 20px; border: none; }
    .meta-box { background: #f8f9fa; border-radius: 12px; border: 1px dashed #dee2e6; }
    .icon-circle { 
        width: 45px; height: 45px; background: #fce4ec; color: #d63384; 
        display: flex; align-items: center; justify-content: center; 
        border-radius: 50%; margin-bottom: 15px;
    }
</style>

<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="{{ route('archived.index') }}" class="text-pink">Архив</a></li>
                <li class="breadcrumb-item active">{{ $archivedThing->name }}</li>
            </ol>
        </nav>
        <a href="{{ route('archived.index') }}" class="btn btn-outline-secondary btn-sm rounded-pill px-3">
            <i class="fas fa-undo me-1"></i> Назад
        </a>
    </div>

    <div class="row">
        <div class="col-md-8">
            <div class="card detail-card p-4">
                <div class="d-flex align-items-center mb-4">
                    <div class="icon-circle me-3 mb-0">
                        <i class="fas fa-file-invoice fa-lg"></i>
                    </div>
                    <h3 class="mb-0 fw-bold">{{ $archivedThing->name }}</h3>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="info-label">Описание объекта</div>
                        <div class="info-value">{{ $archivedThing->description ?? 'Описание отсутствует' }}</div>

                        <div class="info-label">Количество</div>
                        <div class="info-value"><span class="badge bg-light text-dark border">{{ $archivedThing->formatted_amount }}</span></div>

                        <div class="info-label">Гарантийный срок</div>
                        <div class="info-value text-muted">
                            <i class="far fa-calendar-check me-1"></i> 
                            {{ $archivedThing->wrnt ? $archivedThing->wrnt->format('d.m.Y') : 'Без гарантии' }}
                        </div>
                    </div>

                    <div class="col-md-6 border-start ps-4">
                        <div class="info-label">Первоначальный владелец</div>
                        <div class="info-value">
                            <strong>{{ $archivedThing->owner_name }}</strong><br>
                            <small class="text-muted">{{ $archivedThing->owner_email }}</small>
                        </div>

                        <div class="info-label">Последнее место хранения</div>
                        <div class="info-value">
                            <i class="fas fa-map-marker-alt text-pink me-1"></i>
                            {{ $archivedThing->place_name ?? 'Не указано' }}
                        </div>

                        @if($archivedThing->last_user_name)
                        <div class="info-label">Последний держатель</div>
                        <div class="info-value">
                            {{ $archivedThing->last_user_name }}
                        </div>
                        @endif
                    </div>
                </div>

                <hr class="my-4 opacity-5">

                @if($archivedThing->metadata)
                <div class="meta-box p-3">
                    <h6 class="fw-bold mb-2 small text-uppercase">Технический лог системы:</h6>
                    <pre class="mb-0" style="font-size: 0.75rem;">{{ json_encode($archivedThing->metadata, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre>
                </div>
                @endif
            </div>

            <div class="mt-4 d-flex gap-2">
                @if(!$archivedThing->restored)
                    <form action="{{ route('archived.restore', $archivedThing) }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-pink px-4 rounded-pill" onclick="return confirm('Восстановить вещь?')">
                            <i class="fas fa-magic me-2"></i> Восстановить в реестр
                        </button>
                    </form>
                @endif

                @can('admin')
                    <form action="{{ route('archived.force-delete', $archivedThing) }}" method="POST">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-outline-danger px-4 rounded-pill" onclick="return confirm('Удалить навсегда?')">
                            <i class="fas fa-eraser me-2"></i> Очистить запись
                        </button>
                    </form>
                @endcan
            </div>
        </div>

        <div class="col-md-4">
            <div class="card status-panel {{ $archivedThing->restored ? 'bg-success text-white' : 'bg-dark text-white' }} p-4 shadow-lg">
                <div class="text-center">
                    @if($archivedThing->restored)
                        <i class="fas fa-check-circle fa-4x mb-3"></i>
                        <h4 class="fw-bold">Объект возвращен</h4>
                        <p class="opacity-75 small">Запись была восстановлена из архива и снова активна в системе.</p>
                        <div class="mt-3 pt-3 border-top border-white border-opacity-25 text-start">
                            <div class="small opacity-75">Восстановил:</div>
                            <div class="fw-bold">{{ $archivedThing->restored_by_name }}</div>
                            <div class="small opacity-75 mt-2">Дата:</div>
                            <div class="fw-bold">{{ $archivedThing->formatted_restored_at }}</div>
                        </div>
                    @else
                        <i class="fas fa-archive fa-4x mb-3 text-pink"></i>
                        <h4 class="fw-bold">Статус: Архив</h4>
                        <p class="opacity-75 small">Этот предмет был удален из основного списка. Данные сохранены для истории.</p>
                        <div class="mt-3 pt-3 border-top border-white border-opacity-10 text-start">
                            <div class="small opacity-75">Дата удаления:</div>
                            <div class="fw-bold text-pink">{{ $archivedThing->formatted_deleted_at }}</div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection