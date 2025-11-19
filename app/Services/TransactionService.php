<?php

namespace App\Services;

use App\Events\TransactionCreated;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class TransactionService
{
    const COMMISSION_RATE = 0.015;
    const MAX_RETRY_ATTEMPTS = 3;

    public function transfer(int $senderId, int $receiverId, float $amount): Transaction
    {
        $this->validateTransfer($senderId, $receiverId, $amount);

        $attempts = 0;
        $lastException = null;

        while ($attempts < self::MAX_RETRY_ATTEMPTS) {
            try {
                return $this->executeTransfer($senderId, $receiverId, $amount);
            } catch (\Exception $e) {
                $lastException = $e;
                $attempts++;
                
                if ($this->isDeadlockException($e) && $attempts < self::MAX_RETRY_ATTEMPTS) {
                    usleep(100000 * $attempts);
                    continue;
                }
                
                throw $e;
            }
        }

        throw $lastException;
    }

    protected function executeTransfer(int $senderId, int $receiverId, float $amount): Transaction
    {
        return DB::transaction(function () use ($senderId, $receiverId, $amount) {
            $sender = User::where('id', $senderId)->lockForUpdate()->first();
            $receiver = User::where('id', $receiverId)->lockForUpdate()->first();

            if (!$sender || !$receiver) {
                throw new \Exception('User not found.');
            }

            $commissionFee = round($amount * self::COMMISSION_RATE, 2);
            $totalDebit = $amount + $commissionFee;

            if ($sender->balance < $totalDebit) {
                throw new \Exception('Insufficient balance.');
            }

            $sender->balance -= $totalDebit;
            $sender->save();

            $receiver->balance += $amount;
            $receiver->save();

            $transaction = Transaction::create([
                'sender_id' => $senderId,
                'receiver_id' => $receiverId,
                'amount' => $amount,
                'commission_fee' => $commissionFee,
            ]);

            $transaction->load(['sender', 'receiver']);

            TransactionCreated::dispatch($transaction);

            return $transaction;
        });
    }

    protected function validateTransfer(int $senderId, int $receiverId, float $amount): void
    {
        if ($senderId === $receiverId) {
            throw new \Exception('Cannot transfer to yourself.');
        }

        if ($amount <= 0) {
            throw new \Exception('Amount must be greater than zero.');
        }

        if (!User::where('id', $receiverId)->exists()) {
            throw new \Exception('Receiver does not exist.');
        }

        $sender = User::find($senderId);
        if (!$sender) {
            throw new \Exception('Sender does not exist.');
        }

        $commissionFee = round($amount * self::COMMISSION_RATE, 2);
        $totalDebit = $amount + $commissionFee;

        if ($sender->balance < $totalDebit) {
            throw new \Exception('Insufficient balance.');
        }
    }

    protected function isDeadlockException(\Exception $e): bool
    {
        $message = strtolower($e->getMessage());
        return str_contains($message, 'deadlock') || str_contains($message, 'lock wait timeout');
    }

    public function getUserTransactions(int $userId)
    {
        return Transaction::where('sender_id', $userId)
            ->orWhere('receiver_id', $userId)
            ->with(['sender:id,name', 'receiver:id,name'])
            ->orderBy('created_at', 'desc')
            ->get();
    }

    public function getUserBalance(int $userId): string
    {
        $user = User::find($userId);
        return $user ? $user->balance : '0.00';
    }
}

