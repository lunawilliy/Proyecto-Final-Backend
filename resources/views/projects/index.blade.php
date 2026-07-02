<x-app-layout>

<div class="p-6">

    <h1 class="text-2xl font-bold mb-4">
        Mis Proyectos
    </h1>


    <a href="{{ route('projects.create') }}"
       class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">

        Crear proyecto

    </a>



    @if(session('success'))

        <div class="mt-4 bg-green-100 border border-green-400 text-green-700 px-4 py-2 rounded">

            {{ session('success') }}

        </div>

    @endif




    <div class="mt-6">


    @foreach($projects as $project)


        <div class="border rounded-lg p-4 mt-3 shadow-sm">


            <h2 class="text-xl font-semibold">

                {{ $project->nombre }}

            </h2>



            <p class="text-gray-600 mt-2">

                {{ $project->descripcion }}

            </p>




            <div class="mt-4 flex gap-3">


                <!-- Ver -->

                <a href="{{ route('projects.show',$project) }}"
                   class="bg-green-600 text-white px-3 py-1 rounded hover:bg-green-700">

                    Ver

                </a>



                <!-- Editar -->

                <a href="{{ route('projects.edit',$project) }}"
                   class="bg-yellow-500 text-white px-3 py-1 rounded hover:bg-yellow-600">

                    Editar

                </a>




                <!-- Eliminar -->

                <form action="{{ route('projects.destroy',$project) }}"
                      method="POST">


                    @csrf

                    @method('DELETE')


                    <button type="submit"
                            class="bg-red-600 text-white px-3 py-1 rounded hover:bg-red-700"
                            onclick="return confirm('¿Eliminar este proyecto?')">

                        Eliminar

                    </button>


                </form>



            </div>



        </div>



    @endforeach


    </div>




    <div class="mt-5">

        {{ $projects->links() }}

    </div>



</div>


</x-app-layout>