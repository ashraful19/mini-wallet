<?php

namespace Tests\Unit;

use Tests\TestCase;
use App\Models\User;
use App\Models\Transaction;
use Illuminate\Foundation\Testing\RefreshDatabase;

class TransactionModelTest extends TestCase
{
    use RefreshDatabase;

    public function test_transaction_has_sender_relationship()
    {
        $sender = User::factory()->create();
        $receiver = User::factory()->create();

        $transaction = Transaction::factory()->create([
            'sender_id' => $sender->id,
            'receiver_id' => $receiver->id,
        ]);

        $this->assertInstanceOf(User::class, $transaction->sender);
        $this->assertEquals($sender->id, $transaction->sender->id);
    }

    public function test_transaction_has_receiver_relationship()
    {
        $sender = User::factory()->create();
        $receiver = User::factory()->create();

        $transaction = Transaction::factory()->create([
            'sender_id' => $sender->id,
            'receiver_id' => $receiver->id,
        ]);

        $this->assertInstanceOf(User::class, $transaction->receiver);
        $this->assertEquals($receiver->id, $transaction->receiver->id);
    }

    public function test_transaction_casts_amounts_to_decimal()
    {
        $transaction = Transaction::factory()->create([
            'amount' => 100.123456,
            'commission_fee' => 1.523456,
        ]);

        $this->assertEquals('100.12', $transaction->amount);
        $this->assertEquals('1.52', $transaction->commission_fee);
    }
}

