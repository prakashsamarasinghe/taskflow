<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Project;
use App\Models\User;
use App\Models\ActivityLog;

class ProjectController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $projects  = auth()->user()->projects()->latest()->paginate(10);
        return view('projects.index',compact('projects'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('projects.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $project = auth()->user()->projects()->create(
            $request->only(['name', 'description'])
        );

        $activityLog = ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'created',
            'description' => 'Created project: ' . $project->name,
        ]);

        $activityLog->subject()->associate($project);
        $activityLog->save();

        return redirect()->route('projects.index')
            ->with('success', 'Project created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Request $request, string $id)
    {
        $project = auth()->user()->projects()->findOrFail($id);

        $tasks = $project->tasks();

        if ($request->status) {
            $request->validate([
                'status' => 'in:pending,in_progress,completed',
            ]);

            $tasks->where('status', $request->status);
        }

        if ($request->priority) {
            $request->validate([
                'priority' => 'in:low,medium,high',
            ]);

            $tasks->where('priority', $request->priority);
        }

        if ($request->search) {
            $tasks->where('title', 'like', '%' . $request->search . '%');
        }

        $tasks = $tasks->orderByRaw("
                CASE priority
                    WHEN 'high' THEN 1
                    WHEN 'medium' THEN 2
                    WHEN 'low' THEN 3
                    ELSE 4
                END")->paginate(10)->withQueryString();
        $users = User::orderBy('name')->get();

        return view('projects.show', compact('project', 'tasks', 'users'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $project = auth()->user()->projects()->findOrFail($id);
        return view('projects.edit', compact('project'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $project = auth()->user()->projects()->findOrFail($id);

        $project->update($request->only(['name', 'description']));

        $activityLog = ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'updated',
            'description' => 'Updated project: ' . $project->name,
        ]);

        $activityLog->subject()->associate($project);
        $activityLog->save();

        return redirect()->route('projects.index')
            ->with('success', 'Project updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $project = auth()->user()->projects()->findOrFail($id);

        $activityLog = ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'deleted',
            'description' => 'Deleted project: ' . $project->name,
        ]);

        $activityLog->subject()->associate($project);
        $activityLog->save();

        $project->delete();

        return redirect()->route('projects.index')
            ->with('success', 'Project deleted successfully.');
    }
}
