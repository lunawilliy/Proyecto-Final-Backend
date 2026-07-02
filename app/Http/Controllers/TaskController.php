<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use App\Http\Requests\StoreTaskRequest;
use App\Http\Requests\UpdateTaskRequest;

class TaskController extends Controller
{
    /**
     * Muestra el listado de tareas asignadas al proyecto.
     */
    public function index(Project $project)
    {
        // Paginamos las tareas asociadas directamente a este proyecto
        $tasks = $project->tasks()->paginate(5);

        return view('tasks.index', compact('project', 'tasks'));
    }

    /**
     * Muestra el formulario para crear una nueva tarea.
     */
    public function create(Project $project)
    {
        // Obtenemos los usuarios para asignarlos en el select del formulario
        $users = User::all();

        return view('tasks.create', compact('project', 'users'));
    }

    /**
     * Almacena una tarea recién creada en la base de datos.
     */
    public function store(StoreTaskRequest $request, Project $project)
    {
        // Creamos la tarea usando los datos previamente validados por tu Form Request
        $project->tasks()->create($request->validated());

        return redirect()
            ->route('projects.tasks.index', $project)
            ->with('success', 'Tarea creada correctamente.');
    }

    /**
     * Muestra el detalle específico de una tarea.
     */
    public function show(Project $project, Task $task)
    {
        return view('tasks.show', compact('project', 'task'));
    }

    /**
     * Muestra el formulario para editar una tarea existente.
     */
    public function edit(Project $project, Task $task)
    {
        $users = User::all();

        return view('tasks.edit', compact('project', 'task', 'users'));
    }

    /**
     * Actualiza la tarea en la base de datos.
     */
    public function update(UpdateTaskRequest $request, Project $project, Task $task)
    {
        // Actualiza de manera masiva con los parámetros limpios y validados
        $task->update($request->validated());

        return redirect()
            ->route('projects.tasks.index', $project)
            ->with('success', 'Tarea actualizada correctamente.');
    }

    /**
     * Elimina permanentemente la tarea seleccionada.
     */
    public function destroy(Project $project, Task $task)
    {
        $task->delete();

        return redirect()
            ->route('projects.tasks.index', $project)
            ->with('success', 'Tarea eliminada correctamente.');
    }
}