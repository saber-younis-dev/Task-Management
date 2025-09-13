<?php

namespace Tests\Unit;

use App\Models\Task;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use Carbon\Carbon;

class TaskBusinessLogicTest extends TestCase
{
    use RefreshDatabase;

    // TDD Principle: Test business rules before implementing them

    // Test: Task status transitions follow business rules
    public function test_task_status_transitions_follow_business_logic()
    {
        $task = Task::factory()->create(['status' => 'Pending']);

        // Pending -> In Progress (valid)
        $task->update(['status' => 'In Progress']);
        $this->assertEquals('In Progress', $task->status);

        // In Progress -> Completed (valid)
        $task->update(['status' => 'Completed']);
        $this->assertEquals('Completed', $task->status);

        // Note: In a real TDD scenario, you would first write these tests,
        // then implement the actual validation logic in the model
    }

    // Test: Task assignment validation
    public function test_task_cannot_be_assigned_to_non_existent_user()
    {
        $this->expectException(\Illuminate\Database\QueryException::class);

        Task::factory()->create(['assigned_to' => 99999]); // Non-existent user ID
    }

    // Test: Task search functionality
    public function test_tasks_can_be_searched_by_title()
    {
        Task::factory()->create(['title' => 'Important Database Task']);
        Task::factory()->create(['title' => 'Frontend UI Update']);
        Task::factory()->create(['title' => 'Database Migration']);

        // Test search scope (implement after writing test in TDD)
        $databaseTasks = Task::search('Database')->get();

        $this->assertCount(2, $databaseTasks);
        $this->assertTrue($databaseTasks->pluck('title')->contains('Important Database Task'));
        $this->assertTrue($databaseTasks->pluck('title')->contains('Database Migration'));
    }

    // Test: User workload calculation
    public function test_user_workload_calculation()
    {
        $user = User::factory()->create();

        // Create tasks with different statuses
        Task::factory()->count(3)->create([
            'assigned_to' => $user->id,
            'status' => 'Pending'
        ]);

        Task::factory()->count(2)->create([
            'assigned_to' => $user->id,
            'status' => 'In Progress'
        ]);

        Task::factory()->count(1)->create([
            'assigned_to' => $user->id,
            'status' => 'Completed'
        ]);

        // Test methods that would calculate workload
        $this->assertEquals(5, $user->getActiveTaskCount()); // Pending + In Progress
        $this->assertEquals(6, $user->getTotalTaskCount());
        $this->assertEquals(1, $user->getCompletedTaskCount());
    }

    // Test: Task delegation functionality
    public function test_task_can_be_delegated_to_another_user()
    {
        $originalAssignee = User::factory()->create();
        $newAssignee = User::factory()->create();
        $creator = User::factory()->create();

        $task = Task::factory()->create([
            'assigned_to' => $originalAssignee->id,
            'created_by' => $creator->id,
            'status' => 'In Progress'
        ]);

        // Test delegation method (implement after writing test)
        $task->delegateTo($newAssignee);

        $this->assertEquals($newAssignee->id, $task->fresh()->assigned_to);
        // Could also test that delegation history is recorded
    }

    // Test: Bulk task operations
    public function test_multiple_tasks_can_be_bulk_updated()
    {
        $user = User::factory()->create();
        $tasks = Task::factory()->count(5)->create([
            'assigned_to' => $user->id,
            'status' => 'Pending'
        ]);

        $taskIds = $tasks->pluck('id')->toArray();

        // Test bulk status update
        Task::whereIn('id', $taskIds)->update(['status' => 'In Progress']);

        $updatedTasks = Task::whereIn('id', $taskIds)->get();

        $updatedTasks->each(function ($task) {
            $this->assertEquals('In Progress', $task->status);
        });
    }
}
