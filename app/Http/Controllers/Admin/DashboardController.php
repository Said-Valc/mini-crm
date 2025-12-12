<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Ticket;
use App\Repositories\TicketRepository;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __construct(private TicketRepository $ticketRepository) 
    {
        $this->middleware(['auth', 'role:admin|manager']);
    }
    
    public function index()
    {
        $stats = $this->ticketRepository->getStatistics();
        
        $recentTickets = Ticket::with('customer')
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();
        
        return view('admin.dashboard', compact('stats', 'recentTickets'));
    }
}