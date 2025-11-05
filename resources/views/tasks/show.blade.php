@extends('layouts.app')

@section('content')
<div class="py-12">
    <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6">
                <div class="flex justify-between items-start mb-6">
                    <div>
                        <h1 class="text-3xl font-bold">{{ $task->title }}</h1>
                        <p class="text-gray-500 mt-1">Team: {{ $task->team->name }}</p>
                    </div>
                    <div class="flex space-x-2">
                        <a href="{{ route('tasks.edit', $task) }}" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">
                            Edit
                        </a>
                        @if(!$task->isCompleted())
                        <form method="POST" action="{{ route('tasks.complete', $task) }}">
                            @csrf
                            <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700">
                                Mark Complete
                            </button>
                        </form>
                        @endif
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4 mb-6">
                    <div>
                        <span class="text-gray-600">Status:</span>
                        <span class="ml-2 px-2 py-1 text-xs font-semibold rounded-full 
                            @if($task->status === 'completed') bg-green-100 text-green-800
                            @elseif($task->status === 'in_progress') bg-blue-100 text-blue-800
                            @else bg-yellow-100 text-yellow-800
                            @endif">
                            {{ ucfirst(str_replace('_', ' ', $task->status)) }}
                        </span>
                    </div>
                    <div>
                        <span class="text-gray-600">Priority:</span>
                        <span class="ml-2 font-semibold">{{ ucfirst($task->priority) }}</span>
                    </div>
                    <div>
                        <span class="text-gray-600">Assigned To:</span>
                        <span class="ml-2">{{ $task->assignee ? $task->assignee->name : 'Unassigned' }}</span>
                    </div>
                    <div>
                        <span class="text-gray-600">Due Date:</span>
                        <span class="ml-2 {{ $task->isOverdue() ? 'text-red-600 font-semibold' : '' }}">
                            {{ $task->due_date ? $task->due_date->format('M d, Y') : 'No due date' }}
                        </span>
                    </div>
                </div>

                <div class="mb-6">
                    <h2 class="text-xl font-bold mb-2">Description</h2>
                    <p class="text-gray-700">{{ $task->description ?: 'No description provided.' }}</p>
                </div>

                <!-- Comments -->
                <div class="mb-6">
                    <h2 class="text-xl font-bold mb-4">Comments</h2>
                    <div class="space-y-4 mb-4">
                        @foreach($task->comments as $comment)
                        <div class="border-l-4 border-gray-200 pl-4">
                            <div class="flex justify-between items-start">
                                <div>
                                    <p class="font-semibold">{{ $comment->user->name }}</p>
                                    <p class="text-sm text-gray-500">{{ $comment->created_at->diffForHumans() }}</p>
                                    <p class="mt-2 text-gray-700">{{ $comment->body }}</p>
                                </div>
                                @if($comment->user_id === auth()->id())
                                <form method="POST" action="{{ route('comments.destroy', $comment) }}">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-800 text-sm">Delete</button>
                                </form>
                                @endif
                            </div>
                        </div>
                        @endforeach
                    </div>

                    <form method="POST" action="{{ route('comments.store', $task) }}">
                        @csrf
                        <textarea name="body" rows="3" required
                            class="w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                            placeholder="Add a comment..."></textarea>
                        <button type="submit" class="mt-2 bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700">
                            Add Comment
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

