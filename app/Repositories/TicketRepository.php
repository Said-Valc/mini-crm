<?php

namespace App\Repositories;

use App\Models\Ticket;
use Carbon\Carbon;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

class TicketRepository
{
    public function create(array $data): Ticket
    {
        return Ticket::create($data);
    }
    
    public function update(Ticket $ticket, array $data): bool
    {
        return $ticket->update($data);
    }
    
    public function paginate(int $perPage = 15): LengthAwarePaginator
    {
        return Ticket::with('customer')
            ->orderBy('created_at', 'desc')
            ->paginate($perPage);
    }
    
    public function find(int $id): ?Ticket
    {
        return Ticket::with(['customer', 'media'])->find($id);
    }
    
    public function filter(array $filters): LengthAwarePaginator
    {
        $query = Ticket::with('customer');
        
        if (!empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }
        
        if (!empty($filters['email'])) {
            $query->whereHas('customer', function ($q) use ($filters) {
                $q->where('email', 'like', '%' . $filters['email'] . '%');
            });
        }
        
        if (!empty($filters['phone'])) {
            $query->whereHas('customer', function ($q) use ($filters) {
                $q->where('phone', 'like', '%' . $filters['phone'] . '%');
            });
        }
        
        if (!empty($filters['date_from'])) {
            $query->whereDate('created_at', '>=', $filters['date_from']);
        }
        
        if (!empty($filters['date_to'])) {
            $query->whereDate('created_at', '<=', $filters['date_to']);
        }
        
        return $query->orderBy('created_at', 'desc')->paginate(15);
    }
    
    public function getStatistics(): array
    {
        return [
            'today' => Ticket::today()->count(),
            'week' => Ticket::thisWeek()->count(),
            'month' => Ticket::thisMonth()->count(),
            'total' => Ticket::count(),
            'new' => Ticket::byStatus('new')->count(),
            'in_progress' => Ticket::byStatus('in_progress')->count(),
            'processed' => Ticket::byStatus('processed')->count(),
        ];
    }
}