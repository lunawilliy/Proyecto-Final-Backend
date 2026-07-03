<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class MemberController extends Controller
{
    use AuthorizesRequests;

    public function store(Request $request, Project $project)
    {
        $this->authorize('manageMembers', $project);

        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'project_role' => 'required|string|in:lider,colaborador,invitado',
        ]);

        if ($project->owner_id == $validated['user_id'] || $project->members()->where('user_id', $validated['user_id'])->exists()) {
            return back()->with('error', 'El usuario ya forma parte del proyecto.');
        }

        $project->members()->attach($validated['user_id'], [
            'project_role' => $validated['project_role']
        ]);

        return back()->with('success', 'Miembro añadido correctamente al proyecto.');
    }

    public function destroy(Project $project, $userId)
    {
        $this->authorize('manageMembers', $project);

        $project->members()->detach($userId);

        return back()->with('success', 'Miembro removido con éxito del proyecto.');
    }
}