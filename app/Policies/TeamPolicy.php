<?php

namespace App\Policies;

use App\Models\Team;
use App\Models\User;

class TeamPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Team $team): bool
    {
        return $team->hasMember($user) || $user->isAdmin();
    }

    public function create(User $user): bool
    {
        return true;
    }

    public function update(User $user, Team $team): bool
    {
        return $team->isOwner($user) || $user->isAdmin();
    }

    public function delete(User $user, Team $team): bool
    {
        return $team->isOwner($user) || $user->isAdmin();
    }

    public function addMember(User $user, Team $team): bool
    {
        return $team->isOwner($user) || $user->canAssignTasks();
    }

    public function removeMember(User $user, Team $team): bool
    {
        return $team->isOwner($user) || $user->isAdmin();
    }
}

