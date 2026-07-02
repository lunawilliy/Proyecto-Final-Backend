<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
            <div class="flex items-center space-x-3">
                <a href="{{ route('projects.show', $project) }}" class="text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-200 transition">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                    </svg>
                </a>
                <div>
                    <h2 class="font-bold text-3xl text-gray-800 dark:text-gray-100 leading-tight">
                        Tareas de: <span class="text-blue-600 dark:text-blue-400 capitalize">{{ $project->nombre }}</span>
                    </h2>
                </div>
            </div>
            
            <a href="{{ route('projects.tasks.create', $project) }}" class="inline-flex items-center px-4 py-2.5 bg-green-600 hover:bg-green-700 text-white text-sm font-semibold rounded-lg shadow-sm transition duration-150 ease-in-out cursor-pointer">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                </svg>
                Nueva Tarea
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

            <div class="bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700/70 rounded-xl shadow-sm overflow-hidden">
                <div class="p-6 border-b border-gray-100 dark:border-gray-700/50 bg-gray-50/50 dark:bg-gray-900/20">
                    <h3 class="text-lg font-bold text-gray-900 dark:text-white">Flujo de Trabajo del Proyecto</h3>
                    <p class="text-sm text-gray-500 dark:text-gray-400">Administra las tareas asignadas, prioridades y estados de entrega.</p>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="border-b border-gray-100 dark:border-gray-700/50 bg-gray-50/70 dark:bg-gray-900/40 text-xs font-bold uppercase tracking-wider text-gray-500 dark:text-gray-400">
                                <th class="py-4 px-6">Tarea</th>
                                <th class="py-4 px-6">Prioridad</th>
                                <th class="py-4 px-6">Estado</th>
                                <th class="py-4 px-6">Responsable</th>
                                <th class="py-4 px-6 text-right">Acciones</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 dark:divide-gray-700/40 text-sm">
                            @forelse($tasks as $task)
                                <tr class="hover:bg-gray-50/50 dark:hover:bg-gray-900/10 transition">
                                    <td class="py-4 px-6 max-w-xs">
                                        <div class="font-bold text-gray-900 dark:text-white truncate">
                                            {{ $task->titulo }}
                                        </div>
                                        <div class="text-xs text-gray-500 dark:text-gray-400 line-clamp-1 mt-0.5">
                                            {{ $task->descripcion ?? 'Sin descripción añadida.' }}
                                        </div>
                                    </td>
                                    
                                    <td class="py-4 px-6">
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold
                                            {{ $task->prioridad === 'Alta' || $task->prioridad === 'alta' ? 'bg-red-100 text-red-800 dark:bg-red-900/30 dark:text-red-400' : 
                                               ($task->prioridad === 'Media' || $task->prioridad === 'media' ? 'bg-amber-100 text-amber-800 dark:bg-amber-900/30 dark:text-amber-400' : 
                                               'bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-300') }}">
                                            {{ ucfirst($task->prioridad) }}
                                        </span>
                                    </td>

                                    <td class="py-4 px-6">
                                        <span class="inline-flex items-center text-xs font-medium text-gray-700 dark:text-gray-300">
                                            <span class="w-2 h-2 mr-2 rounded-full 
                                                {{ $task->estado === 'Completada' || $task->estado === 'completado' ? 'bg-green-500' : 
                                                   ($task->estado === 'En Progreso' || $task->estado === 'progreso' ? 'bg-blue-500' : 'bg-amber-500') }}">
                                            </span>
                                            {{ ucfirst($task->estado) }}
                                        </span>
                                    </td>

                                    <td class="py-4 px-6 text-gray-600 dark:text-gray-300 font-medium">
                                        {{ $task->assignee->name ?? 'No asignado' }}
                                    </td>

                                    <td class="py-4 px-6 text-right whitespace-nowrap">
                                        <div class="inline-flex items-center gap-2">
                                            <a href="{{ route('projects.tasks.show', [$project, $task]) }}" class="inline-flex items-center px-2.5 py-1.5 bg-gray-100 hover:bg-gray-200 dark:bg-gray-700 dark:hover:bg-gray-600 text-gray-700 dark:text-gray-200 text-xs font-semibold rounded-md transition shadow-sm">
                                                <svg class="w-3.5 h-3.5 mr-1 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                                </svg>
                                                Ver
                                            </a>

                                            <a href="{{ route('projects.tasks.edit', [$project, $task]) }}" class="inline-flex items-center px-2.5 py-1.5 bg-amber-50/60 hover:bg-amber-100/80 dark:bg-amber-900/20 dark:hover:bg-amber-900/40 text-amber-700 dark:text-amber-400 text-xs font-semibold rounded-md transition border border-amber-200/40 dark:border-amber-900/30 shadow-sm">
                                                <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                                </svg>
                                                Editar
                                            </a>

                                            <form action="{{ route('projects.tasks.destroy', [$project, $task]) }}" method="POST" onsubmit="return confirm('¿Estás seguro de eliminar esta tarea?');" class="inline-block">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="inline-flex items-center px-2.5 py-1.5 bg-red-50/60 hover:bg-red-100/80 dark:bg-red-900/20 dark:hover:bg-red-900/40 text-red-600 dark:text-red-400 text-xs font-semibold rounded-md transition border border-red-200/40 dark:border-red-900/30 shadow-sm cursor-pointer">
                                                    <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-4v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                                    </svg>
                                                    Eliminar
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="py-8 text-center text-gray-500 dark:text-gray-400 bg-white dark:bg-gray-800">
                                        No hay tareas registradas en este proyecto todavía. ¡Comienza creando una!
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="mt-6">
                {{ $tasks->appends(request()->query())->links() }}
            </div>

        </div>
    </div>
</x-app-layout>