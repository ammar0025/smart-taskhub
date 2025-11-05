@extends('layouts.app')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 text-gray-900">
                <h1 class="text-3xl font-bold mb-6">Dashboard</h1>

                <!-- Statistics Grid -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
                    <div class="bg-blue-50 p-6 rounded-lg">
                        <div class="text-sm font-medium text-blue-600">Total Tasks</div>
                        <div class="text-3xl font-bold text-blue-900">{{ $stats['total_tasks'] }}</div>
                    </div>
                    <div class="bg-yellow-50 p-6 rounded-lg">
                        <div class="text-sm font-medium text-yellow-600">Pending</div>
                        <div class="text-3xl font-bold text-yellow-900">{{ $stats['pending_tasks'] }}</div>
                    </div>
                    <div class="bg-green-50 p-6 rounded-lg">
                        <div class="text-sm font-medium text-green-600">Completed</div>
                        <div class="text-3xl font-bold text-green-900">{{ $stats['completed_tasks'] }}</div>
                    </div>
                    <div class="bg-red-50 p-6 rounded-lg">
                        <div class="text-sm font-medium text-red-600">Overdue</div>
                        <div class="text-3xl font-bold text-red-900">{{ $stats['overdue_tasks'] }}</div>
                    </div>
                </div>

                <!-- Additional Stats -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-8">
                    <div class="bg-white border border-gray-200 p-6 rounded-lg">
                        <div class="text-sm font-medium text-gray-600">In Progress</div>
                        <div class="text-2xl font-bold text-gray-900">{{ $stats['in_progress_tasks'] }}</div>
                    </div>
                    <div class="bg-white border border-gray-200 p-6 rounded-lg">
                        <div class="text-sm font-medium text-gray-600">High Priority</div>
                        <div class="text-2xl font-bold text-gray-900">{{ $stats['high_priority_tasks'] }}</div>
                    </div>
                    <div class="bg-white border border-gray-200 p-6 rounded-lg">
                        <div class="text-sm font-medium text-gray-600">Teams</div>
                        <div class="text-2xl font-bold text-gray-900">{{ $stats['total_teams'] }}</div>
                    </div>
                </div>

                <!-- Overdue Tasks -->
                @if($overdueTasks->count() > 0)
                <div class="mb-8">
                    <h2 class="text-xl font-bold mb-4 text-red-600">⚠️ Overdue Tasks</h2>
                    <div class="space-y-2">
                        @foreach($overdueTasks as $task)
                        <div class="bg-red-50 border-l-4 border-red-500 p-4">
                            <div class="flex justify-between items-center">
                                <div>
                                    <a href="{{ route('tasks.show', $task) }}" class="font-semibold text-red-900 hover:underline">
                                        {{ $task->title }}
                                    </a>
                                    <div class="text-sm text-red-700">
                                        Due: {{ $task->due_date->format('M d, Y') }} | Team: {{ $task->team->name }}
                                    </div>
                                </div>
                                <span class="px-2 py-1 text-xs font-semibold rounded-full bg-red-200 text-red-800">
                                    {{ ucfirst($task->priority) }}
                                </span>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif

                <!-- Recent Tasks -->
                <div>
                    <h2 class="text-xl font-bold mb-4">Recent Tasks</h2>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Task</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Team</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Priority</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Due Date</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @foreach($recentTasks as $task)
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <a href="{{ route('tasks.show', $task) }}" class="text-sm font-medium text-gray-900 hover:underline">
                                            {{ $task->title }}
                                        </a>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                        {{ $task->team->name }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                                            @if($task->status === 'completed') bg-green-100 text-green-800
                                            @elseif($task->status === 'in_progress') bg-blue-100 text-blue-800
                                            @else bg-yellow-100 text-yellow-800
                                            @endif">
                                            {{ ucfirst(str_replace('_', ' ', $task->status)) }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                        {{ ucfirst($task->priority) }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                        {{ $task->due_date ? $task->due_date->format('M d, Y') : '-' }}
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

