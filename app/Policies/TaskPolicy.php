<?php

namespace App\Policies;

use App\Models\Task;
use App\Models\User;

class TaskPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Task $task): bool
    {
        return $task->team->hasMember($user) || $user->isAdmin();
    }

    public function create(User $user): bool
    {
        return true;
    }

    public function update(User $user, Task $task): bool
    {
        return $task->team->hasMember($user) || 
               $task->created_by === $user->id ||
               $user->isAdmin();
    }

    public function delete(User $user, Task $task): bool
    {
        return $task->created_by === $user->id || 
               $task->team->isOwner($user) ||
               $user->isAdmin();
    }

    public function assign(User $user, Task $task): bool
    {
        return $user->canAssignTasks() && $task->team->hasMember($user);
    }

    public function complete(User $user, Task $task): bool
    {
        return $task->team->hasMember($user) &&
               ($task->assigned_to === $user->id || 
                $task->created_by === $user->id ||
                $user->canAssignTasks());
    }
}

