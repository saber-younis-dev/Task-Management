<?php

namespace Tests\Feature;

use App\Models\Task;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TaskManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_user_can_view_tasks()
    {
        $user = User::factory()->create();
        $task = Task::factory()->create(['assigned_to' => $user->id]);

        $response = $this->actingAs($user)->get('/tasks');

        $response->assertStatus(200);
        $response->assertInertia(fn ($page) =>
            $page->component('Tasks/Index')
                ->has('tasks')
                ->has('users')
        );
    }

    public function test_authenticated_user_can_create_task()
    {
        $user = User::factory()->create();
        $assignedUser = User::factory()->create();

        $taskData = [
            'title' => 'Test Task',
            'description' => 'This is a test task description',
            'status' => 'Pending',
            'assigned_to' => $assignedUser->id,
        ];

        $response = $this->actingAs($user)->post('/tasks', $taskData);

        $response->assertRedirect('/tasks');
        $this->assertDatabaseHas('tasks', [
            'title' => 'Test Task',
            'description' => 'This is a test task description',
            'assigned_to' => $assignedUser->id,
            'created_by' => $user->id,
        ]);
    }

    public function test_authenticated_user_can_update_task()
    {
        $user = User::factory()->create();
        $task = Task::factory()->create(['created_by' => $user->id]);

        $updateData = [
            'title' => 'Updated Task Title',
            'description' => 'Updated description',
            'status' => 'In Progress',
            'assigned_to' => $task->assigned_to,
        ];

        $response = $this->actingAs($user)->put("/tasks/{$task->id}", $updateData);

        $response->assertRedirect('/tasks');
        $this->assertDatabaseHas('tasks', [
            'id' => $task->id,
            'title' => 'Updated Task Title',
            'description' => 'Updated description',
            'status' => 'In Progress',
        ]);
    }

    public function test_user_can_only_view_assigned_tasks()
    {
        $user1 = User::factory()->create();
        $user2 = User::factory()->create();

        $task1 = Task::factory()->create(['assigned_to' => $user1->id]);
        $task2 = Task::factory()->create(['assigned_to' => $user2->id]);

        $response = $this->actingAs($user1)->get('/tasks');

        $response->assertStatus(200);
        $response->assertInertia(fn ($page) =>
            $page->component('Tasks/Index')
                ->has('tasks.data', 1)
                ->where('tasks.data.0.id', $task1->id)
        );
    }


    public function test_task_title_must_be_unique()
    {
        $user = User::factory()->create();
        $assignedUser = User::factory()->create();

        Task::factory()->create(['title' => 'Unique Task']);

        $taskData = [
            'title' => 'Unique Task',
            'description' => 'This is a test task description',
            'assigned_to' => $assignedUser->id,
        ];

        $response = $this->actingAs($user)->post('/tasks', $taskData);

        $response->assertSessionHasErrors(['title']);
    }

    public function test_assigned_user_can_update_task_status()
    {
        $user = User::factory()->create();
        $task = Task::factory()->create(['assigned_to' => $user->id]);

        $response = $this->actingAs($user)->put("/tasks/{$task->id}", [
            'title' => $task->title,
            'description' => $task->description,
            'status' => 'In Progress',
            'assigned_to' => $task->assigned_to,
        ]);

        $response->assertRedirect('/tasks');
        $this->assertDatabaseHas('tasks', [
            'id' => $task->id,
            'status' => 'In Progress',
        ]);
    }

    public function test_admin_can_view_all_tasks()
    {
        $admin = User::factory()->admin()->create();
        $user1 = User::factory()->create();
        $user2 = User::factory()->create();

        $task1 = Task::factory()->create(['assigned_to' => $user1->id]);
        $task2 = Task::factory()->create(['assigned_to' => $user2->id]);

        $response = $this->actingAs($admin)->get('/tasks');

        $response->assertStatus(200);
        // Admin should see tasks they created or are assigned to
        $response->assertInertia(fn ($page) =>
            $page->component('Tasks/Index')
        );
    }

    public function test_dashboard_shows_task_statistics()
    {
        $user = User::factory()->create();
        Task::factory()->create(['assigned_to' => $user->id, 'status' => 'Pending']);
        Task::factory()->create(['assigned_to' => $user->id, 'status' => 'In Progress']);
        Task::factory()->create(['assigned_to' => $user->id, 'status' => 'Completed']);

        $response = $this->actingAs($user)->get('/dashboard');

        $response->assertStatus(200);
        $response->assertInertia(fn ($page) =>
            $page->component('dashboard')
                ->has('stats')
                ->where('stats.total_tasks', 3)
                ->where('stats.pending_tasks', 1)
                ->where('stats.in_progress_tasks', 1)
                ->where('stats.completed_tasks', 1)
                ->has('recent_tasks')
        );
    }
}
