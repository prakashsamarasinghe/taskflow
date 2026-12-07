<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class ApiTaskValidationTest extends TestCase
{
    use DatabaseTransactions;

    public function test_task_creation_requires_title(): void
    {
        $user = User::factory()->create();

        $project = $user->projects()->create([
            'name' => 'Test Project',
            'status' => 'active',
        ]);

        Sanctum::actingAs($user);

        $response = $this->postJson(
            "/api/projects/{$project->id}/tasks",
            [
                'priority' => 'medium',
            ]
        );

        $response->assertUnprocessable()
            ->assertJsonValidationErrors(['title']);
    }

    public function test_task_creation_rejects_invalid_priority(): void
    {
        $user = User::factory()->create();

        $project = $user->projects()->create([
            'name' => 'Test Project',
            'status' => 'active',
        ]);

        Sanctum::actingAs($user);

        $response = $this->postJson(
            "/api/projects/{$project->id}/tasks",
            [
                'title' => 'Test Task',
                'priority' => 'urgent',
            ]
        );

        $response->assertUnprocessable()
            ->assertJsonValidationErrors(['priority']);
    }

    public function test_task_creation_rejects_invalid_status(): void
    {
        $user = User::factory()->create();

        $project = $user->projects()->create([
            'name' => 'Test Project',
            'status' => 'active',
        ]);

        Sanctum::actingAs($user);

        $response = $this->postJson(
            "/api/projects/{$project->id}/tasks",
            [
                'title' => 'Test Task',
                'priority' => 'medium',
                'status' => 'invalid',
            ]
        );

        $response->assertUnprocessable()
            ->assertJsonValidationErrors(['status']);
    }

    public function test_task_creation_defaults_status_to_pending(): void
    {
        $user = User::factory()->create();

        $project = $user->projects()->create([
            'name' => 'Test Project',
            'status' => 'active',
        ]);

        Sanctum::actingAs($user);

        $response = $this->postJson(
            "/api/projects/{$project->id}/tasks",
            [
                'title' => 'Test Task',
                'priority' => 'medium',
            ]
        );

        $response->assertCreated()
            ->assertJsonPath('data.status', 'pending');
    }
}