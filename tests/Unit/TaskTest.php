<?php

namespace Tests\Unit;

use App\Models\Task;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TaskTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        // This method runs before each test, following TDD setup principles
    }

    // Test: Task creation and basic attributes
    public function test_task_can_be_created_with_required_attributes()
    {
        $creator = User::factory()->create();
        $assignee = User::factory()->create();

        $taskData = [
            'title' => 'Test Task',
            'description' => 'This is a test task description',
            'status' => 'Pending',
            'assigned_to' => $assignee->id,
            'created_by' => $creator->id,
        ];

        $task = Task::create($taskData);

        $this->assertDatabaseHas('tasks', $taskData);
        $this->assertEquals('Test Task', $task->title);
        $this->assertEquals('This is a test task description', $task->description);
        $this->assertEquals('Pending', $task->status);
    }

    // Test: Task validation - title is required
    public function test_task_requires_title()
    {
        $this->expectException(\Illuminate\Database\QueryException::class);

        Task::create([
            'description' => 'Task without title',
            'status' => 'Pending',
        ]);
    }

    // Test: Task status validation
    public function test_task_status_can_be_updated()
    {
        $task = Task::factory()->create(['status' => 'Pending']);

        $task->update(['status' => 'In Progress']);

        $this->assertEquals('In Progress', $task->fresh()->status);

        $task->update(['status' => 'Completed']);

        $this->assertEquals('Completed', $task->fresh()->status);
    }

    // Test: Task relationships - belongs to assigned user
    public function test_task_belongs_to_assigned_user()
    {
        $user = User::factory()->create();
        $task = Task::factory()->create(['assigned_to' => $user->id]);

        $this->assertInstanceOf(User::class, $task->assignedUser);
        $this->assertEquals($user->id, $task->assignedUser->id);
        $this->assertEquals($user->name, $task->assignedUser->name);
    }

    // Test: Task relationships - belongs to creator
    public function test_task_belongs_to_creator()
    {
        $user = User::factory()->create();
        $task = Task::factory()->create(['created_by' => $user->id]);

        $this->assertInstanceOf(User::class, $task->creator);
        $this->assertEquals($user->id, $task->creator->id);
        $this->assertEquals($user->name, $task->creator->name);
    }

    // Test: Task scopes - assigned to specific user
    public function test_task_scope_assigned_to_filters_correctly()
    {
        $user1 = User::factory()->create();
        $user2 = User::factory()->create();

        Task::factory()->count(3)->create(['assigned_to' => $user1->id]);
        Task::factory()->count(2)->create(['assigned_to' => $user2->id]);

        $user1Tasks = Task::assignedTo($user1->id)->get();
        $user2Tasks = Task::assignedTo($user2->id)->get();

        $this->assertCount(3, $user1Tasks);
        $this->assertCount(2, $user2Tasks);

        // Ensure all returned tasks belong to the correct user
        $user1Tasks->each(function ($task) use ($user1) {
            $this->assertEquals($user1->id, $task->assigned_to);
        });
    }

    // Test: Task scopes - filter by status
    public function test_task_scope_by_status_filters_correctly()
    {
        Task::factory()->count(2)->create(['status' => 'Pending']);
        Task::factory()->count(3)->create(['status' => 'In Progress']);
        Task::factory()->count(1)->create(['status' => 'Completed']);

        $pendingTasks = Task::byStatus('Pending')->get();
        $inProgressTasks = Task::byStatus('In Progress')->get();
        $completedTasks = Task::byStatus('Completed')->get();

        $this->assertCount(2, $pendingTasks);
        $this->assertCount(3, $inProgressTasks);
        $this->assertCount(1, $completedTasks);

        // Ensure all tasks have the correct status
        $pendingTasks->each(function ($task) {
            $this->assertEquals('Pending', $task->status);
        });
    }

    // Test: Task can be assigned to different user
    public function test_task_can_be_reassigned_to_different_user()
    {
        $originalAssignee = User::factory()->create();
        $newAssignee = User::factory()->create();

        $task = Task::factory()->create(['assigned_to' => $originalAssignee->id]);

        $this->assertEquals($originalAssignee->id, $task->assigned_to);

        $task->update(['assigned_to' => $newAssignee->id]);

        $this->assertEquals($newAssignee->id, $task->fresh()->assigned_to);
        $this->assertEquals($newAssignee->name, $task->fresh()->assignedUser->name);
    }

    // Test: Multiple tasks can have the same creator
    public function test_creator_can_create_multiple_tasks()
    {
        $creator = User::factory()->create();
        $assignee = User::factory()->create();

        $tasks = Task::factory()->count(5)->create([
            'created_by' => $creator->id,
            'assigned_to' => $assignee->id,
        ]);

        $creatorTasks = Task::where('created_by', $creator->id)->get();

        $this->assertCount(5, $creatorTasks);

        $creatorTasks->each(function ($task) use ($creator) {
            $this->assertEquals($creator->id, $task->created_by);
            $this->assertEquals($creator->name, $task->creator->name);
        });
    }
}
