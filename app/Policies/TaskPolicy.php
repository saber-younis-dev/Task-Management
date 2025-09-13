<?php

namespace App\Policies;

use App\Models\Task;
use App\Models\User;

class TaskPolicy
{
    public function view(User $user, Task $task)
    {
        return $user->id === $task->assigned_to || $user->id === $task->created_by || $user->isAdmin();
    }

    public function update(User $user, Task $task)
    {
        return $user->id === $task->assigned_to || $user->id === $task->created_by || $user->isAdmin();
    }

    public function delete(User $user, Task $task)
    {
        return $user->id === $task->created_by || $user->isAdmin();
    }
}
