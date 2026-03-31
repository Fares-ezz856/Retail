<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class BookingResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'start_date'=>$this->start_date->format('Y-m-d'),
            'end_date'=>$this->end_date->format('Y-m-d'),
            'total_price'=>$this->total_price,
            'status'=>$this->status,
            'payment_status'=>$this->payment_status,
            'user_name'=>$this->user->name,
            'tool_name'=>$this->tool->title,
        ];
    }
}
