@extends('layouts.app')

@section('title', 'Глобальный реестр')

@section('content')
<div class="container-fluid py-4 px-md-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="fw-bold mb-1" style="color: #2d0a1a;">
                <i class="fas fa-user-shield me-2 text-pink"></i>Глобальный реестр
            </h1>
            <p class="text-muted">Полный аудит всех материальных ценностей системы</p>
        </div>
        <div class="d-flex gap-2">
            <span class="badge bg-light text-dark border p-2 px-3 rounded-pill">
                Всего позиций: {{ $things->total() }}
            </span>
        </div>
    </div>

    <div class="card border-0 shadow-sm" style="border-radius: 20px;">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead style="background-color: #f8f9fa;">
                    <tr>
                        <th class="ps-4 py-3 text-muted small uppercase">ID</th>
                        <th class="py-3 text-muted small uppercase">Название и описание</th>
                        <th class="py-3 text-muted small uppercase">Владелец</th>
                        <th class="py-3 text-muted small uppercase">Гарантия</th>
                        <th class="py-3 text-muted small uppercase">Текущий пользователь</th>
                        <th class="py-3 text-muted small uppercase">Местоположение</th>
                        <th class="py-3 text-muted small uppercase text-center">Кол-во</th>
                        <th class="pe-4 py-3 text-muted small uppercase">Дата создания</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($things as $thing)
                        <tr>
                            <td class="ps-4 text-muted fw-bold">#{{ $thing->id }}</td>
                            <td>
                                <div class="fw-bold text-dark">{{ $thing->name }}</div>
                                <div class="small text-muted text-truncate" style="max-width: 250px;">
                                    {{ $thing->description ?? '—' }}
                                </div>
                            </td>
                            <td>
                                <span class="badge bg-opacity-10 bg-dark text-dark border">
                                    <i class="fas fa-user-tie me-1"></i>{{ $thing->owner->name }}
                                </span>
                            </td>
                            <td>
                                @if($thing->wrnt)
                                    <span class="small {{ $thing->wrnt->isPast() ? 'text-danger fw-bold' : 'text-dark' }}">
                                        <i class="fas fa-calendar-check me-1 opacity-50"></i>{{ $thing->wrnt->format('d.m.Y') }}
                                    </span>
                                @else
                                    <span class="text-muted small">нет</span>
                                @endif
                            </td>
                            <td>
                                @if($thing->latest_user)
                                    <div class="d-flex align-items-center">
                                        <div class="rounded-circle bg-pink text-white d-flex align-items-center justify-content-center me-2" style="width: 24px; height: 24px; font-size: 0.7rem;">
                                            {{ strtoupper(substr($thing->latest_user->name, 0, 1)) }}
                                        </div>
                                        <span class="small fw-bold">{{ $thing->latest_user->name }}</span>
                                    </div>
                                @else
                                    <span class="badge bg-light text-muted fw-normal">На складе</span>
                                @endif
                            </td>
                            <td>
                                @if($thing->latest_place)
                                    <a href="{{ route('places.show', $thing->latest_place) }}" class="text-decoration-none text-dark small">
                                        <i class="fas fa-map-marker-alt text-danger me-1 opacity-50"></i>{{ $thing->latest_place->name }}
                                    </a>
                                @else
                                    <span class="text-muted small">—</span>
                                @endif
                            </td>
                            <td class="text-center">
                                @if($thing->latest_usage)
                                    <span class="fw-bold px-2 py-1 bg-light rounded border small">
                                        {{ $thing->latest_usage->amount }} 
                                        <small class="text-muted">{{ $thing->latest_usage->unit->abbreviation ?? '' }}</small>
                                    </span>
                                @else
                                    <span class="text-muted small">—</span>
                                @endif
                            </td>
                            <td class="pe-4 small text-muted">
                                {{ $thing->created_at->format('d.m.Y') }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-5 text-muted">
                                <i class="fas fa-box-open fa-3x mb-3 opacity-25"></i><br>Реестр пуст
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-4">
        {{ $things->links() }}
    </div>
</div>
@endsection