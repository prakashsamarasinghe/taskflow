<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class ApiTaskCrudTest extends TestCase
{
    use DatabaseTransactions;

    public function test_user_can_create_api_task(): void
    {
        $user = User::factory()->create();

        $project = $user->projects()->create([
            'name' => 'Task Test Project',
            'status' => 'active',
        ]);

        Sanctum::actingAs($user);

        $response = $this->postJson(
            "/api/projects/{$project->id}/tasks",
            [
                'title' => 'API Test Task',
                'description' => 'Created through API',
                'priority' => 'high',
                'status' => 'pending',
            ]
        );

        $response->assertCreated()
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.title', 'API Test Task');

        $this->assertDatabaseHas('tasks', [
            'project_id' => $project->id,
            'title' => 'API Test Task',
            'priority' => 'high',
        ]);
    }

    public function test_user_can_update_api_task(): void
    {
        $user = User::factory()->create();

        $project = $user->projects()->create([
            'name' => 'Task Test Project',
            'status' => 'active',
        ]);

        $task = $project->tasks()->create([
            'title' => 'Old Task',
            'priority' => 'medium',
            'status' => 'pending',
        ]);

        Sanctum::actingAs($user);

        $response = $this->putJson(
            "/api/projects/{$project->id}/tasks/{$task->id}",
            [
                'title' => 'Updated Task',
                'priority' => 'high',
                'status' => 'completed',
            ]
        );

        $response->assertOk()
            ->assertJsonPath('data.title', 'Updated Task')
            ->assertJsonPath('data.status', 'completed');

        $this->assertDatabaseHas('tasks', [
            'id' => $task->id,
            'title' => 'Updated Task',
            'status' => 'completed',
        ]);
    }

    public function test_user_can_delete_api_task(): void
    {
        $user = User::factory()->create();

        $project = $user->projects()->create([
            'name' => 'Task Test Project',
            'status' => 'active',
        ]);

        $task = $project->tasks()->create([
            'title' => 'Delete Task',
            'priority' => 'medium',
            'status' => 'pending',
        ]);

        Sanctum::actingAs($user);

        $response = $this->deleteJson(
            "/api/projects/{$project->id}/tasks/{$task->id}"
        );

        $response->assertOk()
            ->assertJsonPath('success', true);

        $this->assertDatabaseMissing('tasks', [
            'id' => $task->id,
        ]);
    }
}