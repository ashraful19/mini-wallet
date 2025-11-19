<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;

class UserSearchApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_unauthenticated_user_cannot_search()
    {
        $response = $this->getJson('/api/users/search?query=test');

        $response->assertStatus(401);
    }

    public function test_can_search_users_by_name()
    {
        User::factory()->create(['name' => 'John Doe', 'email' => 'john@example.com']);
        User::factory()->create(['name' => 'Jane Smith', 'email' => 'jane@example.com']);
        
        $authenticatedUser = User::factory()->create();
        Sanctum::actingAs($authenticatedUser);

        $response = $this->getJson('/api/users/search?query=John');

        $response->assertStatus(200)
            ->assertJsonCount(1)
            ->assertJsonFragment(['name' => 'John Doe']);
    }

    public function test_can_search_users_by_email()
    {
        User::factory()->create(['name' => 'John Doe', 'email' => 'john@example.com']);
        User::factory()->create(['name' => 'Jane Smith', 'email' => 'jane@example.com']);
        
        $authenticatedUser = User::factory()->create();
        Sanctum::actingAs($authenticatedUser);

        $response = $this->getJson('/api/users/search?query=jane@example.com');

        $response->assertStatus(200)
            ->assertJsonCount(1)
            ->assertJsonFragment(['email' => 'jane@example.com']);
    }

    public function test_can_search_users_by_id()
    {
        $user = User::factory()->create(['name' => 'John Doe']);
        
        $authenticatedUser = User::factory()->create();
        Sanctum::actingAs($authenticatedUser);

        $response = $this->getJson("/api/users/search?query={$user->id}");

        $response->assertStatus(200)
            ->assertJsonCount(1)
            ->assertJsonFragment(['id' => $user->id]);
    }

    public function test_search_excludes_authenticated_user()
    {
        $authenticatedUser = User::factory()->create(['name' => 'John Doe']);
        User::factory()->create(['name' => 'Jane Smith']);
        
        Sanctum::actingAs($authenticatedUser);

        $response = $this->getJson('/api/users/search?query=Doe');

        $response->assertStatus(200)
            ->assertJsonMissing(['id' => $authenticatedUser->id]);
    }

    public function test_search_returns_empty_array_for_no_results()
    {
        $authenticatedUser = User::factory()->create();
        Sanctum::actingAs($authenticatedUser);

        $response = $this->getJson('/api/users/search?query=nonexistent');

        $response->assertStatus(200)
            ->assertJsonCount(0);
    }

    public function test_search_is_case_insensitive()
    {
        User::factory()->create(['name' => 'John Doe', 'email' => 'john@example.com']);
        
        $authenticatedUser = User::factory()->create();
        Sanctum::actingAs($authenticatedUser);

        $response = $this->getJson('/api/users/search?query=JOHN');

        $response->assertStatus(200)
            ->assertJsonCount(1)
            ->assertJsonFragment(['name' => 'John Doe']);
    }

    public function test_search_limits_results_to_ten()
    {
        User::factory()->count(15)->create(['name' => 'Test User']);
        
        $authenticatedUser = User::factory()->create();
        Sanctum::actingAs($authenticatedUser);

        $response = $this->getJson('/api/users/search?query=Test');

        $response->assertStatus(200)
            ->assertJsonCount(10);
    }

    public function test_search_returns_correct_user_structure()
    {
        User::factory()->create(['name' => 'John Doe', 'email' => 'john@example.com']);
        
        $authenticatedUser = User::factory()->create();
        Sanctum::actingAs($authenticatedUser);

        $response = $this->getJson('/api/users/search?query=John');

        $response->assertStatus(200)
            ->assertJsonStructure([
                '*' => ['id', 'name', 'email']
            ]);
    }
}

