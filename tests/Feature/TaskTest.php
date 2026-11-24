<?php

namespace Tests\Feature;

use App\Models\Tag;
use App\Models\Task;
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
        $response->assertJsonStructure(['data' => ['id', 'title', 'priority', 'status']]);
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

    public function test_user_can_update_task() {
        $user = User::factory()->create();
        $task = $user->tasks()->create(['title' => 'Old title']);

        $response = $this->actingAs($user)->
            putJson('/api/tasks/' . $task->id, [
                'title' => 'Updated title',
            ]);

        $response->assertStatus(200);
        $this->assertDatabaseHas('tasks', ['id' => $task->id, 'title' => 'Updated title']);
    }

    public function test_user_can_delete_task() {
        $user = User::factory()->create();
        $task = $user->tasks()->create(['title' => 'Test task']);
        $response = $this->actingAs($user)->deleteJson('/api/tasks/' . $task->id);
        $response->assertStatus(204);
        $this->assertDatabaseMissing('tasks', ['id' => $task->id]);
    }

    public function test_task_resource_returns_correct_structure() {
        $user = User::factory()->create(['name' => 'John Doe']);
        $task = $user->tasks()->create(['title' => 'Test Task']);

        $response = $this->actingAs($user)
            ->getJson('/api/tasks/' . $task->id);

        $response->assertStatus(200);
        $response->assertJsonStructure([
            'data' => [
                'id',
                'title',
                'description',
                'status',
                'priority',
                'author',
                'created',
            ]
        ]);
        $response->assertJson([
            'data' => [
                'title' => 'Test Task',
                'author' => 'John Doe',
            ]
        ]);
    }

    public function test_user_cannot_delete_other_user_task() {
        $user1 = User::factory()->create();
        $user2 = User::factory()->create();

        $task = $user1->tasks()->create(['title' => 'Task by User1']);

        $response = $this->actingAs($user2)->deleteJson('/api/tasks/' . $task->id);
        $response->assertStatus(403);
    }   
}

