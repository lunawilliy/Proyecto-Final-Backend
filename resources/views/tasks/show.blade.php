<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center space-x-3">
            <a href="{{ route('projects.tasks.index', $project) }}" class="text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-200 transition">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                </svg>
            </a>
            <h2 class="font-bold text-3xl text-gray-800 dark:text-gray-100 leading-tight">
                Detalle de la Tarea
            </h2>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 px-4">
            
            <div class="bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700/70 rounded-xl shadow-sm overflow-hidden">
                
                <div class="p-6 sm:p-8 border-b border-gray-100 dark:border-gray-700/50 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 bg-gray-50/50 dark:bg-gray-900/20">
                    <div>
                        <span class="text-xs font-semibold text-green-600 dark:text-green-400 uppercase tracking-wider block mb-1">
                            Proyecto: {{ $project->nombre }}
                        </span>
                        <h1 class="text-2xl sm:text-3xl font-extrabold text-gray-900 dark:text-white capitalize">
                            {{ $task->titulo }}
                        </h1>
                    </div>
                    
                    <div>
                        <span class="inline-flex items-center px-3.5 py-1 rounded-full text-xs font-bold whitespace-nowrap 
                            {{ $task->estado === 'Completada' || $task->estado === 'completado' ? 'bg-green-100 text-green-800 dark:bg-green-900/40 dark:text-green-300' : 
                               ($task->estado === 'En Progreso' || $task->estado === 'progreso' ? 'bg-blue-100 text-blue-800 dark:bg-blue-900/40 dark:text-blue-300' : 
                               'bg-amber-100 text-amber-800 dark:bg-amber-900/40 dark:text-amber-300') }}">
                            <span class="w-2 h-2 mr-2 rounded-full 
                                {{ $task->estado === 'Completada' || $task->estado === 'completado' ? 'bg-green-500' : 
                                   ($task->estado === 'En Progreso' || $task->estado === 'progreso' ? 'bg-blue-500' : 'bg-amber-500') }}"></span>
                            {{ ucfirst($task->estado) }}
                        </span>
                    </div>
                </div>

                <div class="p-6 sm:p-8 space-y-6">
                    
                    <div>
                        <h3 class="text-sm font-bold text-gray-400 dark:text-gray-500 uppercase tracking-wider mb-2">
                            Descripción de la Actividad
                        </h3>
                        <div class="bg-gray-50 dark:bg-gray-900/40 border border-gray-100 dark:border-gray-700/40 rounded-xl p-4 sm:p-5">
                            <p class="text-gray-700 dark:text-gray-300 text-base leading-relaxed whitespace-pre-line">
                                {{ $task->descripcion ?? 'Esta tarea no tiene detalles o descripción adicional adjunta.' }}
                            </p>
                        </div>
                    </div>

                    <div class="grid sm:grid-cols-3 gap-4 border-t border-gray-100 dark:border-gray-700/50 pt-6">
                        
                        <div class="flex items-start p-3 bg-gray-50/50 dark:bg-gray-900/10 rounded-lg">
                            <div class="p-2 bg-red-50 dark:bg-red-900/20 rounded-md mr-3 text-red-500">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                                </svg>
                            </div>
                            <div>
                                <span class="block text-xs font-semibold text-gray-400 dark:text-gray-500 uppercase">Prioridad</span>
                                <span class="text-sm font-bold text-gray-800 dark:text-gray-200">
                                    {{ ucfirst($task->prioridad) }}
                                </span>
                            </div>
                        </div>

                        <div class="flex items-start p-3 bg-gray-50/50 dark:bg-gray-900/10 rounded-lg">
                            <div class="p-2 bg-blue-50 dark:bg-blue-900/20 rounded-md mr-3 text-blue-500">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                </svg>
                            </div>
                            <div>
                                <span class="block text-xs font-semibold text-gray-400 dark:text-gray-500 uppercase">Responsable</span>
                                <span class="text-sm font-bold text-gray-800 dark:text-gray-200 truncate block max-w-[180px]">
                                    {{ $task->assignee->name ?? 'No asignado' }}
                                </span>
                            </div>
                        </div>

                        <div class="flex items-start p-3 bg-gray-50/50 dark:bg-gray-900/10 rounded-lg">
                            <div class="p-2 bg-purple-50 dark:bg-purple-900/20 rounded-md mr-3 text-purple-500">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                </svg>
                            </div>
                            <div>
                                <span class="block text-xs font-semibold text-gray-400 dark:text-gray-500 uppercase">Fecha Límite</span>
                                <span class="text-sm font-bold text-gray-800 dark:text-gray-200">
                                    {{ $task->due_date ? \Carbon\Carbon::parse($task->due_date)->format('d/m/Y') : 'Sin fecha límite' }}
                                </span>
                            </div>
                        </div>

                    </div>
                </div>

                <div class="px-6 py-4 bg-gray-50 dark:bg-gray-900/30 border-t border-gray-100 dark:border-gray-700/50 flex items-center justify-between gap-3">
                    <a href="{{ route('projects.tasks.index', $project) }}" class="inline-flex items-center px-4 py-2 bg-white hover:bg-gray-50 dark:bg-gray-700 dark:hover:bg-gray-600 text-gray-700 dark:text-gray-200 text-sm font-semibold rounded-lg border border-gray-200 dark:border-gray-600 shadow-sm transition">
                        <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 17l-5-5m0 0l5-5m-5 5h12"></path>
                        </svg>
                        Volver a Tareas
                    </a>

                    <a href="{{ route('projects.tasks.edit', [$project, $task]) }}" class="inline-flex items-center px-4 py-2 bg-amber-600 hover:bg-amber-700 text-white text-sm font-semibold rounded-lg shadow-sm transition">
                        <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                        </svg>
                        Editar Tarea
                    </a>
                </div>

            </div>
            
        </div>
    </div>
</x-app-layout>