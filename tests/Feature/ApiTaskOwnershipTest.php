<?php

namespace Tests\Feature;

use App\Models\User;
use Laravel\Sanctum\Sanctum;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class ApiTaskOwnershipTest extends TestCase
{
    use DatabaseTransactions;

    public function test_unauthenticated_user_cannot_access_api_tasks(): void
    {
        $response = $this->getJson('/api/projects/1/tasks');

        $response->assertUnauthorized();
    }

    public function test_user_cannot_access_another_users_api_tasks(): void
    {
        $userA = User::factory()->create();
        $userB = User::factory()->create();

        $project = $userB->projects()->create([
            'name' => 'User B Project',
            'status' => 'active',
        ]);

        Sanctum::actingAs($userA);

        $response = $this->getJson(
            "/api/projects/{$project->id}/tasks"
        );

        $response->assertNotFound();
    }

    public function test_user_cannot_update_another_users_api_task(): void
    {
        $userA = User::factory()->create();
        $userB = User::factory()->create();

        $project = $userB->projects()->create([
            'name' => 'User B Project',
            'status' => 'active',
        ]);

        $task = $project->tasks()->create([
            'title' => 'Private API Task',
            'status' => 'pending',
            'priority' => 'medium',
        ]);

        Sanctum::actingAs($userA);

        $response = $this->putJson(
            "/api/projects/{$project->id}/tasks/{$task->id}",
            [
                'title' => 'Changed Task',
                'status' => 'completed',
                'priority' => 'high',
            ]
        );

        $response->assertNotFound();
    }

    public function test_user_cannot_delete_another_users_api_task(): void
    {
        $userA = User::factory()->create();
        $userB = User::factory()->create();

        $project = $userB->projects()->create([
            'name' => 'User B Project',
            'status' => 'active',
        ]);

        $task = $project->tasks()->create([
            'title' => 'Private API Task',
            'status' => 'pending',
            'priority' => 'medium',
        ]);

        Sanctum::actingAs($userA);

        $response = $this->deleteJson(
            "/api/projects/{$project->id}/tasks/{$task->id}"
        );

        $response->assertNotFound();
    }
}
