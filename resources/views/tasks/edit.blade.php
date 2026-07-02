<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center space-x-3">
            <a href="{{ route('projects.tasks.index', $project) }}" class="text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-200 transition">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                </svg>
            </a>
            <h2 class="font-bold text-3xl text-gray-800 dark:text-gray-100 leading-tight">
                Editar Tarea
            </h2>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8 px-4">
            
            <div class="bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700/70 rounded-xl p-6 sm:p-8 shadow-sm">
                
                <form action="{{ route('projects.tasks.update', [$project, $task]) }}" method="POST" class="space-y-6">
                    @csrf
                    @method('PUT')

                    <div>
                        <label for="titulo" class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1.5">
                            Título de la Tarea
                        </label>
                        <input 
                            type="text" 
                            name="titulo" 
                            id="titulo" 
                            value="{{ old('titulo', $task->titulo) }}" 
                            class="block w-full rounded-lg border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-gray-100 text-sm focus:ring-blue-500 focus:border-blue-500 transition px-4 py-2.5 @error('titulo') border-red-500 focus:ring-red-500 focus:border-red-500 @enderror"
                            required
                        >
                        @error('titulo')
                            <p class="mt-1.5 text-xs text-red-500 font-medium flex items-center">
                                <svg class="w-3.5 h-3.5 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                                </svg>
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <div>
                        <label for="descripcion" class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1.5">
                            Descripción / Instrucciones
                        </label>
                        <textarea 
                            name="descripcion" 
                            id="descripcion" 
                            rows="4" 
                            class="block w-full rounded-lg border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-gray-100 text-sm focus:ring-blue-500 focus:border-blue-500 transition px-4 py-2.5 @error('descripcion') border-red-500 focus:ring-red-500 focus:border-red-500 @enderror"
                        >{{ old('descripcion', $task->descripcion) }}</textarea>
                        @error('descripcion')
                            <p class="mt-1.5 text-xs text-red-500 font-medium flex items-center">
                                <svg class="w-3.5 h-3.5 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                                </svg>
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        
                        <div>
                            <label for="prioridad" class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1.5">
                                Prioridad
                            </label>
                            <select 
                                name="prioridad" 
                                id="prioridad" 
                                class="block w-full rounded-lg border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-gray-100 text-sm focus:ring-blue-500 focus:border-blue-500 transition px-4 py-2.5"
                            >
                                <option value="Baja" {{ old('prioridad', $task->prioridad) == 'Baja' || old('prioridad', $task->prioridad) == 'baja' ? 'selected' : '' }}>Baja</option>
                                <option value="Media" {{ old('prioridad', $task->prioridad) == 'Media' || old('prioridad', $task->prioridad) == 'media' ? 'selected' : '' }}>Media</option>
                                <option value="Alta" {{ old('prioridad', $task->prioridad) == 'Alta' || old('prioridad', $task->prioridad) == 'alta' ? 'selected' : '' }}>Alta</option>
                            </select>
                        </div>

                        <div>
                            <label for="estado" class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1.5">
                                Estado Actual
                            </label>
                            <select 
                                name="estado" 
                                id="estado" 
                                class="block w-full rounded-lg border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-gray-100 text-sm focus:ring-blue-500 focus:border-blue-500 transition px-4 py-2.5"
                            >
                                <option value="Pendiente" {{ old('estado', $task->estado) == 'Pendiente' || old('estado', $task->estado) == 'pendiente' ? 'selected' : '' }}>Pendiente</option>
                                <option value="En Progreso" {{ old('estado', $task->estado) == 'En Progreso' || old('estado', $task->estado) == 'progreso' ? 'selected' : '' }}>En Progreso</option>
                                <option value="Completada" {{ old('estado', $task->estado) == 'Completada' || old('estado', $task->estado) == 'completada' ? 'selected' : '' }}>Completada</option>
                            </select>
                        </div>

                    </div>

                    <div>
                        <label for="assignee_id" class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1.5">
                            Asignar Responsable de la Tarea
                        </label>
                        <select 
                            name="assignee_id" 
                            id="assignee_id" 
                            class="block w-full rounded-lg border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-gray-100 text-sm focus:ring-blue-500 focus:border-blue-500 transition px-4 py-2.5 @error('assignee_id') border-red-500 @enderror"
                        >
                            <option value="">-- Sin asignar --</option>
                            @foreach($users as $user)
                                <option value="{{ $user->id }}" {{ old('assignee_id', $task->assignee_id) == $user->id ? 'selected' : '' }}>
                                    {{ $user->name }} ({{ $user->email }})
                                </option>
                            @endforeach
                        </select>
                        @error('assignee_id')
                            <p class="mt-1.5 text-xs text-red-500 font-medium flex items-center">
                                <svg class="w-3.5 h-3.5 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                                </svg>
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <div class="mt-8 pt-5 border-t border-gray-100 dark:border-gray-700/50 flex items-center justify-end space-x-3">
                        <a href="{{ route('projects.tasks.index', $project) }}" class="inline-flex items-center px-4 py-2.5 bg-gray-100 hover:bg-gray-200 dark:bg-gray-700 dark:hover:bg-gray-600 text-gray-700 dark:text-gray-200 text-sm font-semibold rounded-lg shadow-sm transition">
                            Cancelar
                        </a>

                        <button type="submit" class="inline-flex items-center px-5 py-2.5 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold rounded-lg shadow-sm transition duration-150 ease-in-out cursor-pointer">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                            Actualizar Tarea
                        </button>
                    </div>

                </form>

            </div>
            
        </div>
    </div>
</x-app-layout>