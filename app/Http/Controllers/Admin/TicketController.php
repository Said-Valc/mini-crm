<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Ticket;
use App\Repositories\TicketRepository;
use Illuminate\Http\Request;

class TicketController extends Controller
{
    public function __construct(private TicketRepository $ticketRepository) 
    {
        $this->middleware(['auth', 'role:admin|manager']);
    }
    
    public function index(Request $request)
    {
        $tickets = $this->ticketRepository->filter($request->all());
        $statuses = ['new', 'in_progress', 'processed'];
        
        return view('admin.tickets.index', compact('tickets', 'statuses'));
    }
    
    public function show(Ticket $ticket)
    {
        $ticket->load(['customer', 'media']);
        
        return view('admin.tickets.show', compact('ticket'));
    }
    
    public function updateStatus(Request $request, Ticket $ticket)
    {
        $request->validate([
            'status' => ['required', 'in:new,in_progress,processed'],
        ]);
        
        $ticket->update([
            'status' => $request->status,
            'response_date' => $request->status === 'processed' ? now() : null,
        ]);
        
        return back()->with('success', 'Статус обновлен');
    }
}