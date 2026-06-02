<?php

namespace App\Policies;

use App\Models\Task;
use App\Models\User;

class TaskPolicy
{
    public function viewAny(User $user): bool { return true; }

    public function view(User $user, Task $task): bool
    {
        return $user->isManager() || $task->assignees->contains($user);
    }

    public function create(User $user): bool    { return $user->isManager(); }
    public function update(User $user, Task $task): bool
    {
        return $user->isManager() || $task->assignees->contains($user);
    }
    public function delete(User $user, Task $task): bool { return $user->isManager(); }

    public function updateStatus(User $user, Task $task): bool
    {
        return $user->isManager() || $task->assignees->contains($user);
    }
}
