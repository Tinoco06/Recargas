@extends('layouts.admin')

@section('title', 'Usuarios - Admin')

@section('main')
<div x-data class="space-y-6">
    <div class="flex items-center justify-between">
        <h2 class="text-xl font-semibold text-slate-800">Gestión de Usuarios</h2>
        <a href="{{ route('admin.usuarios.create') }}"
           class="px-4 py-2 bg-emerald-500 text-white rounded-lg text-sm font-medium hover:bg-emerald-600 flex items-center gap-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
            </svg>
            Nuevo Usuario
        </a>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden">
        <table class="w-full">
            <thead class="bg-slate-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-slate-500 uppercase">Nombre</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-slate-500 uppercase">Email</th>
                    <th class="px-6 py-3 text-center text-xs font-semibold text-slate-500 uppercase">Rol</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-slate-500 uppercase">Creado</th>
                    <th class="px-6 py-3 text-center text-xs font-semibold text-slate-500 uppercase">Acciones</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($usuarios as $usuario)
                    <tr class="hover:bg-slate-50">
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded-full flex items-center justify-center text-white text-xs font-bold {{ $usuario->rol === 'admin' ? 'bg-slate-800' : 'bg-emerald-500' }}">
                                    {{ substr($usuario->nombre, 0, 1) }}
                                </div>
                                <span class="font-medium text-slate-800">{{ $usuario->nombre }}</span>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-sm text-slate-600">{{ $usuario->email }}</td>
                        <td class="px-6 py-4 text-center">
                            <span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-medium {{ $usuario->rol === 'admin' ? 'bg-slate-100 text-slate-700' : 'bg-emerald-50 text-emerald-700' }}">
                                {{ ucfirst($usuario->rol) }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-sm text-slate-500">{{ $usuario->created_at->format('d/m/Y') }}</td>
                        <td class="px-6 py-4">
                            <div class="flex justify-center gap-2">
                                <a href="{{ route('admin.usuarios.edit', $usuario) }}"
                                   class="p-2 text-slate-400 hover:text-blue-600 hover:bg-blue-50 rounded-lg transition-colors">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                    </svg>
                                </a>
                                @if($usuario->id !== auth()->id())
                                    <form id="delete-usuario-{{ $usuario->id }}" action="{{ route('admin.usuarios.destroy', $usuario) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                    </form>
                                    <button @click="$dispatch('confirm-delete', { formId: 'delete-usuario-{{ $usuario->id }}', message: '¿Estas seguro de eliminar a {{ $usuario->nombre }}? Esta accion no se puede deshacer.' })"
                                            class="p-2 text-slate-400 hover:text-red-600 hover:bg-red-50 rounded-lg transition-colors">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                        </svg>
                                    </button>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-6 py-8 text-center text-slate-500">
                            No hay usuarios registrados
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($usuarios->hasPages())
        <div class="mt-4">
            {{ $usuarios->links() }}
        </div>
    @endif
</div>
@endsection
