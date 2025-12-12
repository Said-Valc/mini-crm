<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\TicketStoreRequest;
use App\Http\Resources\StatisticsResource;
use App\Http\Resources\TicketResource;
use App\Models\Ticket;
use App\Repositories\TicketRepository;
use App\Services\TicketService;
use Illuminate\Http\JsonResponse;

class TicketController extends Controller
{
    public function __construct(
        private TicketService $ticketService,
        private TicketRepository $ticketRepository
    ) {}
    
    public function store(TicketStoreRequest $request): JsonResponse
    {
        try {
            $ticket = $this->ticketService->createFromRequest($request);
            
            return response()->json([
                'success' => true,
                'message' => 'Заявка успешно создана',
                'data' => new TicketResource($ticket),
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Ошибка при создании заявки',
                'error' => $e->getMessage(),
            ], 500);
        }
    }
    
    public function statistics(): JsonResponse
    {
        $statistics = $this->ticketRepository->getStatistics();
        
        return response()->json([
            'success' => true,
            'data' => new StatisticsResource($statistics),
        ]);
    }
    
    public function show(Ticket $ticket): JsonResponse
    {
        $ticket->load(['customer', 'media']);
        
        return response()->json([
            'success' => true,
            'data' => new TicketResource($ticket),
        ]);
    }
}