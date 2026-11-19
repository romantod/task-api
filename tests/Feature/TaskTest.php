<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TaskTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_create_task()
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)
            ->postJson('/api/tasks', [
                'title' => 'My first task',
                'priority' => 'high',
            ]);

        $response->assertStatus(201);
        $response->assertJsonStructure(['id', 'title', 'priority', 'status']);
        $this->assertDatabaseHas('tasks', ['title' => 'My first task']);
    }

    public function test_user_can_get_tasks()
    {
        $user = User::factory()->create();
        $user->tasks()->create(['title' => 'Test task']);

        $response = $this->actingAs($user)
            ->getJson('/api/tasks');

        $response->assertStatus(200);
        $response->assertJsonCount(1);
    }
}

