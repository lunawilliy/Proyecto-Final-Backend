<?php

namespace App\Http\Controllers;


use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Requests\StoreTaskRequest;
use App\Http\Requests\UpdateTaskRequest;



class TaskController extends Controller
{


public function index(Project $project)
{

$tasks = $project->tasks()->paginate(5);


return view('tasks.index',compact(
    'project',
    'tasks'
));

}



public function create(Project $project)
{

$users = User::all();


return view('tasks.create',
compact(
    'project',
    'users'
));


}




public function store(
StoreTaskRequest $request,
Project $project
)
{


$project->tasks()->create([


'titulo'=>$request->titulo,

'descripcion'=>$request->descripcion,

'estado'=>$request->estado,

'prioridad'=>$request->prioridad,

'due_date'=>$request->due_date,

'assignee_id'=>$request->assignee_id


]);



return redirect()

->route(
'projects.tasks.index',
$project
)

->with(
'success',
'Tarea creada correctamente'
);


}




public function show(
Project $project,
Task $task
)
{

return view(
'tasks.show',
compact(
'project',
'task'
)
);


}





public function edit(
Project $project,
Task $task
)
{

$users = User::all();


return view(
'tasks.edit',
compact(
'project',
'task',
'users'
)
);


}




public function update(
UpdateTaskRequest $request,
Project $project,
Task $task
)
{


$task->update(
$request->validated()
);



return redirect()

->route(
'projects.tasks.index',
$project
)

->with(
'success',
'Tarea actualizada'
);


}




public function destroy(
Project $project,
Task $task
)
{


$task->delete();



return redirect()

->route(
'projects.tasks.index',
$project
)

->with(
'success',
'Tarea eliminada'
);


}



}