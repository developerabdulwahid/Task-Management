<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TaskController extends Controller
{
    public function index(Request $request)
    {
        $projectId = $request->query('project_id');
        $projects = Project::orderBy('name')->get();

        $tasksQuery = Task::query()->orderBy('priority', 'asc');
        if ($projectId) {
            $tasksQuery->where('project_id', $projectId);
        }
        $tasks = $tasksQuery->get();

        return view('tasks.index', compact('tasks', 'projects', 'projectId'));
    }

    public function create()
    {
        $projects = Project::orderBy('name')->get();
        return view('tasks.create', compact('projects'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'project_id' => 'nullable|exists:projects,id'
        ]);

        // assign next priority (end of list)
        $max = Task::when($data['project_id'] ?? null, function ($q, $projectId) {
            return $q->where('project_id', $projectId);
        })->max('priority');

        $data['priority'] = is_null($max) ? 1 : $max + 1;

        Task::create($data);

        return redirect()->route('tasks.index')->with('success', 'Task created.');
    }

    public function edit(Task $task)
    {
        $projects = Project::orderBy('name')->get();
        return view('tasks.edit', compact('task', 'projects'));
    }

    public function update(Request $request, Task $task)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'project_id' => 'nullable|exists:projects,id'
        ]);

        $task->update($data);

        return redirect()->route('tasks.index')->with('success', 'Task updated.');
    }

    public function destroy(Task $task)
    {
        $task->delete();
        return redirect()->route('tasks.index')->with('success', 'Task deleted.');
    }

    /**
     * Reorder endpoint expects JSON: { order: [ taskIdTop, taskIdNext, ... ] }
     * It will set priority = index+1 for each task.
     */
    public function reorder(Request $request)
    {
        $order = $request->input('order'); // array of task IDs in new order

        if (!is_array($order)) {
            return response()->json(['status' => 'error']);
        }

        // update priority based on new order
        foreach ($order as $index => $id) {
            Task::where('id', $id)->update(['priority' => $index + 1]);
        }

        return response()->json(['status' => 'ok']);
    }
}
