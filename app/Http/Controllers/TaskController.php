<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\User;
use App\Services\TaskService;
use Illuminate\Http\Request;
use App\Http\Requests\TaskRequest;
use App\Notifications\TaskAssignedNotification;
use Inertia\Inertia;

class TaskController extends Controller
{
    protected TaskService $taskService;

    public function __construct(TaskService $taskService)
    {
        $this->taskService = $taskService;
    }

    public function index(Request $request)
    {
        // Use service to get filtered tasks
        $filters = $request->only(['status', 'assigned_to']);
        $filters['assigned_to'] = $filters['assigned_to'] ?? auth()->id(); // Default to current user's tasks

        $tasks = $this->taskService->getFilteredTasks($filters);
        $users = User::all();

        return Inertia::render('Tasks/Index', [
            'tasks' => $tasks,
            'users' => $users,
            'filters' => $request->only(['status', 'assigned_to'])
        ]);
    }

    public function create()
    {
        $users = User::all();
        return Inertia::render('Tasks/Create', [
            'users' => $users
        ]);
    }

    public function store(TaskRequest $request)
    {
        // Use service to create task with validation
        $taskData = [
            'title' => $request->title,
            'description' => $request->description,
            'status' => $request->status ?? 'Pending',
            'assigned_to' => $request->assigned_to,
            'created_by' => auth()->id(),
        ];

        $task = $this->taskService->createTask($taskData);

        // Send notification to assigned user
        $assignedUser = User::find($request->assigned_to);
        $assignedUser->notify(new TaskAssignedNotification($task));

        return redirect()->route('tasks.index')->with('success', 'Task created successfully!');
    }

    public function show(Task $task)
    {
        // Use service to check permissions
        if (!$this->taskService->canUserUpdateTask(auth()->user(), $task)) {
            abort(403);
        }

        $task->load(['assignedUser', 'creator']);
        return Inertia::render('Tasks/Show', [
            'task' => $task
        ]);
    }

    public function edit(Task $task)
    {
        // Use service to check permissions
        if (!$this->taskService->canUserUpdateTask(auth()->user(), $task)) {
            abort(403);
        }

        $task->load(['assignedUser', 'creator']);
        $users = User::all();
        return Inertia::render('Tasks/Edit', [
            'task' => $task,
            'users' => $users
        ]);
    }

    public function update(TaskRequest $request, Task $task)
    {
        \Log::info('Task update request received', [
            'task_id' => $task->id,
            'user_id' => auth()->id(),
            'request_data' => $request->all(),
        ]);

        // Use service to check permissions
        if (!$this->taskService->canUserUpdateTask(auth()->user(), $task)) {
            \Log::warning('User not authorized to update task', [
                'task_id' => $task->id,
                'user_id' => auth()->id(),
            ]);
            abort(403);
        }

        $oldAssignedTo = $task->assigned_to;

        // Handle status updates through service
        if ($request->has('status') && $request->status !== $task->status) {
            $task = $this->taskService->updateTaskStatus($task->id, $request->status);
        }

        // Handle assignment changes through service
        if ($request->has('assigned_to') && $request->assigned_to !== $task->assigned_to) {
            $task = $this->taskService->assignTask($task->id, $request->assigned_to);
        }

        // Update other fields directly (or create service methods for these too)
        $updateData = [];
        if ($request->has('title') && $request->title !== $task->title) {
            $updateData['title'] = $request->title;
        }
        if ($request->has('description') && $request->description !== $task->description) {
            $updateData['description'] = $request->description;
        }

        if (!empty($updateData)) {
            $task->update($updateData);
        }

        \Log::info('Task updated successfully', [
            'task_id' => $task->id,
            'new_status' => $task->fresh()->status,
        ]);

        // Send notification if assignment changed
        if ($oldAssignedTo !== $task->assigned_to) {
            $assignedUser = User::find($task->assigned_to);
            $assignedUser->notify(new TaskAssignedNotification($task));
        }

        return redirect()->route('tasks.index')->with('success', 'Task updated successfully!');
    }

    public function destroy(Task $task)
    {
        // Use enhanced service method for better permission checking
        if (!$this->taskService->canUserDeleteTask(auth()->user(), $task)) {
            abort(403, 'You can only delete tasks you created');
        }

        try {
            $this->taskService->deleteTask($task->id);
            return redirect()->route('tasks.index')->with('success', 'Task deleted successfully!');
        } catch (\InvalidArgumentException $e) {
            return redirect()->route('tasks.index')->with('error', $e->getMessage());
        }
    }

    // API Methods for React components
    public function apiIndex(Request $request)
    {
        // Use service for API filtering - returns collection for better API performance
        $filters = $request->only(['status', 'assigned_to']);
        $filters['assigned_to'] = $filters['assigned_to'] ?? auth()->id();

        $tasks = $this->taskService->getFilteredTasksCollection($filters);

        return response()->json([
            'data' => $tasks,
            'message' => 'Tasks retrieved successfully'
        ]);
    }

    public function apiStore(TaskRequest $request)
    {
        // Use service for API task creation
        $taskData = [
            'title' => $request->title,
            'description' => $request->description,
            'status' => $request->status ?? 'Pending',
            'assigned_to' => $request->assigned_to,
            'created_by' => auth()->id(),
        ];

        $task = $this->taskService->createTask($taskData);

        // Send notification to assigned user
        $assignedUser = User::find($request->assigned_to);
        $assignedUser->notify(new TaskAssignedNotification($task));

        return response()->json($task->load(['assignedUser', 'creator']), 201);
    }

    public function apiUpdate(Request $request, Task $task)
    {
        // Use service for permission checking
        if (!$this->taskService->canUserUpdateTask(auth()->user(), $task)) {
            abort(403);
        }

        $oldAssignedTo = $task->assigned_to;

        // Use service methods for updates
        if ($request->has('status')) {
            $task = $this->taskService->updateTaskStatus($task->id, $request->status);
        }

        if ($request->has('assigned_to')) {
            $task = $this->taskService->assignTask($task->id, $request->assigned_to);
        }

        // Update other fields
        $updateData = $request->only(['title', 'description']);
        if (!empty($updateData)) {
            $task->update($updateData);
        }

        // Send notification if assignment changed
        if ($oldAssignedTo !== $task->assigned_to) {
            $assignedUser = User::find($task->assigned_to);
            $assignedUser->notify(new TaskAssignedNotification($task));
        }

        return response()->json($task->load(['assignedUser', 'creator']));
    }

    public function apiDestroy(Task $task)
    {
        // Use service for permission checking and deletion
        if (!$this->taskService->canUserUpdateTask(auth()->user(), $task)) {
            abort(403);
        }

        try {
            $this->taskService->deleteTask($task->id);
            return response()->json(['message' => 'Task deleted successfully']);
        } catch (\InvalidArgumentException $e) {
            return response()->json(['error' => $e->getMessage()], 400);
        }
    }
}
