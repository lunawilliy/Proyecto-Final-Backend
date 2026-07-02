<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center space-x-3">
            <a href="{{ route('projects.index') }}" class="text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-200 transition">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                </svg>
            </a>
            <h2 class="font-bold text-3xl text-gray-800 dark:text-gray-100 leading-tight">
                {{ __('Detalle del Proyecto') }}
            </h2>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 px-4 space-y-8">
            
            <div class="bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700/70 rounded-xl shadow-sm overflow-hidden">
                
                <div class="p-6 sm:p-8 border-b border-gray-100 dark:border-gray-700/50 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 bg-gray-50/50 dark:bg-gray-900/20">
                    <div>
                        <span class="text-xs font-semibold text-blue-600 dark:text-blue-400 uppercase tracking-wider block mb-1">
                            Expediente del Proyecto
                        </span>
                        <h1 class="text-2xl sm:text-3xl font-extrabold text-gray-900 dark:text-white capitalize">
                            {{ $project->nombre }}
                        </h1>
                    </div>
                    
                    <div>
                        <span class="inline-flex items-center px-3.5 py-1 rounded-full text-xs font-bold whitespace-nowrap {{ $project->estado === 'Completado' ? 'bg-blue-100 text-blue-800 dark:bg-blue-900/40 dark:text-blue-300' : ($project->estado === 'activo' ? 'bg-green-100 text-green-800 dark:bg-green-900/40 dark:text-green-300' : 'bg-amber-100 text-amber-800 dark:bg-amber-900/40 dark:text-amber-300') }}">
                            <span class="w-2 h-2 mr-2 rounded-full {{ $project->estado === 'Completado' ? 'bg-blue-500' : ($project->estado === 'activo' ? 'bg-green-500' : 'bg-amber-500') }}"></span>
                            {{ ucfirst($project->estado) }}
                        </span>
                    </div>
                </div>

                <div class="p-6 sm:p-8 space-y-6">
                    
                    <div>
                        <h3 class="text-sm font-bold text-gray-400 dark:text-gray-500 uppercase tracking-wider mb-2">
                            Descripción
                        </h3>
                        <div class="bg-gray-50 dark:bg-gray-900/40 border border-gray-100 dark:border-gray-700/40 rounded-xl p-4 sm:p-5">
                            <p class="text-gray-700 dark:text-gray-300 text-base leading-relaxed whitespace-pre-line">
                                {{ $project->descripcion ?? 'Este proyecto no cuenta con una descripción detallada todavía.' }}
                            </p>
                        </div>
                    </div>

                    <div class="grid sm:grid-cols-2 gap-4 border-t border-gray-100 dark:border-gray-700/50 pt-6">
                        
                        <div class="flex items-start p-3 bg-gray-50/50 dark:bg-gray-900/10 rounded-lg">
                            <div class="p-2 bg-blue-50 dark:bg-blue-900/20 rounded-md mr-3 text-blue-500">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                </svg>
                            </div>
                            <div>
                                <span class="block text-xs font-semibold text-gray-400 dark:text-gray-500 uppercase">Fecha de creación</span>
                                <span class="text-sm font-bold text-gray-800 dark:text-gray-200">
                                    {{ $project->created_at->format('d/m/Y H:i:s') }}
                                </span>
                            </div>
                        </div>

                        <div class="flex items-start p-3 bg-gray-50/50 dark:bg-gray-900/10 rounded-lg">
                            <div class="p-2 bg-purple-50 dark:bg-purple-900/20 rounded-md mr-3 text-purple-500">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 1121.21 8H18.5"></path>
                                </svg>
                            </div>
                            <div>
                                <span class="block text-xs font-semibold text-gray-400 dark:text-gray-500 uppercase">Última modificación</span>
                                <span class="text-sm font-bold text-gray-800 dark:text-gray-200">
                                    {{ $project->updated_at->format('d/m/Y H:i:s') }}
                                </span>
                            </div>
                        </div>

                    </div>
                </div>

                <div class="px-6 py-4 bg-gray-50 dark:bg-gray-900/30 border-t border-gray-100 dark:border-gray-700/50 flex items-center justify-between gap-3">
                    
                    <a href="{{ route('projects.index') }}" class="inline-flex items-center px-4 py-2 bg-white hover:bg-gray-50 dark:bg-gray-700 dark:hover:bg-gray-600 text-gray-700 dark:text-gray-200 text-sm font-semibold rounded-lg border border-gray-200 dark:border-gray-600 shadow-sm transition">
                        <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 17l-5-5m0 0l5-5m-5 5h12"></path>
                        </svg>
                        Volver al Listado
                    </a>

                    <div class="flex items-center space-x-2">
                        <a href="{{ route('projects.edit', $project) }}" class="inline-flex items-center px-4 py-2 bg-amber-600 hover:bg-amber-700 text-white text-sm font-semibold rounded-lg shadow-sm transition">
                            <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                            </svg>
                            Editar
                        </a>

                        <a href="{{ route('projects.tasks.index', $project) }}" class="inline-flex items-center px-4 py-2 bg-green-600 hover:bg-green-700 text-white text-sm font-semibold rounded-lg shadow-sm transition">
                            <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path>
                            </svg>
                            Ver Tareas
                        </a>
                    </div>

                </div>

            </div>

            <div class="bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700/70 rounded-xl shadow-sm p-6 sm:p-8 space-y-6">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                    <div>
                        <h2 class="text-xl font-bold text-gray-900 dark:text-white flex items-center">
                            <svg class="w-5 h-5 mr-2 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                            </svg>
                            Miembros del Equipo y Colaboradores
                        </h2>
                    </div>

                    @can('manage-members', $project)
                        <form action="{{ url("projects/{$project->id}/members") }}" method="POST" class="flex flex-col sm:flex-row items-stretch gap-2 bg-gray-50 dark:bg-gray-900/30 p-3 rounded-xl border border-gray-100 dark:border-gray-700/50">
                            @csrf
                            <div class="min-w-[200px]">
                                <select name="user_id" class="block w-full rounded-lg border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-gray-100 text-xs focus:ring-indigo-500 focus:border-indigo-500" required>
                                    <option value="">-- Seleccionar Usuario --</option>
                                    @foreach($allUsers ?? [] as $availableUser)
                                        <option value="{{ $availableUser->id }}">{{ $availableUser->name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <select name="project_role" class="block w-full rounded-lg border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-gray-100 text-xs focus:ring-indigo-500 focus:border-indigo-500" required>
                                    <option value="colaborador" selected>Colaborador</option>
                                    <option value="lider">Líder Secundario</option>
                                    <option value="invitado">Invitado</option>
                                </select>
                            </div>

                            <button type="submit" class="inline-flex items-center justify-center px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-semibold rounded-lg shadow-sm transition">
                                Agregar
                            </button>
                        </form>
                    @endcan
                </div>

                <div class="border border-gray-100 dark:border-gray-700/60 rounded-xl overflow-hidden">
                    <table class="min-w-full divide-y divide-gray-100 dark:divide-gray-700/60">
                        <thead class="bg-gray-50 dark:bg-gray-900/40">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-bold text-gray-400 dark:text-gray-500 uppercase tracking-wider">Nombre / Email</th>
                                <th class="px-6 py-3 text-left text-xs font-bold text-gray-400 dark:text-gray-500 uppercase tracking-wider">Rol de Proyecto</th>
                                @can('manage-members', $project)
                                    <th class="px-6 py-3 text-right text-xs font-bold text-gray-400 dark:text-gray-500 uppercase tracking-wider">Acciones</th>
                                @endcan
                            </tr>
                        </thead>
                        <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-100 dark:divide-gray-700/40">
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm font-semibold text-gray-900 dark:text-white">{{ $project->owner->name ?? 'Creador' }}</div>
                                    <div class="text-xs text-gray-400 dark:text-gray-500">{{ $project->owner->email ?? '' }}</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-blue-100 text-blue-800 dark:bg-blue-900/40 dark:text-blue-300">
                                        Propietario / Creador
                                    </span>
                                </td>
                                @can('manage-members', $project)
                                    <td class="px-6 py-4 whitespace-nowrap text-right text-xs font-medium text-gray-400 italic">Inmutable</td>
                                @endcan
                            </tr>

                            @foreach($project->users ?? [] as $member)
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm font-semibold text-gray-800 dark:text-gray-200">{{ $member->name }}</div>
                                        <div class="text-xs text-gray-400 dark:text-gray-500">{{ $member->email }}</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-300 capitalize">
                                            {{ $member->pivot->project_role ?? 'colaborador' }}
                                        </span>
                                    </td>
                                    @can('manage-members', $project)
                                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                            <form action="{{ url("projects/{$project->id}/members/{$member->id}") }}" method="POST" onsubmit="return confirm('¿Remover a este miembro del proyecto?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-red-600 hover:text-red-900 dark:text-red-400 dark:hover:text-red-300 font-semibold transition">
                                                    Remover
                                                </button>
                                            </form>
                                        </td>
                                    @endcan
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>