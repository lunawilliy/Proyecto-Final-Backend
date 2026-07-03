<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Requests\StoreProjectRequest;
use App\Http\Requests\UpdateProjectRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class ProjectController extends Controller
{
    use AuthorizesRequests;

    public function index(Request $request)
    {
        $query = Project::query();

        if (!Auth::user()->hasRole('admin')) {
            $query->where(function($q) {
                $q->where('owner_id', Auth::id())
                  ->orWhereHas('members', function($sub) {
                      $sub->where('user_id', Auth::id());
                  });
            });
        }

        if ($request->filled('estado')) {
            $query->where('estado', $request->estado);
        }

        $projects = $query->latest()->paginate(5)->withQueryString();

        return view('projects.index', compact('projects'));
    }

    public function create()
    {
        return view('projects.create');
    }

    public function store(StoreProjectRequest $request)
    {
        $project = Project::create([
            'nombre' => $request->nombre,
            'descripcion' => $request->descripcion,
            'estado' => $request->estado,
            'owner_id' => Auth::id()
        ]);

        $project->members()->attach(Auth::id(), [
            'project_role' => 'lider'
        ]);

        return redirect()
            ->route('projects.index')
            ->with('success', 'Proyecto creado correctamente');
    }

    public function show(Project $project)
    {
        $this->authorize('view', $project);

        $allUsers = User::where('id', '!=', $project->owner_id)->get();

        return view('projects.show', compact('project', 'allUsers'));
    }

    public function edit(Project $project)
    {
        $this->authorize('update', $project);

        return view('projects.edit', compact('project'));
    }

    public function update(UpdateProjectRequest $request, Project $project)
    {
        $this->authorize('update', $project);

        $project->update($request->validated());

        return redirect()
            ->route('projects.index')
            ->with('success', 'Proyecto actualizado');
    }

    public function destroy(Project $project)
    {
        $this->authorize('delete', $project);

        $project->delete();

        return redirect()
            ->route('projects.index')
            ->with('success', 'Proyecto eliminado');
    }
}