<?php

namespace Tests\Unit;

use Tests\TestCase;
use App\Models\User;
use App\Models\Transaction;
use Illuminate\Foundation\Testing\RefreshDatabase;

class UserModelTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_has_balance_attribute()
    {
        $user = User::factory()->create(['balance' => 1000.00]);
        
        $this->assertEquals('1000.00', $user->balance);
    }

    public function test_user_balance_is_cast_to_decimal()
    {
        $user = User::factory()->create(['balance' => 1000.123456]);
        
        $this->assertEquals('1000.12', $user->balance);
    }

    public function test_user_has_sent_transactions_relationship()
    {
        $sender = User::factory()->create();
        $receiver = User::factory()->create();

        Transaction::factory()->create([
            'sender_id' => $sender->id,
            'receiver_id' => $receiver->id,
        ]);

        $this->assertCount(1, $sender->sentTransactions);
    }

    public function test_user_has_received_transactions_relationship()
    {
        $sender = User::factory()->create();
        $receiver = User::factory()->create();

        Transaction::factory()->create([
            'sender_id' => $sender->id,
            'receiver_id' => $receiver->id,
        ]);

        $this->assertCount(1, $receiver->receivedTransactions);
    }

    public function test_user_can_create_api_tokens()
    {
        $user = User::factory()->create();
        
        $token = $user->createToken('test-token');
        
        $this->assertNotNull($token);
        $this->assertNotEmpty($token->plainTextToken);
    }
}

