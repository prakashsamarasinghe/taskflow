<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class ApiCrudTest extends TestCase
{
    use DatabaseTransactions;

    public function test_user_can_create_api_project(): void
    {
        $user = User::factory()->create();

        Sanctum::actingAs($user);

        $response = $this->postJson('/api/projects', [
            'name' => 'API Test Project',
            'description' => 'Created through API',
            'status' => 'active',
        ]);

        $response->assertCreated()
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.name', 'API Test Project');

        $this->assertDatabaseHas('projects', [
            'user_id' => $user->id,
            'name' => 'API Test Project',
        ]);
    }

    public function test_user_can_update_api_project(): void
    {
        $user = User::factory()->create();

        $project = $user->projects()->create([
            'name' => 'Old Project',
            'status' => 'active',
        ]);

        Sanctum::actingAs($user);

        $response = $this->putJson('/api/projects/' . $project->id, [
            'name' => 'Updated Project',
            'status' => 'completed',
        ]);

        $response->assertOk()
            ->assertJsonPath('data.name', 'Updated Project');

        $this->assertDatabaseHas('projects', [
            'id' => $project->id,
            'name' => 'Updated Project',
            'status' => 'completed',
        ]);
    }

    public function test_user_can_delete_api_project(): void
    {
        $user = User::factory()->create();

        $project = $user->projects()->create([
            'name' => 'Delete Project',
            'status' => 'active',
        ]);

        Sanctum::actingAs($user);

        $response = $this->deleteJson('/api/projects/' . $project->id);

        $response->assertOk()
            ->assertJsonPath('success', true);

        $this->assertDatabaseMissing('projects', [
            'id' => $project->id,
        ]);
    }
}