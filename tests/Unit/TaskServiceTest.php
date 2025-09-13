<?php

namespace Tests\Unit;

use App\Models\Task;
use App\Models\User;
use App\Services\TaskService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TaskServiceTest extends TestCase
{
    use RefreshDatabase;

    protected TaskService $taskService;

    protected function setUp(): void
    {
        parent::setUp();
        // Initialize service for testing - TDD principle of setup
        $this->taskService = new TaskService();
    }

    // Test: Service can create task with validation
    public function test_service_creates_task_with_proper_validation()
    {
        $creator = User::factory()->create();
        $assignee = User::factory()->create();

        $taskData = [
            'title' => 'Service Created Task',
            'description' => 'Task created through service layer',
            'assigned_to' => $assignee->id,
            'created_by' => $creator->id,
            'status' => 'Pending'
        ];

        $task = $this->taskService->createTask($taskData);

        $this->assertInstanceOf(Task::class, $task);
        $this->assertEquals('Service Created Task', $task->title);
        $this->assertEquals('Pending', $task->status);
        $this->assertDatabaseHas('tasks', ['title' => 'Service Created Task']);
    }

    // Test: Service validates required fields
    public function test_service_validates_required_fields()
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage('Title is required');

        $this->taskService->createTask([
            'description' => 'Task without title',
            'status' => 'Pending'
        ]);
    }

    // Test: Service can update task status with business logic
    public function test_service_updates_task_status_with_validation()
    {
        $task = Task::factory()->create(['status' => 'Pending']);

        $updatedTask = $this->taskService->updateTaskStatus($task->id, 'In Progress');

        $this->assertEquals('In Progress', $updatedTask->status);

        // Test invalid status transition
        $this->expectException(\InvalidArgumentException::class);
        $this->taskService->updateTaskStatus($task->id, 'Invalid Status');
    }

    // Test: Service can assign task to user
    public function test_service_can_assign_task_to_user()
    {
        $task = Task::factory()->create();
        $user = User::factory()->create();

        $assignedTask = $this->taskService->assignTask($task->id, $user->id);

        $this->assertEquals($user->id, $assignedTask->assigned_to);
        $this->assertEquals($user->name, $assignedTask->assignedUser->name);
    }

    // Test: Service can get user's task statistics
    public function test_service_calculates_user_task_statistics()
    {
        $user = User::factory()->create();

        // Create tasks with different statuses
        Task::factory()->count(2)->create(['assigned_to' => $user->id, 'status' => 'Pending']);
        Task::factory()->count(3)->create(['assigned_to' => $user->id, 'status' => 'In Progress']);
        Task::factory()->count(1)->create(['assigned_to' => $user->id, 'status' => 'Completed']);

        $stats = $this->taskService->getUserTaskStatistics($user->id);

        $this->assertEquals(6, $stats['total']);
        $this->assertEquals(2, $stats['pending']);
        $this->assertEquals(3, $stats['in_progress']);
        $this->assertEquals(1, $stats['completed']);
        $this->assertEquals(17, $stats['completion_rate']); // 1/6 * 100, rounded
    }

    // Test: Service can filter tasks
    public function test_service_can_filter_tasks()
    {
        $user1 = User::factory()->create();
        $user2 = User::factory()->create();

        Task::factory()->count(3)->create(['assigned_to' => $user1->id, 'status' => 'Pending']);
        Task::factory()->count(2)->create(['assigned_to' => $user2->id, 'status' => 'In Progress']);

        // Filter by assigned user
        $user1Tasks = $this->taskService->getFilteredTasks(['assigned_to' => $user1->id]);
        $this->assertCount(3, $user1Tasks);

        // Filter by status
        $pendingTasks = $this->taskService->getFilteredTasks(['status' => 'Pending']);
        $this->assertCount(3, $pendingTasks);

        // Combined filters
        $user1PendingTasks = $this->taskService->getFilteredTasks([
            'assigned_to' => $user1->id,
            'status' => 'Pending'
        ]);
        $this->assertCount(3, $user1PendingTasks);
    }

    // Test: Service handles bulk operations
    public function test_service_handles_bulk_task_operations()
    {
        $tasks = Task::factory()->count(5)->create(['status' => 'Pending']);
        $taskIds = $tasks->pluck('id')->toArray();

        $result = $this->taskService->bulkUpdateStatus($taskIds, 'In Progress');

        $this->assertEquals(5, $result);

        // Verify all tasks were updated
        $updatedTasks = Task::whereIn('id', $taskIds)->get();
        $updatedTasks->each(function ($task) {
            $this->assertEquals('In Progress', $task->status);
        });
    }

    // Test: Service handles task deletion with business rules
    public function test_service_handles_task_deletion_with_validation()
    {
        $task = Task::factory()->create(['status' => 'Pending']);

        $result = $this->taskService->deleteTask($task->id);

        $this->assertTrue($result);
        $this->assertDatabaseMissing('tasks', ['id' => $task->id]);
    }

    // Test: Service prevents deletion of completed tasks (business rule)
    public function test_service_prevents_deletion_of_completed_tasks()
    {
        $task = Task::factory()->create(['status' => 'Completed']);

        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage('Cannot delete completed tasks');

        $this->taskService->deleteTask($task->id);
    }

    // Test: Service can search tasks
    public function test_service_can_search_tasks()
    {
        Task::factory()->create(['title' => 'Frontend Development']);
        Task::factory()->create(['title' => 'Backend API']);
        Task::factory()->create(['title' => 'Database Migration']);
        Task::factory()->create(['title' => 'Frontend Testing']);

        $results = $this->taskService->searchTasks('Frontend');

        $this->assertCount(2, $results);
        $this->assertTrue($results->pluck('title')->contains('Frontend Development'));
        $this->assertTrue($results->pluck('title')->contains('Frontend Testing'));
    }

    // Test: Service handles error cases gracefully
    public function test_service_handles_non_existent_task()
    {
        $this->expectException(\Illuminate\Database\Eloquent\ModelNotFoundException::class);

        $this->taskService->updateTaskStatus(99999, 'In Progress');
    }

    // Test: Service validates user permissions (if implemented)
    public function test_service_validates_user_permissions()
    {
        $creator = User::factory()->create(['role' => 'user']);
        $admin = User::factory()->create(['role' => 'admin']);
        $task = Task::factory()->create(['created_by' => $creator->id]);

        // Regular user can update their own tasks
        $this->assertTrue($this->taskService->canUserUpdateTask($creator, $task));

        // Admin can update any task
        $this->assertTrue($this->taskService->canUserUpdateTask($admin, $task));

        // Other users cannot update tasks they don't own
        $otherUser = User::factory()->create(['role' => 'user']);
        $this->assertFalse($this->taskService->canUserUpdateTask($otherUser, $task));
    }
}
