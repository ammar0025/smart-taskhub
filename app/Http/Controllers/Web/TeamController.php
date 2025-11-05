<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Team;
use App\Models\User;
use Illuminate\Http\Request;

class TeamController extends Controller
{
    public function index()
    {
        $teams = Team::with(['creator', 'users'])
            ->whereHas('users', function ($query) {
                $query->where('user_id', auth()->id());
            })
            ->orWhere('created_by', auth()->id())
            ->get();

        return view('teams.index', compact('teams'));
    }

    public function create()
    {
        return view('teams.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $validated['created_by'] = auth()->id();

        $team = Team::create($validated);
        $team->users()->attach(auth()->id(), ['role' => 'owner']);

        return redirect()->route('teams.show', $team)
            ->with('success', 'Team created successfully.');
    }

    public function show(Team $team)
    {
        $this->authorize('view', $team);

        $team->load(['creator', 'users', 'tasks.assignee', 'tasks.creator']);
        $allUsers = User::where('id', '!=', auth()->id())->get();

        return view('teams.show', compact('team', 'allUsers'));
    }

    public function edit(Team $team)
    {
        $this->authorize('update', $team);

        return view('teams.edit', compact('team'));
    }

    public function update(Request $request, Team $team)
    {
        $this->authorize('update', $team);

        $validated = $request->validate([
            'name' => 'sometimes|string|max:255',
            'description' => 'nullable|string',
        ]);

        $team->update($validated);

        return redirect()->route('teams.show', $team)
            ->with('success', 'Team updated successfully.');
    }

    public function destroy(Team $team)
    {
        $this->authorize('delete', $team);

        $team->delete();

        return redirect()->route('teams.index')
            ->with('success', 'Team deleted successfully.');
    }

    public function addMember(Request $request, Team $team)
    {
        $this->authorize('addMember', $team);

        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'role' => 'sometimes|in:owner,member',
        ]);

        $team->users()->syncWithoutDetaching([
            $validated['user_id'] => ['role' => $validated['role'] ?? 'member']
        ]);

        return redirect()->back()->with('success', 'Member added successfully.');
    }

    public function removeMember(Request $request, Team $team)
    {
        $this->authorize('removeMember', $team);

        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
        ]);

        $team->users()->detach($validated['user_id']);

        return redirect()->back()->with('success', 'Member removed successfully.');
    }
}

