<x-app-layout>

<div class="p-6">

    <h1 class="text-2xl font-bold mb-4">
        Detalle del Proyecto
    </h1>


    <div class="border rounded-lg p-5 shadow">


        <h2 class="text-xl font-semibold">
            {{ $project->nombre }}
        </h2>


        <p class="mt-3 text-gray-600">
            {{ $project->descripcion }}
        </p>


        <p class="mt-3">
            <strong>Estado:</strong>
            {{ $project->estado }}
        </p>


        <p class="mt-3">
            <strong>Fecha creación:</strong>
            {{ $project->created_at }}
        </p>



    </div>



    <a href="{{ route('projects.index') }}"
       class="inline-block mt-5 bg-gray-600 text-white px-4 py-2 rounded">

        Volver

    </a>


</div>


</x-app-layout>