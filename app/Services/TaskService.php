<?php

namespace App\Services;

use App\Models\Task;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Pagination\LengthAwarePaginator;
use InvalidArgumentException;

class TaskService
{
    /**
     * Create a new task with validation
     */
    public function createTask(array $data): Task
    {
        $this->validateTaskData($data);

        return Task::create($data);
    }

    /**
     * Update task status with business logic validation
     */
    public function updateTaskStatus(int $taskId, string $status): Task
    {
        $task = Task::findOrFail($taskId);

        $this->validateStatusTransition($status);

        $task->update(['status' => $status]);

        return $task->fresh();
    }

    /**
     * Assign task to a user
     */
    public function assignTask(int $taskId, int $userId): Task
    {
        $task = Task::findOrFail($taskId);
        $user = User::findOrFail($userId);

        $task->update(['assigned_to' => $userId]);

        return $task->fresh();
    }

    /**
     * Get user task statistics
     */
    public function getUserTaskStatistics(int $userId): array
    {
        $tasks = Task::where('assigned_to', $userId)->get();

        $total = $tasks->count();
        $pending = $tasks->where('status', 'Pending')->count();
        $inProgress = $tasks->where('status', 'In Progress')->count();
        $completed = $tasks->where('status', 'Completed')->count();

        $completionRate = $total > 0 ? round(($completed / $total) * 100) : 0;

        return [
            'total' => $total,
            'pending' => $pending,
            'in_progress' => $inProgress,
            'completed' => $completed,
            'completion_rate' => $completionRate,
        ];
    }

    /**
     * Get filtered tasks based on criteria with pagination support
     */
    public function getFilteredTasks(array $filters, int $perPage = 10): LengthAwarePaginator
    {
        $query = Task::query()->with(['assignedUser', 'creator']);

        if (isset($filters['assigned_to'])) {
            $query->where('assigned_to', $filters['assigned_to']);
        }

        if (isset($filters['status']) && $filters['status'] !== '') {
            $query->where('status', $filters['status']);
        }

        if (isset($filters['created_by'])) {
            $query->where('created_by', $filters['created_by']);
        }

        return $query->paginate($perPage);
    }

    /**
     * Get filtered tasks as collection (for API responses)
     */
    public function getFilteredTasksCollection(array $filters): Collection
    {
        $query = Task::query()->with(['assignedUser', 'creator']);

        if (isset($filters['assigned_to'])) {
            $query->where('assigned_to', $filters['assigned_to']);
        }

        if (isset($filters['status']) && $filters['status'] !== '') {
            $query->where('status', $filters['status']);
        }

        if (isset($filters['created_by'])) {
            $query->where('created_by', $filters['created_by']);
        }

        return $query->get();
    }

    /**
     * Bulk update task status
     */
    public function bulkUpdateStatus(array $taskIds, string $status): int
    {
        $this->validateStatusTransition($status);

        return Task::whereIn('id', $taskIds)->update(['status' => $status]);
    }

    /**
     * Delete a task with business rules
     */
    public function deleteTask(int $taskId): bool
    {
        $task = Task::findOrFail($taskId);

        if ($task->status === 'Completed') {
            throw new InvalidArgumentException('Cannot delete completed tasks');
        }

        return $task->delete();
    }

    /**
     * Search tasks by title or description
     */
    public function searchTasks(string $query): Collection
    {
        return Task::where('title', 'like', "%{$query}%")
                  ->orWhere('description', 'like', "%{$query}%")
                  ->with(['assignedUser', 'creator'])
                  ->get();
    }

    /**
     * Check if user can update a task
     */
    public function canUserUpdateTask(User $user, Task $task): bool
    {
        // Admin can update any task
        if ($user->isAdmin()) {
            return true;
        }

        // User can update tasks they created or are assigned to
        return $task->created_by === $user->id || $task->assigned_to === $user->id;
    }

    /**
     * Check if user can view a task
     */
    public function canUserViewTask(User $user, Task $task): bool
    {
        return $this->canUserUpdateTask($user, $task);
    }

    /**
     * Check if user can delete a task
     */
    public function canUserDeleteTask(User $user, Task $task): bool
    {
        // Only admin or task creator can delete
        return $user->isAdmin() || $task->created_by === $user->id;
    }

    /**
     * Get tasks for dashboard with statistics
     */
    public function getDashboardData(int $userId): array
    {
        $stats = $this->getUserTaskStatistics($userId);
        $recentTasks = Task::where('assigned_to', $userId)
                          ->with(['assignedUser', 'creator'])
                          ->orderBy('updated_at', 'desc')
                          ->limit(5)
                          ->get();

        return [
            'stats' => $stats,
            'recent_tasks' => $recentTasks
        ];
    }

    /**
     * Validate task data
     */
    private function validateTaskData(array $data): void
    {
        if (empty($data['title'])) {
            throw new InvalidArgumentException('Title is required');
        }

        if (isset($data['assigned_to']) && !User::find($data['assigned_to'])) {
            throw new InvalidArgumentException('Invalid assigned user');
        }

        if (isset($data['created_by']) && !User::find($data['created_by'])) {
            throw new InvalidArgumentException('Invalid creator user');
        }
    }

    /**
     * Validate status transition
     */
    private function validateStatusTransition(string $status): void
    {
        $validStatuses = ['Pending', 'In Progress', 'Completed'];

        if (!in_array($status, $validStatuses)) {
            throw new InvalidArgumentException('Invalid status');
        }
    }
}
