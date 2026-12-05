<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Project;
use App\Models\Task;

class DashboardController extends Controller
{
    public function index()
    {
        $userId = auth()->id();

        // Project statistics
        $totalProjects = Project::where('user_id', $userId)->count();

        // Task statistics (only tasks belonging to user's projects)
        $tasks = Task::whereHas('project', function ($query) use ($userId) {
            $query->where('user_id', $userId);
        });

        $totalTasks = (clone $tasks)->count();

        $pendingTasks = (clone $tasks)
            ->where('status', 'pending')
            ->count();

        $inProgressTasks = (clone $tasks)
            ->where('status', 'in_progress')
            ->count();

        $completedTasks = (clone $tasks)
            ->where('status', 'completed')
            ->count();

        // Recent tasks
        $recentTasks = (clone $tasks)
            ->with('project')
            ->latest()
            ->take(5)
            ->get();

        return view('dashboard', compact(
            'totalProjects',
            'totalTasks',
            'pendingTasks',
            'inProgressTasks',
            'completedTasks',
            'recentTasks'
        ));
    }
}