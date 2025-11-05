@extends('layouts.app')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6">
                <h1 class="text-3xl font-bold mb-6">Activity Log</h1>

                <!-- Filters -->
                <form method="GET" action="{{ route('activity.index') }}" class="mb-6 grid grid-cols-1 md:grid-cols-3 gap-4">
                    <select name="subject_type" class="border-gray-300 rounded-md">
                        <option value="">All Types</option>
                        <option value="App\Models\Task" {{ request('subject_type') === 'App\Models\Task' ? 'selected' : '' }}>Tasks</option>
                        <option value="App\Models\Team" {{ request('subject_type') === 'App\Models\Team' ? 'selected' : '' }}>Teams</option>
                    </select>
                    <input type="text" name="user_id" placeholder="User ID" value="{{ request('user_id') }}"
                        class="border-gray-300 rounded-md">
                    <button type="submit" class="bg-gray-600 text-white px-4 py-2 rounded-lg hover:bg-gray-700">Filter</button>
                </form>

                <!-- Activity Table -->
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Time</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">User</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Action</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Subject</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Changes</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse($activities as $activity)
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    {{ $activity->created_at->format('M d, Y H:i') }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    {{ $activity->causer ? $activity->causer->name : 'System' }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    {{ $activity->description }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    @if($activity->subject)
                                        {{ class_basename($activity->subject_type) }}: 
                                        @if($activity->subject_type === 'App\Models\Task')
                                            <a href="{{ route('tasks.show', $activity->subject) }}" class="text-indigo-600 hover:underline">
                                                {{ $activity->subject->title ?? 'N/A' }}
                                            </a>
                                        @else
                                            {{ $activity->subject->name ?? 'N/A' }}
                                        @endif
                                    @else
                                        N/A
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-500">
                                    @if($activity->properties && isset($activity->properties['changes']))
                                        <pre class="text-xs">{{ json_encode($activity->properties['changes'], JSON_PRETTY_PRINT) }}</pre>
                                    @else
                                        -
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="px-6 py-4 text-center text-gray-500">No activities found.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div class="mt-4">
                    {{ $activities->links() }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

