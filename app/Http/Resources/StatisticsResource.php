<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class StatisticsResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'today' => $this['today'],
            'week' => $this['week'],
            'month' => $this['month'],
            'total' => $this['total'],
            'by_status' => [
                'new' => $this['new'],
                'in_progress' => $this['in_progress'],
                'processed' => $this['processed'],
            ],
        ];
    }
}