<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Transaction;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;

class TransactionApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_unauthenticated_user_cannot_access_transactions()
    {
        $response = $this->getJson('/api/transactions');

        $response->assertStatus(401);
    }

    public function test_authenticated_user_can_get_transactions()
    {
        $user = User::factory()->create(['balance' => 1000.00]);
        Sanctum::actingAs($user);

        $response = $this->getJson('/api/transactions');

        $response->assertStatus(200)
            ->assertJsonStructure([
                'balance',
                'transactions',
                'user' => ['id', 'name', 'email'],
            ]);
    }

    public function test_user_can_send_money_successfully()
    {
        $sender = User::factory()->create(['balance' => 1000.00]);
        $receiver = User::factory()->create(['balance' => 500.00]);
        
        Sanctum::actingAs($sender);

        $response = $this->postJson('/api/transactions', [
            'receiver_id' => $receiver->id,
            'amount' => 100.00,
        ]);

        $response->assertStatus(201)
            ->assertJson([
                'message' => 'Transaction successful',
            ])
            ->assertJsonStructure([
                'message',
                'transaction' => [
                    'id',
                    'type',
                    'sender',
                    'receiver',
                    'amount',
                    'commission_fee',
                    'created_at',
                ],
            ]);

        $sender->refresh();
        $receiver->refresh();

        $this->assertEquals('898.50', $sender->balance);
        $this->assertEquals('600.00', $receiver->balance);
    }

    public function test_cannot_send_money_to_yourself()
    {
        $user = User::factory()->create(['balance' => 1000.00]);
        Sanctum::actingAs($user);

        $response = $this->postJson('/api/transactions', [
            'receiver_id' => $user->id,
            'amount' => 100.00,
        ]);

        $response->assertStatus(422)
            ->assertJson([
                'message' => 'Transaction failed',
            ]);
    }

    public function test_cannot_send_money_with_insufficient_balance()
    {
        $sender = User::factory()->create(['balance' => 50.00]);
        $receiver = User::factory()->create(['balance' => 500.00]);
        
        Sanctum::actingAs($sender);

        $response = $this->postJson('/api/transactions', [
            'receiver_id' => $receiver->id,
            'amount' => 100.00,
        ]);

        $response->assertStatus(422)
            ->assertJson([
                'message' => 'Transaction failed',
                'error' => 'Insufficient balance.',
            ]);
    }

    public function test_cannot_send_negative_amount()
    {
        $sender = User::factory()->create(['balance' => 1000.00]);
        $receiver = User::factory()->create(['balance' => 500.00]);
        
        Sanctum::actingAs($sender);

        $response = $this->postJson('/api/transactions', [
            'receiver_id' => $receiver->id,
            'amount' => -100.00,
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['amount']);
    }

    public function test_cannot_send_zero_amount()
    {
        $sender = User::factory()->create(['balance' => 1000.00]);
        $receiver = User::factory()->create(['balance' => 500.00]);
        
        Sanctum::actingAs($sender);

        $response = $this->postJson('/api/transactions', [
            'receiver_id' => $receiver->id,
            'amount' => 0,
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['amount']);
    }

    public function test_cannot_send_to_nonexistent_user()
    {
        $sender = User::factory()->create(['balance' => 1000.00]);
        Sanctum::actingAs($sender);

        $response = $this->postJson('/api/transactions', [
            'receiver_id' => 99999,
            'amount' => 100.00,
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['receiver_id']);
    }

    public function test_transaction_creates_correct_commission()
    {
        $sender = User::factory()->create(['balance' => 2000.00]);
        $receiver = User::factory()->create(['balance' => 500.00]);
        
        Sanctum::actingAs($sender);

        $response = $this->postJson('/api/transactions', [
            'receiver_id' => $receiver->id,
            'amount' => 1000.00,
        ]);

        $response->assertStatus(201);

        $this->assertDatabaseHas('transactions', [
            'sender_id' => $sender->id,
            'receiver_id' => $receiver->id,
            'amount' => '1000.00',
            'commission_fee' => '15.00',
        ]);
    }

    public function test_transaction_history_includes_sent_and_received()
    {
        $user = User::factory()->create(['balance' => 1000.00]);
        $user2 = User::factory()->create(['balance' => 1000.00]);
        $user3 = User::factory()->create(['balance' => 1000.00]);

        Transaction::factory()->create([
            'sender_id' => $user->id,
            'receiver_id' => $user2->id,
            'amount' => 100,
            'commission_fee' => 1.5,
        ]);

        Transaction::factory()->create([
            'sender_id' => $user3->id,
            'receiver_id' => $user->id,
            'amount' => 50,
            'commission_fee' => 0.75,
        ]);

        Sanctum::actingAs($user);

        $response = $this->getJson('/api/transactions');

        $response->assertStatus(200)
            ->assertJsonCount(2, 'transactions');
    }

    public function test_amount_must_not_exceed_maximum()
    {
        $sender = User::factory()->create(['balance' => 1000000.00]);
        $receiver = User::factory()->create(['balance' => 500.00]);
        
        Sanctum::actingAs($sender);

        $response = $this->postJson('/api/transactions', [
            'receiver_id' => $receiver->id,
            'amount' => 1000000.00,
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['amount']);
    }

    public function test_receiver_id_is_required()
    {
        $sender = User::factory()->create(['balance' => 1000.00]);
        Sanctum::actingAs($sender);

        $response = $this->postJson('/api/transactions', [
            'amount' => 100.00,
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['receiver_id']);
    }

    public function test_amount_is_required()
    {
        $sender = User::factory()->create(['balance' => 1000.00]);
        $receiver = User::factory()->create(['balance' => 500.00]);
        Sanctum::actingAs($sender);

        $response = $this->postJson('/api/transactions', [
            'receiver_id' => $receiver->id,
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['amount']);
    }
}

