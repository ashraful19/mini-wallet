<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\ResourceCollection;

class TransactionCollection extends ResourceCollection
{
    public $collects = TransactionResource::class;
    
    public $balance;

    public function __construct($resource, $balance)
    {
        parent::__construct($resource);
        $this->balance = $balance;
    }

    public function toArray(Request $request): array
    {
        return [
            'balance' => $this->balance,
            'transactions' => $this->collection,
        ];
    }
}
