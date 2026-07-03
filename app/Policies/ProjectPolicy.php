<?php

namespace App\Policies;

use App\Models\Project;
use App\Models\User;

class ProjectPolicy
{
    public function view(User $user, Project $project): bool
    {
        return $user->hasRole('admin') || $project->owner_id === $user->id || $project->users->contains($user);
    }

    public function update(User $user, Project $project): bool
    {
        return $user->hasRole('admin') || ($user->can('editar proyecto') && $project->owner_id === $user->id);
    }

    public function delete(User $user, Project $project): bool
    {
        return $user->hasRole('admin') || ($user->can('eliminar proyecto') && $project->owner_id === $user->id);
    }

    public function manageMembers(User $user, Project $project): bool
    {
        return $user->hasRole('admin') || ($user->can('gestionar miembros') && $project->owner_id === $user->id);
    }
}