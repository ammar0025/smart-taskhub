<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Task;
use App\Models\Team;
use App\Events\TaskCreated;
use App\Events\TaskAssigned;
use App\Events\TaskUpdated;
use App\Events\TaskCompleted;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class TaskController extends Controller
{
    public function index(Request $request)
    {
        $query = Task::with(['team', 'creator', 'assignee', 'users'])
            ->forUser(auth()->id());

        // Filters
        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        if ($request->has('priority')) {
            $query->where('priority', $request->priority);
        }

        if ($request->has('team_id')) {
            $query->where('team_id', $request->team_id);
        }

        if ($request->has('overdue')) {
            $query->overdue();
        }

        if ($request->has('due_today')) {
            $query->dueToday();
        }

        // Sorting
        $sortBy = $request->get('sort_by', 'created_at');
        $sortOrder = $request->get('sort_order', 'desc');
        $query->orderBy($sortBy, $sortOrder);

        $tasks = $query->paginate(15);
        $teams = Team::whereHas('users', function ($q) {
            $q->where('user_id', auth()->id());
        })->get();

        return view('tasks.index', compact('tasks', 'teams'));
    }

    public function create()
    {
        $teams = Team::whereHas('users', function ($q) {
            $q->where('user_id', auth()->id());
        })->get();

        return view('tasks.create', compact('teams'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'priority' => 'required|in:low,medium,high,urgent',
            'due_date' => 'nullable|date',
            'team_id' => 'required|exists:teams,id',
            'assigned_to' => 'nullable|exists:users,id',
        ]);

        $validated['created_by'] = auth()->id();
        $validated['status'] = 'pending';

        $task = Task::create($validated);

        Cache::forget('dashboard_stats_' . auth()->id());

        event(new TaskCreated($task));

        if ($task->assigned_to) {
            event(new TaskAssigned($task, $task->assignee));
        }

        return redirect()->route('tasks.show', $task)
            ->with('success', 'Task created successfully.');
    }

    public function show(Task $task)
    {
        $this->authorize('view', $task);

        $task->load(['team.users', 'creator', 'assignee', 'users', 'comments.user', 'attachments']);

        return view('tasks.show', compact('task'));
    }

    public function edit(Task $task)
    {
        $this->authorize('update', $task);

        $teams = Team::whereHas('users', function ($q) {
            $q->where('user_id', auth()->id());
        })->get();

        return view('tasks.edit', compact('task', 'teams'));
    }

    public function update(Request $request, Task $task)
    {
        $this->authorize('update', $task);

        $validated = $request->validate([
            'title' => 'sometimes|string|max:255',
            'description' => 'nullable|string',
            'status' => 'sometimes|in:pending,in_progress,completed,cancelled',
            'priority' => 'sometimes|in:low,medium,high,urgent',
            'due_date' => 'nullable|date',
            'assigned_to' => 'nullable|exists:users,id',
        ]);

        $originalAssignedTo = $task->assigned_to;
        $originalStatus = $task->status;

        $changes = array_intersect_key($validated, $task->getOriginal());
        $task->update($validated);

        Cache::forget('dashboard_stats_' . auth()->id());

        if (!empty($changes)) {
            event(new TaskUpdated($task, $changes));
        }

        if ($request->has('assigned_to') && $request->assigned_to !== $originalAssignedTo) {
            event(new TaskAssigned($task, $task->assignee));
        }

        if ($task->status === 'completed' && $originalStatus !== 'completed') {
            event(new TaskCompleted($task));
        }

        return redirect()->route('tasks.show', $task)
            ->with('success', 'Task updated successfully.');
    }

    public function destroy(Task $task)
    {
        $this->authorize('delete', $task);

        $task->delete();

        Cache::forget('dashboard_stats_' . auth()->id());

        return redirect()->route('tasks.index')
            ->with('success', 'Task deleted successfully.');
    }

    public function complete(Task $task)
    {
        $this->authorize('complete', $task);

        $task->markAsCompleted();

        Cache::forget('dashboard_stats_' . auth()->id());

        event(new TaskCompleted($task));

        return redirect()->back()->with('success', 'Task marked as completed.');
    }
}

