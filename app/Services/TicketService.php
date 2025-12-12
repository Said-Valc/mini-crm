<?php

namespace App\Services;

use App\Http\Requests\Api\TicketStoreRequest;
use App\Models\Ticket;
use App\Repositories\CustomerRepository;
use App\Repositories\TicketRepository;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;

class TicketService
{
    public function __construct(
        private TicketRepository $ticketRepository,
        private CustomerRepository $customerRepository
    ) {}
    
    public function createFromRequest(TicketStoreRequest $request): Ticket
    {
        return DB::transaction(function () use ($request) {
            // Находим или создаем клиента
            $customer = $this->customerRepository->findOrCreateByPhone(
                $request->phone,
                [
                    'name' => $request->name,
                    'email' => $request->email,
                ]
            );
            
            // Создаем заявку
            $ticket = $this->ticketRepository->create([
                'customer_id' => $customer->id,
                'subject' => $request->subject,
                'content' => $request->content,
                'status' => 'new',
            ]);
            
            // Прикрепляем файлы если есть
            if ($request->hasFile('files')) {
                $this->attachFiles($ticket, $request->file('files'));
            }
            
            return $ticket;
        });
    }
    
    private function attachFiles(Ticket $ticket, array $files): void
    {
        foreach ($files as $file) {
            /** @var UploadedFile $file */
            if ($file->isValid()) {
                $ticket->addMedia($file)
                    ->toMediaCollection('ticket_files');
            }
        }
    }
    
    public function updateStatus(Ticket $ticket, string $status): bool
    {
        $data = ['status' => $status];
        
        if ($status === 'processed') {
            $data['response_date'] = now();
        }
        
        return $this->ticketRepository->update($ticket, $data);
    }
}