<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Team;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class TeamController extends Controller
{
    public function index(): JsonResponse
    {
        $teams = Team::with(['creator', 'users'])
            ->whereHas('users', function ($query) {
                $query->where('user_id', auth()->id());
            })
            ->orWhere('created_by', auth()->id())
            ->get();

        return response()->json($teams);
    }

    public function show(Team $team): JsonResponse
    {
        $this->authorize('view', $team);

        $team->load(['creator', 'users', 'tasks.assignee', 'tasks.creator']);

        return response()->json($team);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $validated['created_by'] = auth()->id();

        $team = Team::create($validated);
        $team->users()->attach(auth()->id(), ['role' => 'owner']);

        return response()->json($team->load(['creator', 'users']), 201);
    }

    public function update(Request $request, Team $team): JsonResponse
    {
        $this->authorize('update', $team);

        $validated = $request->validate([
            'name' => 'sometimes|string|max:255',
            'description' => 'nullable|string',
        ]);

        $team->update($validated);

        return response()->json($team->load(['creator', 'users']));
    }

    public function destroy(Team $team): JsonResponse
    {
        $this->authorize('delete', $team);

        $team->delete();

        return response()->json(['message' => 'Team deleted successfully'], 200);
    }

    public function addMember(Request $request, Team $team): JsonResponse
    {
        $this->authorize('addMember', $team);

        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'role' => 'sometimes|in:owner,member',
        ]);

        $team->users()->syncWithoutDetaching([
            $validated['user_id'] => ['role' => $validated['role'] ?? 'member']
        ]);

        return response()->json($team->load('users'));
    }

    public function removeMember(Request $request, Team $team): JsonResponse
    {
        $this->authorize('removeMember', $team);

        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
        ]);

        $team->users()->detach($validated['user_id']);

        return response()->json(['message' => 'Member removed successfully'], 200);
    }
}

