<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class TaskOwnershipTest extends TestCase
{
    use DatabaseTransactions;

    public function test_user_cannot_access_another_users_task(): void
    {
        $userA = User::factory()->create();
        $userB = User::factory()->create();

        $project = $userB->projects()->create([
            'name' => 'User B Project',
            'status' => 'active',
        ]);

        $task = $project->tasks()->create([
            'title' => 'Private Task',
            'status' => 'pending',
            'priority' => 'medium',
        ]);

        $this->actingAs($userA);

        $this->get(route('projects.tasks.edit', [$project, $task]))
            ->assertNotFound();

        $this->put(route('projects.tasks.update', [$project, $task]), [
            'title' => 'Changed Task',
            'status' => 'completed',
            'priority' => 'high',
        ])->assertNotFound();

        $this->patch(route('projects.tasks.status', [$project, $task]), [
            'status' => 'completed',
        ])->assertNotFound();

        $this->delete(route('projects.tasks.destroy', [$project, $task]))
            ->assertNotFound();
    }

    public function test_user_cannot_access_task_from_another_project(): void
    {
        $user = User::factory()->create();

        $projectA = $user->projects()->create([
            'name' => 'Project A',
            'status' => 'active',
        ]);

        $projectB = $user->projects()->create([
            'name' => 'Project B',
            'status' => 'active',
        ]);

        $task = $projectB->tasks()->create([
            'title' => 'Project B Task',
            'status' => 'pending',
            'priority' => 'medium',
        ]);

        $this->actingAs($user);

        $this->get(route('projects.tasks.edit', [$projectA, $task]))
            ->assertNotFound();
    }
}
