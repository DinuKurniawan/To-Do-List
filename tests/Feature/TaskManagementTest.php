<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Task;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TaskManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_shows_only_authenticated_user_tasks(): void
    {
        $userA = User::factory()->create();
        $userB = User::factory()->create();

        Task::factory()->create(['user_id' => $userA->id, 'title' => 'Tugas User A']);
        Task::factory()->create(['user_id' => $userB->id, 'title' => 'Tugas User B']);

        $response = $this->actingAs($userA)->get(route('dashboard'));

        $response->assertOk();
        $response->assertSee('Tugas User A');
        $response->assertDontSee('Tugas User B');
    }

    public function test_user_cannot_toggle_other_users_task(): void
    {
        $userA = User::factory()->create();
        $userB = User::factory()->create();
        $otherTask = Task::factory()->create(['user_id' => $userB->id]);

        $this->actingAs($userA)
            ->patch(route('tasks.toggle', $otherTask))
            ->assertForbidden();
    }

    public function test_task_can_be_soft_deleted_and_restored(): void
    {
        $user = User::factory()->create();
        $task = Task::factory()->create(['user_id' => $user->id]);

        $this->actingAs($user)
            ->delete(route('tasks.destroy', $task))
            ->assertRedirect(route('dashboard'));

        $this->assertSoftDeleted('tasks', ['id' => $task->id]);

        $this->actingAs($user)
            ->patch(route('tasks.restore', $task->id))
            ->assertRedirect(route('dashboard'));

        $this->assertDatabaseHas('tasks', [
            'id' => $task->id,
            'deleted_at' => null,
        ]);
    }

    public function test_user_cannot_assign_task_to_other_users_category(): void
    {
        $userA = User::factory()->create();
        $userB = User::factory()->create();
        $categoryB = Category::factory()->create(['user_id' => $userB->id]);

        $this->actingAs($userA)
            ->post(route('tasks.store'), [
                'title' => 'Task invalid category',
                'description' => 'desc',
                'priority' => 'high',
                'category_id' => $categoryB->id,
                'due_date' => now()->addDay()->toDateString(),
            ])
            ->assertForbidden();
    }
}
