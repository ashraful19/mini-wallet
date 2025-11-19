<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreTransactionRequest;
use App\Http\Resources\TransactionCollection;
use App\Http\Resources\TransactionResource;
use App\Services\TransactionService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    public function __construct(protected TransactionService $transactionService)
    {
    }

    public function index(Request $request)
    {
        $user = $request->user();
        $transactions = $this->transactionService->getUserTransactions($user->id);
        $balance = $this->transactionService->getUserBalance($user->id);

        return response()->json([
            'balance' => $balance,
            'transactions' => TransactionResource::collection($transactions),
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
            ],
        ]);
    }

    public function store(StoreTransactionRequest $request): JsonResponse
    {
        try {
            $user = $request->user();
            $transaction = $this->transactionService->transfer(
                $user->id,
                $request->receiver_id,
                $request->amount
            );

            return response()->json([
                'message' => 'Transaction successful',
                'transaction' => new TransactionResource($transaction),
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Transaction failed',
                'error' => $e->getMessage(),
            ], 422);
        }
    }
}
