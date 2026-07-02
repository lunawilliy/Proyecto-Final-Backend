<x-app-layout>

<div class="p-6">


<h1>
Nuevo Proyecto
</h1>


<form method="POST" action="{{route('projects.store')}}">

@csrf


<input 
name="nombre"
placeholder="Nombre">


<textarea 
name="descripcion"
placeholder="Descripcion"></textarea>


<select name="estado">

<option value="activo">
Activo
</option>

<option value="finalizado">
Finalizado
</option>


</select>



<button>
Guardar
</button>


</form>


</div>

</x-app-layout>