<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Cache;

class TaskController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $cacheKey = 'tasks_' . auth()->id() . '_' . md5(json_encode($request->all()));
        
        $tasks = Cache::remember($cacheKey, 300, function () use ($request) {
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

            return $query->paginate($request->get('per_page', 15));
        });

        return response()->json($tasks);
    }

    public function show(Task $task): JsonResponse
    {
        $this->authorize('view', $task);

        $task->load(['team', 'creator', 'assignee', 'users', 'comments.user', 'attachments']);

        return response()->json($task);
    }

    public function store(Request $request): JsonResponse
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

        // Clear cache
        Cache::forget('tasks_' . auth()->id() . '_*');

        event(new \App\Events\TaskCreated($task));

        return response()->json($task->load(['team', 'creator', 'assignee']), 201);
    }

    public function update(Request $request, Task $task): JsonResponse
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

        $changes = array_intersect_key($validated, $task->getOriginal());
        $task->update($validated);

        // Clear cache
        Cache::forget('tasks_' . auth()->id() . '_*');

        if (!empty($changes)) {
            event(new \App\Events\TaskUpdated($task, $changes));
        }

        if ($request->has('assigned_to') && $request->assigned_to !== $task->getOriginal('assigned_to')) {
            event(new \App\Events\TaskAssigned($task, $task->assignee));
        }

        if ($task->status === 'completed' && $task->getOriginal('status') !== 'completed') {
            event(new \App\Events\TaskCompleted($task));
        }

        return response()->json($task->load(['team', 'creator', 'assignee']));
    }

    public function destroy(Task $task): JsonResponse
    {
        $this->authorize('delete', $task);

        $task->delete();

        Cache::forget('tasks_' . auth()->id() . '_*');

        return response()->json(['message' => 'Task deleted successfully'], 200);
    }

    public function assign(Request $request, Task $task): JsonResponse
    {
        $this->authorize('assign', $task);

        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
        ]);

        $task->update(['assigned_to' => $validated['user_id']]);

        event(new \App\Events\TaskAssigned($task, $task->assignee));

        return response()->json($task->load('assignee'));
    }

    public function complete(Task $task): JsonResponse
    {
        $this->authorize('complete', $task);

        $task->markAsCompleted();

        event(new \App\Events\TaskCompleted($task));

        return response()->json($task);
    }
}

