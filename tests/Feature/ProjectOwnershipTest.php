<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Project;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class ProjectOwnershipTest extends TestCase
{
    use DatabaseTransactions;

    public function test_user_can_only_see_own_projects(): void
    {
        $userA = User::factory()->create();
        $userB = User::factory()->create();

        $projectA = $userA->projects()->create([
            'name' => 'User A Project',
            'status' => 'active',
        ]);

        $projectB = $userB->projects()->create([
            'name' => 'User B Project',
            'status' => 'active',
        ]);

        $response = $this->actingAs($userA)->get(route('projects.index'));

        $response->assertOk();
        $response->assertSee('User A Project');
        $response->assertDontSee('User B Project');
    }

    public function test_user_cannot_access_another_users_project(): void
    {
        $userA = User::factory()->create();
        $userB = User::factory()->create();

        $project = $userB->projects()->create([
            'name' => 'Private Project',
            'status' => 'active',
        ]);

        $this->actingAs($userA);

        $this->get(route('projects.show', $project))
            ->assertNotFound();

        $this->get(route('projects.edit', $project))
            ->assertNotFound();

        $this->put(route('projects.update', $project), [
            'name' => 'Hacked Project',
            'status' => 'active',
        ])->assertNotFound();

        $this->delete(route('projects.destroy', $project))
            ->assertNotFound();
    }
}