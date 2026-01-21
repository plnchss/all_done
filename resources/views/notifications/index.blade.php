@extends('layouts.app')

@section('title', 'Центр уведомлений')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="fw-bold" style="color: #2d0a1a;">Мои уведомления</h1>
        <span class="badge rounded-pill px-3 py-2" style="background: #85144b;">
            Всего: {{ $notifications->total() }}
        </span>
    </div>
    
    @if($notifications->isEmpty())
        <div class="card p-5 text-center border-0 shadow-sm">
            <i class="fas fa-bell-slash fa-3x mb-3 text-light"></i>
            <h5 class="text-muted">У вас пока нет уведомлений</h5>
        </div>
    @else
        <div class="row">
            @foreach($notifications as $notification)
                <div class="col-12 mb-3">
                    <div class="card border-0 shadow-sm {{ !$notification->read ? 'my-thing-row' : '' }}" 
                         style="transition: 0.3s; border-radius: 15px;">
                        <div class="card-body d-flex align-items-center p-4">
                            <div class="notif-icon-circle me-4 d-none d-md-flex" 
                                 style="width: 50px; height: 50px; border-radius: 50%; background: {{ !$notification->read ? '#fff' : '#f8f9fa' }}; align-items: center; justify-content: center; color: #85144b; box-shadow: inset 0 0 10px rgba(0,0,0,0.05);">
                                <i class="fas {{ !$notification->read ? 'fa-envelope' : 'fa-envelope-open' }} fa-lg"></i>
                            </div>
                            
                            <div class="flex-grow-1">
                                <div class="d-flex justify-content-between align-items-start">
                                    <h5 class="card-title fw-bold mb-1" style="color: #2d0a1a;">
                                        {{ $notification->title }}
                                        @if(!$notification->read)
                                            <span class="badge rounded-pill bg-danger ms-2" style="font-size: 0.6rem;">NEW</span>
                                        @endif
                                    </h5>
                                    <small class="text-muted">{{ $notification->created_at->diffForHumans() }}</small>
                                </div>
                                <p class="card-text text-secondary mb-2">{{ Str::limit($notification->message, 120) }}</p>
                                <div class="d-flex justify-content-between align-items-center">
                                    <small class="text-muted">
                                        <i class="fas fa-user-edit me-1"></i> {{ $notification->fromUser->name }}
                                    </small>
                                    <a href="{{ route('notifications.show', $notification) }}" 
                                       class="btn btn-sm px-4 rounded-pill" 
                                       style="background: #2d0a1a; color: white;">
                                        Просмотр <i class="fas fa-chevron-right ms-1" style="font-size: 0.7rem;"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
        
        <div class="mt-4 d-flex justify-content-center">
            {{ $notifications->links() }}
        </div>
    @endif
</div>
@endsection