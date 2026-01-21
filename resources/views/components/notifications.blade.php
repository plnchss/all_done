@php
    $unreadCount = Auth::user()->unreadNotificationsCount();
    $notifications = Auth::user()->notifications()->latest()->limit(5)->get();
    
    $unreadDescCount = Auth::user()->unreadDescriptionNotificationsCount();
    $descNotifications = Auth::user()->descriptionNotifications()->latest()->limit(5)->get();
    
    $totalUnread = $unreadCount + $unreadDescCount;
@endphp

<style>
    .notifications-dropdown {
        width: 320px;
        border: none;
        border-radius: 15px;
        box-shadow: 0 10px 25px rgba(0,0,0,0.15);
        padding: 0;
        margin-top: 10px !important;
    }
    .notif-item {
        padding: 12px 20px;
        border-bottom: 1px solid #f8f0f3;
        transition: 0.2s;
        white-space: normal;
    }
    .notif-item:hover {
        background-color: #fff0f6;
    }
    .notif-unread {
        background-color: #fdf2f7;
        border-left: 3px solid #d63384;
    }
    .notif-icon {
        width: 35px;
        height: 35px;
        border-radius: 50%;
        background: #fce4ec;
        color: #d63384;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }
    .notif-badge {
        position: absolute;
        top: 0;
        right: 0;
        font-size: 0.65rem;
        padding: 0.35em 0.5em;
        border: 2px solid #2d0a1a; /* Под цвет набара */
    }
</style>

<li class="nav-item dropdown">
    <a class="nav-link position-relative" href="#" id="notificationsDropdown" role="button" 
       data-bs-toggle="dropdown" aria-expanded="false">
        <i class="fas fa-bell fa-lg"></i>
        @if($totalUnread > 0)
            <span class="badge rounded-pill bg-danger notif-badge">
                {{ $totalUnread > 9 ? '9+' : $totalUnread }}
            </span>
        @endif
    </a>
    
    <ul class="dropdown-menu dropdown-menu-end notifications-dropdown" aria-labelledby="notificationsDropdown">
        <li>
            <div class="d-flex justify-content-between align-items-center p-3">
                <h6 class="mb-0 fw-bold" style="color: #2d0a1a;">Уведомления</h6>
                @if($totalUnread > 0)
                    <span class="badge bg-pink small">{{ $totalUnread }} новых</span>
                @endif
            </div>
        </li>
        
        <div style="max-height: 350px; overflow-y: auto;">
            {{-- Секция Назначений --}}
            @foreach($notifications as $notification)
                <li>
                    <a class="dropdown-item notif-item d-flex align-items-start {{ !$notification->read ? 'notif-unread' : '' }}" 
                       href="{{ route('notifications.show', $notification) }}">
                        <div class="notif-icon me-3">
                            <i class="fas fa-exchange-alt"></i>
                        </div>
                        <div>
                            <div class="small fw-bold text-dark">{{ $notification->title }}</div>
                            <div class="text-muted mb-1" style="font-size: 0.75rem;">
                                {{ Str::limit($notification->message, 50) }}
                            </div>
                            <small class="text-secondary" style="font-size: 0.7rem;">
                                <i class="far fa-clock me-1"></i> {{ $notification->created_at->diffForHumans() }}
                            </small>
                        </div>
                    </a>
                </li>
            @endforeach

            {{-- Секция Описаний --}}
            @foreach($descNotifications as $notification)
    <li>
        <div class="dropdown-item notif-item d-flex align-items-start {{ !$notification->read ? 'notif-unread' : '' }}">
            <div class="notif-icon me-3" style="background: #e3f2fd; color: #1976d2;">
                <i class="fas fa-pen-nib"></i>
            </div>
            <div class="flex-grow-1">
                <a href="{{ route('things.show', $notification->thing) }}" class="text-decoration-none">
                    <div class="small fw-bold text-dark">{{ $notification->title }}</div>
                    <div class="text-muted mb-1" style="font-size: 0.75rem;">
                        {{ Str::limit($notification->message, 50) }}
                    </div>
                </a>
                
                {{-- КНОПКА ДЛЯ УДАЛЕНИЯ УВЕДОМЛЕНИЯ --}}
                @if(!$notification->read)
                <form action="{{ route('app.notifications.description.read', $notification->id) }}" method="POST" class="mt-1">
                    @csrf
                    <button type="submit" class="btn btn-sm p-0 text-primary fw-bold" style="font-size: 0.7rem;">
                        Ознакомлен
                    </button>
                </form>
                @endif
                
                <small class="text-secondary" style="font-size: 0.7rem;">
                    <i class="far fa-clock me-1"></i> {{ $notification->created_at->diffForHumans() }}
                </small>
            </div>
        </div>
    </li>
@endforeach

            @if($notifications->isEmpty() && $descNotifications->isEmpty())
                <li class="p-4 text-center">
                    <i class="fas fa-check-double fa-2x mb-2 text-light"></i>
                    <p class="text-muted small mb-0">Новых уведомлений нет</p>
                </li>
            @endif
        </div>
        
        <li>
            <a class="dropdown-item text-center py-2 fw-bold border-top" 
               href="{{ route('notifications.index') }}" 
               style="color: #85144b; font-size: 0.85rem;">
                Показать все
            </a>
        </li>
    </ul>
</li>