<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
            <h2 class="font-bold text-3xl text-gray-800 dark:text-gray-100 leading-tight">
                {{ __('Mis Proyectos') }}
            </h2>
            
            <a href="{{ route('projects.create') }}" class="inline-flex items-center px-4 py-2.5 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold rounded-lg shadow-sm transition duration-150 ease-in-out">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                </svg>
                Crear Proyecto
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 px-4">
            
            @if(session('success'))
                <div class="mb-6 p-4 rounded-xl bg-green-500/10 border border-green-500/30 text-green-600 dark:text-green-400 flex items-center shadow-sm">
                    <svg class="w-5 h-5 mr-2.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <span class="font-medium text-sm">{{ session('success') }}</span>
                </div>
            @endif

            <div class="bg-white dark:bg-gray-800 p-4 rounded-xl shadow-sm mb-6 border border-gray-200 dark:border-gray-700/60">
                <form method="GET" action="{{ route('projects.index') }}" class="flex flex-wrap items-center gap-3">
                    <div class="flex items-center space-x-2">
                        <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 8.293A1 1 0 013 7.586V4z"></path>
                        </svg>
                        <label for="estado" class="text-sm font-semibold text-gray-700 dark:text-gray-300">Filtrar por Estado:</label>
                    </div>
                    <select name="estado" id="estado" class="rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-900 text-sm focus:ring-blue-500 focus:border-blue-500 text-gray-700 dark:text-gray-300 min-w-[160px]">
                        <option value="">Todos los estados</option>
                        <option value="Planificación" {{ request('estado') == 'Planificación' ? 'selected' : '' }}>Planificación</option>
                        <option value="activo" {{ request('estado') == 'activo' ? 'selected' : '' }}>Activo</option>
                        <option value="Completado" {{ request('estado') == 'Completado' ? 'selected' : '' }}>Completado</option>
                    </select>
                    <button type="submit" class="px-4 py-2 bg-gray-100 dark:bg-gray-700 hover:bg-gray-200 dark:hover:bg-gray-600 rounded-lg text-sm font-semibold text-gray-700 dark:text-gray-200 transition">
                        Filtrar
                    </button>
                    @if(request('estado'))
                        <a href="{{ route('projects.index') }}" class="text-sm text-red-500 hover:text-red-400 font-medium ml-2 hover:underline">
                            Limpiar Filtros
                        </a>
                    @endif
                </form>
            </div>

            <div class="grid md:grid-cols-2 gap-6 mt-6">
                @forelse($projects as $project)
                    <div class="bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700/70 rounded-xl p-6 shadow-sm hover:shadow-md transition-all duration-200 flex flex-col justify-between">
                        <div>
                            <div class="flex justify-between items-start gap-4 mb-3">
                                <h2 class="text-xl font-bold text-gray-900 dark:text-white capitalize leading-snug">
                                    {{ $project->nombre }}
                                </h2>
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold whitespace-nowrap {{ $project->estado === 'Completado' ? 'bg-blue-100 text-blue-800 dark:bg-blue-900/30 dark:text-blue-300' : ($project->estado === 'activo' ? 'bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-300' : 'bg-amber-100 text-amber-800 dark:bg-amber-900/30 dark:text-amber-300') }}">
                                    <span class="w-1.5 h-1.5 mr-1.5 rounded-full {{ $project->estado === 'Completado' ? 'bg-blue-500' : ($project->estado === 'activo' ? 'bg-green-500' : 'bg-amber-500') }}"></span>
                                    {{ ucfirst($project->estado) }}
                                </span>
                            </div>

                            <p class="text-gray-600 dark:text-gray-400 text-sm line-clamp-3 mb-4">
                                {{ $project->descripcion ?? 'Sin descripción disponible para este proyecto.' }}
                            </p>

                            <div class="space-y-1.5 border-t border-gray-100 dark:border-gray-700/50 pt-3 text-xs text-gray-500 dark:text-gray-400">
                                <div class="flex items-center">
                                    <svg class="w-3.5 h-3.5 mr-1.5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 002-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                    </svg>
                                    <strong>Creado:</strong>&nbsp;{{ $project->created_at->format('d/m/Y') }}
                                </div>
                            </div>
                        </div>

                        <div class="mt-6 pt-4 border-t border-gray-100 dark:border-gray-700/50 flex flex-wrap items-center justify-between gap-3">
                            <div class="flex flex-wrap items-center gap-2">
                                <a href="{{ route('projects.show', $project) }}" class="inline-flex items-center px-3 py-1.5 bg-gray-100 hover:bg-gray-200 dark:bg-gray-700 dark:hover:bg-gray-600 text-gray-700 dark:text-gray-200 text-xs font-semibold rounded-md transition shadow-sm">
                                    <svg class="w-3.5 h-3.5 mr-1 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                    </svg>
                                    Ver
                                </a>

                                <a href="{{ route('projects.edit', $project) }}" class="inline-flex items-center px-3 py-1.5 bg-amber-50/60 hover:bg-amber-100/80 dark:bg-amber-900/20 dark:hover:bg-amber-900/40 text-amber-700 dark:text-amber-400 text-xs font-semibold rounded-md transition border border-amber-200/40 dark:border-amber-900/30 shadow-sm">
                                    <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                    </svg>
                                    Editar
                                </a>

                                <a href="{{ route('projects.tasks.index', $project) }}" class="inline-flex items-center px-3 py-1.5 bg-green-50/60 hover:bg-green-100/80 dark:bg-green-900/20 dark:hover:bg-green-900/40 text-green-700 dark:text-green-400 text-xs font-semibold rounded-md transition border border-green-200/40 dark:border-green-900/30 shadow-sm">
                                    <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path>
                                    </svg>
                                    Tareas
                                </a>
                            </div>

                            <form action="{{ route('projects.destroy', $project) }}" method="POST" onsubmit="return confirm('¿Estás seguro de que deseas eliminar permanentemente este proyecto?');" class="inline-block">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="inline-flex items-center px-3 py-1.5 bg-red-50/60 hover:bg-red-100/80 dark:bg-red-900/20 dark:hover:bg-red-900/40 text-red-600 dark:text-red-400 text-xs font-semibold rounded-md transition border border-red-200/40 dark:border-red-900/30 shadow-sm cursor-pointer">
                                    <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-4v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                    </svg>
                                    Eliminar
                                </button>
                            </form>
                        </div>
                    </div>
                @empty
                    <div class="col-span-2 bg-white dark:bg-gray-800 rounded-xl p-8 text-center border border-gray-200 dark:border-gray-700/60">
                        <p class="text-gray-500 dark:text-gray-400">No se encontraron proyectos activos con el filtro seleccionado.</p>
                    </div>
                @endforelse
            </div>

            <div class="mt-8 text-gray-900 dark:text-gray-100">
                {{ $projects->appends(request()->query())->links() }}
            </div>
            
        </div>
    </div>
</x-app-layout>