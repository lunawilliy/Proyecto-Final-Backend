<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center space-x-3">
            <a href="{{ route('projects.index') }}" class="text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-200 transition">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                </svg>
            </a>
            <h2 class="font-bold text-3xl text-gray-800 dark:text-gray-100 leading-tight">
                {{ __('Editar Proyecto') }}
            </h2>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8 px-4">
            
            <div class="bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700/70 rounded-xl p-6 sm:p-8 shadow-sm">
                
                <form action="{{ route('projects.update', $project) }}" method="POST" class="space-y-6">
                    @csrf
                    @method('PUT')

                    <div>
                        <label for="nombre" class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1.5">
                            Nombre del Proyecto
                        </label>
                        <div class="relative rounded-md shadow-sm">
                            <input 
                                type="text" 
                                name="nombre" 
                                id="nombre" 
                                value="{{ old('nombre', $project->nombre) }}" 
                                class="block w-full rounded-lg border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-gray-100 text-sm focus:ring-blue-500 focus:border-blue-500 transition px-4 py-2.5 @error('nombre') border-red-500 focus:ring-red-500 focus:border-red-500 @enderror"
                                placeholder="Ej. Sistema de Inventarios"
                                required
                            >
                        </div>
                        @error('nombre')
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
                            Descripción
                        </label>
                        <textarea 
                            name="descripcion" 
                            id="descripcion" 
                            rows="4" 
                            class="block w-full rounded-lg border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-gray-100 text-sm focus:ring-blue-500 focus:border-blue-500 transition px-4 py-2.5 @error('descripcion') border-red-500 focus:ring-red-500 focus:border-red-500 @enderror"
                            placeholder="Detalla los objetivos o alcance del proyecto..."
                        >{{ old('descripcion', $project->descripcion) }}</textarea>
                        @error('descripcion')
                            <p class="mt-1.5 text-xs text-red-500 font-medium flex items-center">
                                <svg class="w-3.5 h-3.5 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                                </svg>
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <div>
                        <label for="estado" class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1.5">
                            Estado del Proyecto
                        </label>
                        <select 
                            name="estado" 
                            id="estado" 
                            class="block w-full rounded-lg border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-gray-100 text-sm focus:ring-blue-500 focus:border-blue-500 transition px-4 py-2.5"
                        >
                            <option value="Planificación" {{ old('estado', $project->estado) == 'Planificación' ? 'selected' : '' }}>Planificación</option>
                            <option value="activo" {{ old('estado', $project->estado) == 'activo' ? 'selected' : '' }}>Activo</option>
                            <option value="Completado" {{ old('estado', $project->estado) == 'Completado' ? 'selected' : '' }}>Completado</option>
                        </select>
                    </div>

                    <div class="mt-8 pt-5 border-t border-gray-100 dark:border-gray-700/50 flex items-center justify-end space-x-3">
                        <a href="{{ route('projects.index') }}" class="inline-flex items-center px-4 py-2.5 bg-gray-100 hover:bg-gray-200 dark:bg-gray-700 dark:hover:bg-gray-600 text-gray-700 dark:text-gray-200 text-sm font-semibold rounded-lg shadow-sm transition">
                            Cancelar
                        </a>

                        <button type="submit" class="inline-flex items-center px-5 py-2.5 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold rounded-lg shadow-sm transition duration-150 ease-in-out cursor-pointer">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                            Actualizar Proyecto
                        </button>
                    </div>

                </form>

            </div>
            
        </div>
    </div>
</x-app-layout>