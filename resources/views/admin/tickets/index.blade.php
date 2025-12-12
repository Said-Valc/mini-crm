@extends('layouts.app')

@section('title', 'Заявки')

@section('content')
<div class="row mb-4">
    <div class="col">
        <h1>Заявки</h1>
    </div>
</div>

<div class="card mb-4">
    <div class="card-header">
        <h5 class="mb-0">Фильтры</h5>
    </div>
    <div class="card-body">
        <form method="GET" action="{{ route('admin.tickets.index') }}">
            <div class="row g-3">
                <div class="col-md-3">
                    <label for="status" class="form-label">Статус</label>
                    <select name="status" id="status" class="form-select">
                        <option value="">Все</option>
                        @foreach($statuses as $status)
                            <option value="{{ $status }}" {{ request('status') == $status ? 'selected' : '' }}>
                                {{ __('ticket.status.' . $status) }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="text" name="email" id="email" class="form-control" 
                           value="{{ request('email') }}" placeholder="Введите email">
                </div>
                <div class="col-md-3">
                    <label for="phone" class="form-label">Телефон</label>
                    <input type="text" name="phone" id="phone" class="form-control" 
                           value="{{ request('phone') }}" placeholder="Введите телефон">
                </div>
                <div class="col-md-3">
                    <label for="date_from" class="form-label">Дата от</label>
                    <input type="date" name="date_from" id="date_from" class="form-control" 
                           value="{{ request('date_from') }}">
                </div>
                <div class="col-md-3">
                    <label for="date_to" class="form-label">Дата до</label>
                    <input type="date" name="date_to" id="date_to" class="form-control" 
                           value="{{ request('date_to') }}">
                </div>
                <div class="col-md-12">
                    <button type="submit" class="btn btn-primary">Применить</button>
                    <a href="{{ route('admin.tickets.index') }}" class="btn btn-secondary">Сбросить</a>
                </div>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-body">
        @if($tickets->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Тема</th>
                            <th>Клиент</th>
                            <th>Телефон</th>
                            <th>Email</th>
                            <th>Статус</th>
                            <th>Дата создания</th>
                            <th>Действия</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($tickets as $ticket)
                            <tr>
                                <td>{{ $ticket->id }}</td>
                                <td>{{ Str::limit($ticket->subject, 50) }}</td>
                                <td>{{ $ticket->customer->name }}</td>
                                <td>{{ $ticket->customer->phone }}</td>
                                <td>{{ $ticket->customer->email ?? '-' }}</td>
                                <td>
                                    <span class="badge status-badge status-{{ $ticket->status }}">
                                        {{ __('ticket.status.' . $ticket->status) }}
                                    </span>
                                </td>
                                <td>{{ $ticket->created_at->format('d.m.Y H:i') }}</td>
                                <td>
                                    <a href="{{ route('admin.tickets.show', $ticket) }}" 
                                       class="btn btn-sm btn-outline-primary">
                                        Просмотр
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            
            <div class="mt-4">
                {{ $tickets->links() }}
            </div>
        @else
            <div class="alert alert-info">
                Заявки не найдены
            </div>
        @endif
    </div>
</div>
@endsection