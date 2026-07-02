<x-app-layout>

<div class="p-6">


<h1 class="text-2xl">

Tareas del proyecto:
{{$project->nombre}}

</h1>


<a href="{{route('projects.tasks.create',$project)}}">

Nueva tarea

</a>



@if(session('success'))

<p>
{{session('success')}}
</p>

@endif



@foreach($tasks as $task)


<div class="border p-3 mt-3">


<h2>

{{$task->titulo}}

</h2>


<p>
Estado:
{{$task->estado}}
</p>


<p>
Prioridad:
{{$task->prioridad}}
</p>


<a href="{{route('projects.tasks.show',
[$project,$task])}}">

Ver

</a>



</div>


@endforeach



{{$tasks->links()}}


</div>


</x-app-layout>