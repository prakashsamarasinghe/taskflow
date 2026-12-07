<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class ApiProjectOwnershipTest extends TestCase
{
    use DatabaseTransactions;

    public function test_unauthenticated_user_cannot_access_api_projects(): void
    {
        $response = $this->getJson('/api/projects');

        $response->assertUnauthorized();
    }

    public function test_user_can_only_see_own_api_projects(): void
    {
        $userA = User::factory()->create();
        $userB = User::factory()->create();

        $userA->projects()->create([
            'name' => 'User A Project',
            'status' => 'active',
        ]);

        $userB->projects()->create([
            'name' => 'User B Project',
            'status' => 'active',
        ]);

        Sanctum::actingAs($userA);

        $response = $this->getJson('/api/projects');

        $response->assertOk()
            ->assertJsonFragment(['name' => 'User A Project'])
            ->assertJsonMissing(['name' => 'User B Project']);
    }

    public function test_user_cannot_update_another_users_api_project(): void
    {
        $userA = User::factory()->create();
        $userB = User::factory()->create();

        $project = $userB->projects()->create([
            'name' => 'Private Project',
            'status' => 'active',
        ]);

        Sanctum::actingAs($userA);

        $response = $this->putJson('/api/projects/' . $project->id, [
            'name' => 'Hacked Project',
            'status' => 'active',
        ]);

        $response->assertNotFound();

        $this->assertDatabaseHas('projects', [
            'id' => $project->id,
            'name' => 'Private Project',
        ]);
    }

    public function test_user_cannot_delete_another_users_api_project(): void
    {
        $userA = User::factory()->create();
        $userB = User::factory()->create();

        $project = $userB->projects()->create([
            'name' => 'Private Project',
            'status' => 'active',
        ]);

        Sanctum::actingAs($userA);

        $response = $this->deleteJson('/api/projects/' . $project->id);

        $response->assertNotFound();

        $this->assertDatabaseHas('projects', [
            'id' => $project->id,
        ]);
    }
}
