@extends('layouts.app')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6">
                <div class="flex justify-between items-start mb-6">
                    <div>
                        <h1 class="text-3xl font-bold">{{ $team->name }}</h1>
                        <p class="text-gray-500 mt-1">{{ $team->description ?: 'No description' }}</p>
                    </div>
                    <div class="flex space-x-2">
                        @can('update', $team)
                        <a href="{{ route('teams.edit', $team) }}" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">
                            Edit Team
                        </a>
                        @endcan
                    </div>
                </div>

                <!-- Team Members -->
                <div class="mb-8">
                    <h2 class="text-xl font-bold mb-4">Team Members</h2>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-4">
                        @foreach($team->users as $member)
                        <div class="border border-gray-200 rounded-lg p-4">
                            <div class="flex justify-between items-center">
                                <div>
                                    <p class="font-semibold">{{ $member->name }}</p>
                                    <p class="text-sm text-gray-500">{{ $member->email }}</p>
                                    <p class="text-xs text-gray-400 mt-1">Role: {{ ucfirst($member->pivot->role) }}</p>
                                </div>
                                @can('removeMember', $team)
                                    @if($member->id !== auth()->id())
                                    <form method="POST" action="{{ route('teams.remove-member', $team) }}">
                                        @csrf
                                        @method('DELETE')
                                        <input type="hidden" name="user_id" value="{{ $member->id }}">
                                        <button type="submit" class="text-red-600 hover:text-red-800 text-sm">Remove</button>
                                    </form>
                                    @endif
                                @endcan
                            </div>
                        </div>
                        @endforeach
                    </div>

                    @can('addMember', $team)
                    <form method="POST" action="{{ route('teams.add-member', $team) }}" class="flex gap-2">
                        @csrf
                        <select name="user_id" required class="border-gray-300 rounded-md flex-1">
                            <option value="">Select User</option>
                            @foreach($allUsers as $user)
                            <option value="{{ $user->id }}">{{ $user->name }} ({{ $user->email }})</option>
                            @endforeach
                        </select>
                        <select name="role" class="border-gray-300 rounded-md">
                            <option value="member">Member</option>
                            <option value="owner">Owner</option>
                        </select>
                        <button type="submit" class="bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700">
                            Add Member
                        </button>
                    </form>
                    @endcan
                </div>

                <!-- Team Tasks -->
                <div>
                    <h2 class="text-xl font-bold mb-4">Team Tasks</h2>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Task</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Assigned To</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Priority</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Due Date</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @forelse($team->tasks as $task)
                                <tr>
                                    <td class="px-6 py-4">
                                        <a href="{{ route('tasks.show', $task) }}" class="text-sm font-medium text-gray-900 hover:underline">
                                            {{ $task->title }}
                                        </a>
                                    </td>
                                    <td class="px-6 py-4 text-sm text-gray-500">
                                        {{ $task->assignee ? $task->assignee->name : '-' }}
                                    </td>
                                    <td class="px-6 py-4">
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                                            @if($task->status === 'completed') bg-green-100 text-green-800
                                            @elseif($task->status === 'in_progress') bg-blue-100 text-blue-800
                                            @else bg-yellow-100 text-yellow-800
                                            @endif">
                                            {{ ucfirst(str_replace('_', ' ', $task->status)) }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 text-sm text-gray-500">{{ ucfirst($task->priority) }}</td>
                                    <td class="px-6 py-4 text-sm text-gray-500">
                                        {{ $task->due_date ? $task->due_date->format('M d, Y') : '-' }}
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-4 text-center text-gray-500">No tasks found.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

