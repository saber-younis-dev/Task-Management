<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;
use Inertia\Inertia;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        $stats = [
            'total_tasks' => $user->assignedTasks()->count(),
            'pending_tasks' => $user->assignedTasks()->where('status', 'Pending')->count(),
            'in_progress_tasks' => $user->assignedTasks()->where('status', 'In Progress')->count(),
            'completed_tasks' => $user->assignedTasks()->where('status', 'Completed')->count(),
        ];

        $recent_tasks = $user->assignedTasks()
            ->with('creator')
            ->latest()
            ->limit(5)
            ->get();

        return Inertia::render('dashboard', [
            'stats' => $stats,
            'recent_tasks' => $recent_tasks
        ]);
    }
}
