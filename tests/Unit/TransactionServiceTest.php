<?php

namespace Tests\Unit;

use Tests\TestCase;
use App\Models\User;
use App\Models\Transaction;
use App\Services\TransactionService;
use Illuminate\Foundation\Testing\RefreshDatabase;

class TransactionServiceTest extends TestCase
{
    use RefreshDatabase;

    protected TransactionService $service;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = new TransactionService();
    }

    public function test_transfer_creates_transaction_successfully()
    {
        $sender = User::factory()->create(['balance' => 1000.00]);
        $receiver = User::factory()->create(['balance' => 500.00]);

        $transaction = $this->service->transfer(
            $sender->id,
            $receiver->id,
            100.00
        );

        $this->assertDatabaseHas('transactions', [
            'sender_id' => $sender->id,
            'receiver_id' => $receiver->id,
            'amount' => 100.00,
            'commission_fee' => 1.50,
        ]);

        $sender->refresh();
        $receiver->refresh();

        $this->assertEquals('898.50', $sender->balance);
        $this->assertEquals('600.00', $receiver->balance);
    }

    public function test_transfer_fails_with_insufficient_balance()
    {
        $this->expectException(\Exception::class);
        $this->expectExceptionMessage('Insufficient balance');

        $sender = User::factory()->create(['balance' => 50.00]);
        $receiver = User::factory()->create(['balance' => 100.00]);

        $this->service->transfer(
            $sender->id,
            $receiver->id,
            100.00
        );
    }

    public function test_transfer_fails_with_invalid_sender()
    {
        $this->expectException(\Exception::class);
        $this->expectExceptionMessage('Sender does not exist');

        $receiver = User::factory()->create(['balance' => 100.00]);

        $this->service->transfer(
            99999,
            $receiver->id,
            100.00
        );
    }

    public function test_transfer_fails_with_invalid_receiver()
    {
        $this->expectException(\Exception::class);
        $this->expectExceptionMessage('Receiver does not exist');

        $sender = User::factory()->create(['balance' => 1000.00]);

        $this->service->transfer(
            $sender->id,
            99999,
            100.00
        );
    }

    public function test_transfer_fails_when_sending_to_yourself()
    {
        $this->expectException(\Exception::class);
        $this->expectExceptionMessage('Cannot transfer to yourself');

        $user = User::factory()->create(['balance' => 1000.00]);

        $this->service->transfer(
            $user->id,
            $user->id,
            100.00
        );
    }

    public function test_gets_user_balance()
    {
        $user = User::factory()->create(['balance' => 5000.00]);
        
        $balance = $this->service->getUserBalance($user->id);
        
        $this->assertEquals('5000.00', $balance);
    }

    public function test_gets_user_transactions()
    {
        $user = User::factory()->create(['balance' => 1000.00]);
        $otherUser = User::factory()->create(['balance' => 1000.00]);

        $this->service->transfer($user->id, $otherUser->id, 100.00);
        $this->service->transfer($otherUser->id, $user->id, 50.00);

        $transactions = $this->service->getUserTransactions($user->id);

        $this->assertCount(2, $transactions);
    }

    public function test_transaction_rollback_on_error()
    {
        $sender = User::factory()->create(['balance' => 1000.00]);
        $receiver = User::factory()->create(['balance' => 500.00]);

        try {
            $this->service->transfer(
                $sender->id,
                $receiver->id,
                2000.00
            );
        } catch (\Exception $e) {
            $sender->refresh();
            $this->assertEquals('1000.00', $sender->balance);
        }
    }

    public function test_commission_is_calculated_correctly()
    {
        $sender = User::factory()->create(['balance' => 10000.00]);
        $receiver = User::factory()->create(['balance' => 500.00]);

        $this->service->transfer($sender->id, $receiver->id, 1000.00);

        $this->assertDatabaseHas('transactions', [
            'sender_id' => $sender->id,
            'receiver_id' => $receiver->id,
            'amount' => '1000.00',
            'commission_fee' => '15.00',
        ]);
    }
}
