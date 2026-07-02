<x-app-layout>

<div class="p-6">


<h1 class="text-2xl font-bold mb-4">
Editar Proyecto
</h1>



<form action="{{ route('projects.update',$project) }}"
      method="POST">


@csrf

@method('PUT')



<label>
Nombre
</label>

<input 
type="text"
name="nombre"
value="{{ $project->nombre }}"
class="border rounded w-full p-2 mb-3">



<label>
Descripción
</label>

<textarea
name="descripcion"
class="border rounded w-full p-2 mb-3">

{{ $project->descripcion }}

</textarea>




<label>
Estado
</label>


<select name="estado"
class="border rounded w-full p-2 mb-3">


<option value="pendiente"
@if($project->estado=="pendiente") selected @endif>

Pendiente

</option>



<option value="en_progreso"
@if($project->estado=="en_progreso") selected @endif>

En progreso

</option>



<option value="finalizado"
@if($project->estado=="finalizado") selected @endif>

Finalizado

</option>



</select>




<button
class="bg-blue-600 text-white px-4 py-2 rounded">

Actualizar

</button>



</form>



</div>


</x-app-layout>