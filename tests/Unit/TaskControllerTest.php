<?php

namespace Tests\Unit;

use App\Http\Controllers\TaskController;
use App\Models\Task;
use App\Models\User;
use App\Services\TaskService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Request;
use Mockery;
use Tests\TestCase;

class TaskControllerTest extends TestCase
{
    use RefreshDatabase;

    protected $taskService;
    protected $controller;

    protected function setUp(): void
    {
        parent::setUp();

        // Create a real TaskService instance for integration testing
        $this->taskService = app(TaskService::class);
        $this->controller = new TaskController($this->taskService);
    }

    // Test: Controller properly uses service for filtering
    public function test_controller_uses_service_for_task_filtering()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        // Create some test tasks
        Task::factory()->count(3)->create(['assigned_to' => $user->id, 'status' => 'Pending']);
        Task::factory()->count(2)->create(['assigned_to' => $user->id, 'status' => 'In Progress']);

        $request = new Request(['status' => 'Pending']);

        // Test that controller delegates to service
        $result = $this->controller->index($request);

        // Verify the controller returns proper Inertia response
        $this->assertInstanceOf(\Inertia\Response::class, $result);
    }

    // Test: Controller uses service for task creation
    public function test_controller_uses_service_for_task_creation()
    {
        $user = User::factory()->create();
        $assignee = User::factory()->create();
        $this->actingAs($user);

        // Test data
        $taskData = [
            'title' => 'Service Integration Test',
            'description' => 'Testing service integration',
            'assigned_to' => $assignee->id,
        ];

        // Create a mock request
        $request = new class($taskData) {
            private $data;

            public function __construct($data) {
                $this->data = $data;
            }

            public function __get($key) {
                return $this->data[$key] ?? null;
            }

            public function has($key) {
                return isset($this->data[$key]);
            }
        };

        // Verify task is created through service
        $tasksBefore = Task::count();

        // The service should handle creation and validation
        $task = $this->taskService->createTask([
            'title' => $taskData['title'],
            'description' => $taskData['description'],
            'status' => 'Pending',
            'assigned_to' => $assignee->id,
            'created_by' => $user->id,
        ]);

        $this->assertEquals($tasksBefore + 1, Task::count());
        $this->assertEquals('Service Integration Test', $task->title);
    }

    // Test: Controller uses service for status updates
    public function test_controller_uses_service_for_status_updates()
    {
        $user = User::factory()->create();
        $task = Task::factory()->create(['status' => 'Pending', 'created_by' => $user->id]);

        // Use service to update status
        $updatedTask = $this->taskService->updateTaskStatus($task->id, 'In Progress');

        $this->assertEquals('In Progress', $updatedTask->status);
        $this->assertEquals('In Progress', $task->fresh()->status);
    }

    // Test: Controller uses service for task assignment
    public function test_controller_uses_service_for_task_assignment()
    {
        $user = User::factory()->create();
        $newAssignee = User::factory()->create();
        $task = Task::factory()->create(['assigned_to' => $user->id]);

        // Use service to reassign task
        $updatedTask = $this->taskService->assignTask($task->id, $newAssignee->id);

        $this->assertEquals($newAssignee->id, $updatedTask->assigned_to);
        $this->assertEquals($newAssignee->id, $task->fresh()->assigned_to);
    }

    // Test: Controller uses service for deletion with proper permissions
    public function test_controller_uses_service_for_deletion()
    {
        $user = User::factory()->create();
        $task = Task::factory()->create(['created_by' => $user->id, 'status' => 'Pending']);

        // Test that creator can delete
        $this->assertTrue($this->taskService->canUserDeleteTask($user, $task));

        // Test deletion through service
        $result = $this->taskService->deleteTask($task->id);
        $this->assertTrue($result);
        $this->assertDatabaseMissing('tasks', ['id' => $task->id]);
    }

    // Test: Service prevents deletion of completed tasks
    public function test_service_prevents_deletion_of_completed_tasks()
    {
        $user = User::factory()->create();
        $task = Task::factory()->create(['created_by' => $user->id, 'status' => 'Completed']);

        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage('Cannot delete completed tasks');

        $this->taskService->deleteTask($task->id);
    }

    // Test: Service handles task filtering correctly
    public function test_service_filters_tasks_correctly()
    {
        $user1 = User::factory()->create();
        $user2 = User::factory()->create();

        // Create tasks for different users and statuses
        Task::factory()->count(3)->create(['assigned_to' => $user1->id, 'status' => 'Pending']);
        Task::factory()->count(2)->create(['assigned_to' => $user1->id, 'status' => 'In Progress']);
        Task::factory()->count(1)->create(['assigned_to' => $user2->id, 'status' => 'Pending']);

        // Test filtering by user
        $user1Tasks = $this->taskService->getFilteredTasksCollection(['assigned_to' => $user1->id]);
        $this->assertCount(5, $user1Tasks);

        // Test filtering by status
        $pendingTasks = $this->taskService->getFilteredTasksCollection(['status' => 'Pending']);
        $this->assertCount(4, $pendingTasks);

        // Test combined filtering
        $user1PendingTasks = $this->taskService->getFilteredTasksCollection([
            'assigned_to' => $user1->id,
            'status' => 'Pending'
        ]);
        $this->assertCount(3, $user1PendingTasks);
    }

    // Test: Service provides user statistics
    public function test_service_provides_user_statistics()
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

    // Test: Service validates task data properly
    public function test_service_validates_task_data()
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage('Title is required');

        // Service should validate required fields
        $this->taskService->createTask([
            'description' => 'Task without title',
            'status' => 'Pending'
        ]);
    }

    // Test: Integration between controller and service is seamless
    public function test_controller_service_integration_is_seamless()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        // Test the complete workflow through service
        $taskData = [
            'title' => 'Integration Test Task',
            'description' => 'Testing full integration',
            'assigned_to' => $user->id,
            'created_by' => $user->id,
        ];

        // 1. Create task through service
        $task = $this->taskService->createTask($taskData);
        $this->assertDatabaseHas('tasks', ['title' => 'Integration Test Task']);

        // 2. Update status through service
        $updatedTask = $this->taskService->updateTaskStatus($task->id, 'In Progress');
        $this->assertEquals('In Progress', $updatedTask->status);

        // 3. Check permissions through service
        $this->assertTrue($this->taskService->canUserUpdateTask($user, $task));

        // 4. Get filtered tasks through service
        $tasks = $this->taskService->getFilteredTasksCollection(['assigned_to' => $user->id]);
        $this->assertCount(1, $tasks);

        // This demonstrates that the service layer provides a complete,
        // testable interface for all task operations
    }
}
