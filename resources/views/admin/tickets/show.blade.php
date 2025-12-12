@extends('layouts.app')

@section('title', 'Заявка #' . $ticket->id)

@section('content')
<div class="row mb-4">
    <div class="col">
        <h1>Заявка #{{ $ticket->id }}</h1>
    </div>
    <div class="col-auto">
        <a href="{{ route('admin.tickets.index') }}" class="btn btn-secondary">
            ← Назад к списку
        </a>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card mb-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Информация о заявке</h5>
                <span class="badge status-badge status-{{ $ticket->status }}">
                    {{ __('ticket.status.' . $ticket->status) }}
                </span>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <strong>Тема:</strong>
                    <p class="mt-1">{{ $ticket->subject }}</p>
                </div>
                
                <div class="mb-3">
                    <strong>Сообщение:</strong>
                    <p class="mt-1">{{ $ticket->content }}</p>
                </div>
                
                <div class="mb-3">
                    <strong>Дата создания:</strong>
                    <p class="mt-1">{{ $ticket->created_at->format('d.m.Y H:i') }}</p>
                </div>
                
                @if($ticket->response_date)
                    <div class="mb-3">
                        <strong>Дата ответа:</strong>
                        <p class="mt-1">{{ $ticket->response_date->format('d.m.Y H:i') }}</p>
                    </div>
                @endif
                
                <hr>
                
                <h6>Изменение статуса</h6>
                <form action="{{ route('admin.tickets.updateStatus', $ticket) }}" method="POST" class="row g-3">
                    @csrf
                    <div class="col-auto">
                        <select name="status" class="form-select" required>
                            <option value="new" {{ $ticket->status == 'new' ? 'selected' : '' }}>
                                Новый
                            </option>
                            <option value="in_progress" {{ $ticket->status == 'in_progress' ? 'selected' : '' }}>
                                В работе
                            </option>
                            <option value="processed" {{ $ticket->status == 'processed' ? 'selected' : '' }}>
                                Обработан
                            </option>
                        </select>
                    </div>
                    <div class="col-auto">
                        <button type="submit" class="btn btn-primary">Обновить статус</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">Информация о клиенте</h5>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <strong>Имя:</strong>
                    <p class="mt-1">{{ $ticket->customer->name }}</p>
                </div>
                
                <div class="mb-3">
                    <strong>Телефон:</strong>
                    <p class="mt-1">{{ $ticket->customer->phone }}</p>
                </div>
                
                @if($ticket->customer->email)
                    <div class="mb-3">
                        <strong>Email:</strong>
                        <p class="mt-1">{{ $ticket->customer->email }}</p>
                    </div>
                @endif
            </div>
        </div>
        
        @if($ticket->media->count() > 0)
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Прикрепленные файлы</h5>
                </div>
                <div class="card-body">
                    <div class="list-group">
                        @foreach($ticket->media as $file)
                            <div class="list-group-item d-flex justify-content-between align-items-center">
                                <div>
                                    <i class="fas fa-file me-2"></i>
                                    {{ Str::limit($file->file_name, 30) }}
                                </div>
                                <a href="{{ $file->getUrl() }}" 
                                   class="btn btn-sm btn-outline-primary" 
                                   target="_blank" 
                                   download="{{ $file->file_name }}">
                                    Скачать
                                </a>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        @endif
    </div>
</div>
@endsection