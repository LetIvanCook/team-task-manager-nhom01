<?php

namespace Tests\Feature;

use App\Models\Task;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TaskApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_get_tasks(): void
    {
        $response = $this->getJson('/api/tasks');
        $response->assertStatus(200);
    }

    public function test_can_create_task(): void
    {
        $response = $this->postJson('/api/tasks', [
            'title' => 'Test Laravel API',
            'description' => 'Testing task creation',
            'assignee' => 'student01',
            'status' => 'todo',
        ]);

        $response->assertCreated();
        $this->assertDatabaseHas('tasks', [
            'title' => 'Test Laravel API',
        ]);
    }

    public function test_task_title_is_required(): void
    {
        $response = $this->postJson('/api/tasks', [
            'description' => 'Missing title',
        ]);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['title']);
    }

    public function test_returns_404_when_task_not_found(): void
    {
        $response = $this->getJson('/api/tasks/99999');
        $response->assertStatus(404);
    }

    public function test_can_update_task_status(): void
    {
        $task = Task::create([
            'title' => 'Update me',
            'status' => 'todo',
        ]);

        $response = $this->putJson("/api/tasks/{$task->id}", [
            'status' => 'in_progress',
        ]);

        $response->assertStatus(200)
            ->assertJsonFragment(['status' => 'in_progress']);

        $this->assertDatabaseHas('tasks', [
            'id' => $task->id,
            'status' => 'in_progress',
        ]);
    }

    public function test_can_delete_task(): void
    {
        $task = Task::create([
            'title' => 'Delete me',
            'status' => 'todo',
        ]);

        $response = $this->deleteJson("/api/tasks/{$task->id}");

        $response->assertNoContent();
        $this->assertDatabaseMissing('tasks', [
            'id' => $task->id,
        ]);
    }

    public function test_task_status_must_be_valid(): void
    {
        $response = $this->postJson('/api/tasks', [
            'title' => 'Invalid status task',
            'status' => 'done_wrong',
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['status']);
    }
}