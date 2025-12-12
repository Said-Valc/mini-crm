@extends('layouts.app')

@section('title', 'Главная панель')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1>Главная панель</h1>
    <div class="btn-group">
        <a href="{{ route('admin.tickets.index') }}" class="btn btn-primary">
            📋 Все заявки
        </a>
        <a href="{{ route('widget') }}" target="_blank" class="btn btn-outline-secondary">
            🔗 Виджет
        </a>
    </div>
</div>

<div class="row mb-4">
    <div class="col-md-3">
        <div class="card border-primary">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted mb-2">Новые</h6>
                        <h3 class="mb-0">{{ $stats['new'] ?? 0 }}</h3>
                    </div>
                    <div class="avatar-sm bg-primary bg-opacity-10 rounded p-3">
                        <span class="fs-2">🆕</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="card border-warning">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted mb-2">В работе</h6>
                        <h3 class="mb-0">{{ $stats['in_progress'] ?? 0 }}</h3>
                    </div>
                    <div class="avatar-sm bg-warning bg-opacity-10 rounded p-3">
                        <span class="fs-2">⚙️</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="card border-success">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted mb-2">Обработано</h6>
                        <h3 class="mb-0">{{ $stats['processed'] ?? 0 }}</h3>
                    </div>
                    <div class="avatar-sm bg-success bg-opacity-10 rounded p-3">
                        <span class="fs-2">✅</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="card border-info">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted mb-2">Всего</h6>
                        <h3 class="mb-0">{{ $stats['total'] ?? 0 }}</h3>
                    </div>
                    <div class="avatar-sm bg-info bg-opacity-10 rounded p-3">
                        <span class="fs-2">📊</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Последние заявки</h5>
                <a href="{{ route('admin.tickets.index') }}" class="btn btn-sm btn-outline-primary">
                    Все заявки →
                </a>
            </div>
            <div class="card-body">
                @if($recentTickets->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Клиент</th>
                                    <th>Тема</th>
                                    <th>Статус</th>
                                    <th>Дата</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($recentTickets as $ticket)
                                    <tr style="cursor: pointer;" onclick="window.location='{{ route('admin.tickets.show', $ticket) }}'">
                                        <td>#{{ $ticket->id }}</td>
                                        <td>{{ $ticket->customer->name }}</td>
                                        <td>{{ Str::limit($ticket->subject, 40) }}</td>
                                        <td>
                                            <span class="badge bg-{{ $ticket->status === 'new' ? 'danger' : ($ticket->status === 'in_progress' ? 'warning' : 'success') }}">
                                                {{ __('ticket.status.' . $ticket->status) }}
                                            </span>
                                        </td>
                                        <td>{{ $ticket->created_at->format('d.m.Y H:i') }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center py-4">
                        <div class="fs-1 mb-3">📭</div>
                        <h5>Заявок пока нет</h5>
                        <p class="text-muted">Как только клиенты начнут оставлять заявки через виджет, они появятся здесь.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Быстрые действия</h5>
            </div>
            <div class="card-body">
                <div class="list-group">
                    <a href="{{ route('admin.tickets.index') }}?status=new" class="list-group-item list-group-item-action d-flex align-items-center">
                        <span class="me-3">🆕</span>
                        <div>
                            <div class="fw-semibold">Новые заявки</div>
                            <small class="text-muted">Требуют внимания</small>
                        </div>
                    </a>
                    
                    <a href="{{ route('admin.tickets.index') }}?status=in_progress" class="list-group-item list-group-item-action d-flex align-items-center">
                        <span class="me-3">⚙️</span>
                        <div>
                            <div class="fw-semibold">В работе</div>
                            <small class="text-muted">Активные заявки</small>
                        </div>
                    </a>
                    
                    <a href="{{ route('widget') }}" target="_blank" class="list-group-item list-group-item-action d-flex align-items-center">
                        <span class="me-3">🔗</span>
                        <div>
                            <div class="fw-semibold">Посмотреть виджет</div>
                            <small class="text-muted">Как видят клиенты</small>
                        </div>
                    </a>
                    
                    <div class="list-group-item">
                        <div class="fw-semibold mb-2">Ваша роль</div>
                        <div class="badge bg-primary">
                            {{ Auth::user()->getRoleNames()->first() ?? 'Пользователь' }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection