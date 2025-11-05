@extends('layouts.app')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6">
                <div class="flex justify-between items-center mb-6">
                    <h1 class="text-3xl font-bold">Teams</h1>
                    <a href="{{ route('teams.create') }}" class="bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700">
                        Create Team
                    </a>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @forelse($teams as $team)
                    <div class="border border-gray-200 rounded-lg p-6 hover:shadow-lg transition-shadow">
                        <h2 class="text-xl font-bold mb-2">
                            <a href="{{ route('teams.show', $team) }}" class="text-indigo-600 hover:underline">
                                {{ $team->name }}
                            </a>
                        </h2>
                        <p class="text-gray-600 mb-4">{{ $team->description ?: 'No description' }}</p>
                        <div class="text-sm text-gray-500">
                            <p>Members: {{ $team->users->count() }}</p>
                            <p>Tasks: {{ $team->tasks->count() }}</p>
                            <p>Created by: {{ $team->creator->name }}</p>
                        </div>
                    </div>
                    @empty
                    <div class="col-span-3 text-center text-gray-500 py-12">
                        <p>No teams found. <a href="{{ route('teams.create') }}" class="text-indigo-600 hover:underline">Create one?</a></p>
                    </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

