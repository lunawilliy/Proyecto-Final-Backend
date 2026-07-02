<x-app-layout>

<div class="p-6">


<h1 class="text-2xl">
Mis Proyectos
</h1>


<a href="{{route('projects.create')}}">
Crear proyecto
</a>



@if(session('success'))

<p>
{{session('success')}}
</p>

@endif



@foreach($projects as $project)


<div class="border p-3 mt-3">


<h2>
{{$project->nombre}}
</h2>


<p>
{{$project->descripcion}}
</p>



<a href="{{route('projects.show',$project)}}">
Ver
</a>


</div>


@endforeach


{{$projects->links()}}


</div>

</x-app-layout>