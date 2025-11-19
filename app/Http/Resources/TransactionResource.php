<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TransactionResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $user = $request->user();
        
        return [
            'id' => $this->id,
            'type' => $this->sender_id === $user->id ? 'sent' : 'received',
            'sender' => $this->sender->name,
            'receiver' => $this->receiver->name,
            'amount' => $this->amount,
            'commission_fee' => $this->commission_fee,
            'created_at' => $this->created_at,
        ];
    }
}
