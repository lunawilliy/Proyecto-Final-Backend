<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-bold text-3xl text-gray-800 dark:text-gray-100 leading-tight">
                {{ __('Crear Nuevo Proyecto') }}
            </h2>
            <a href="{{ route('projects.index') }}" class="inline-flex items-center text-sm font-semibold text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-gray-200 transition">
                <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                </svg>
                Volver al listado
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8 px-4">
            
            <div class="bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700/70 rounded-xl p-8 shadow-sm">
                
                <form action="{{ route('projects.store') }}" method="POST" class="space-y-6">
                    @csrf

                    <div>
                        <label for="nombre" class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">
                            Nombre del Proyecto <span class="text-red-500">*</span>
                        </label>
                        <input type="text" 
                               name="nombre" 
                               id="nombre" 
                               value="{{ old('nombre') }}"
                               placeholder="Ej. Sistema Web GestorPro" 
                               class="w-full rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-900 text-gray-900 dark:text-gray-100 focus:ring-blue-500 focus:border-blue-500 p-2.5 shadow-sm text-sm @error('nombre') border-red-500 focus:ring-red-500 focus:border-red-500 @enderror">
                        
                        @error('nombre')
                            <p class="mt-1.5 text-xs font-medium text-red-500 dark:text-red-400 flex items-center">
                                <span class="mr-1">⚠️</span> {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <div>
                        <label for="descripcion" class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">
                            Descripción del Proyecto
                        </label>
                        <textarea name="descripcion" 
                                  id="descripcion" 
                                  rows="4" 
                                  placeholder="Describe brevemente los objetivos, alcances y miembros principales..." 
                                  class="w-full rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-900 text-gray-900 dark:text-gray-100 focus:ring-blue-500 focus:border-blue-500 p-2.5 shadow-sm text-sm @error('descripcion') border-red-500 @enderror">{{ old('descripcion') }}</textarea>
                        
                        @error('descripcion')
                            <p class="mt-1.5 text-xs font-medium text-red-500 dark:text-red-400 flex items-center">
                                <span class="mr-1">⚠️</span> {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <div>
                        <label for="estado" class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">
                            Estado Inicial <span class="text-red-500">*</span>
                        </label>
                        <select name="estado" 
                                id="estado" 
                                class="w-full rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-900 text-gray-700 dark:text-gray-300 focus:ring-blue-500 focus:border-blue-500 p-2.5 shadow-sm text-sm @error('estado') border-red-500 @enderror">
                            <option value="Planificación" {{ old('estado') == 'Planificación' ? 'selected' : '' }}>Planificación</option>
                            <option value="activo" {{ old('estado', 'activo') == 'activo' ? 'selected' : '' }}>Activo</option>
                            <option value="Completado" {{ old('estado') == 'Completado' ? 'selected' : '' }}>Completado</option>
                        </select>
                        
                        @error('estado')
                            <p class="mt-1.5 text-xs font-medium text-red-500 dark:text-red-400 flex items-center">
                                <span class="mr-1">⚠️</span> {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <div class="flex items-center justify-end space-x-3 pt-4 border-t border-gray-100 dark:border-gray-700/50">
                        <a href="{{ route('projects.index') }}" class="px-4 py-2.5 border border-gray-300 dark:border-gray-600 rounded-lg text-sm font-semibold text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700 transition">
                            Cancelar
                        </a>
                        <button type="submit" class="px-5 py-2.5 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold rounded-lg shadow-sm transition duration-150 ease-in-out">
                            Guardar Proyecto
                        </button>
                    </div>

                </form>
            </div>

        </div>
    </div>
</x-app-layout>