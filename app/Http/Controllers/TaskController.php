<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    // Get all tasks (hỗ trợ lọc theo status và assignee)
    public function index(Request $request)
    {
        $query = Task::query();

        if ($request->filled('status')) {
            $query->where('status', $request->query('status'));
        }

        if ($request->filled('assignee')) {
            $query->where('assignee', $request->query('assignee'));
        }

        return response()->json(
            $query->orderByDesc('id')->get()
        );
    }

    // Create a task
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'assignee' => 'nullable|string|max:255',
            'status' => 'sometimes|required|in:todo,in_progress,completed',
            'due_date' => 'nullable|date'
        ]);

        $task = Task::create($validated);

        return response()->json($task, 201);
    }

    // Get task details
    public function show(string $id)
    {
        $task = Task::findOrFail($id);
        return response()->json($task);
    }

    // Update a task
    public function update(Request $request, string $id)
    {
        $task = Task::findOrFail($id);

        $validated = $request->validate([
            'title' => 'sometimes|required|string|max:255',
            'description' => 'sometimes|nullable|string',
            'assignee' => 'sometimes|nullable|string|max:255',
            'status' => 'sometimes|required|in:todo,in_progress,completed',
            'due_date' => 'sometimes|nullable|date'
        ]);

        $task->update($validated);

        return response()->json($task);
    }

    // Delete a task
    public function destroy(string $id)
    {
        $task = Task::findOrFail($id);
        $task->delete();

        return response()->noContent();
    }
}