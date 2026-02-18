@extends('layouts.admin')

@section('title', isset($usuario) ? 'Editar Usuario' : 'Nuevo Usuario')

@section('main')
<div class="space-y-6">
    <div>
        <a href="{{ route('admin.usuarios.index') }}" class="text-slate-500 hover:text-slate-700 text-sm flex items-center gap-1">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
            </svg>
            Volver a usuarios
        </a>
        <h2 class="text-xl font-semibold text-slate-800 mt-2">
            {{ isset($usuario) ? 'Editar Usuario' : 'Nuevo Usuario' }}
        </h2>
    </div>

    <div class="max-w-lg">
        <form action="{{ isset($usuario) ? route('admin.usuarios.update', $usuario) : route('admin.usuarios.store') }}"
              method="POST"
              class="space-y-4">
            @csrf
            @if(isset($usuario))
                @method('PUT')
            @endif

            <div>
                <label for="nombre" class="block text-sm font-medium text-slate-700 mb-2">Nombre</label>
                <input type="text"
                       name="nombre"
                       id="nombre"
                       value="{{ old('nombre', $usuario->nombre ?? '') }}"
                       required
                       class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:border-emerald-500 outline-none @error('nombre') border-red-500 @enderror">
                @error('nombre')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="email" class="block text-sm font-medium text-slate-700 mb-2">Email</label>
                <input type="email"
                       name="email"
                       id="email"
                       value="{{ old('email', $usuario->email ?? '') }}"
                       required
                       class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:border-emerald-500 outline-none @error('email') border-red-500 @enderror">
                @error('email')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="rol" class="block text-sm font-medium text-slate-700 mb-2">Rol</label>
                <select name="rol"
                        id="rol"
                        required
                        class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:border-emerald-500 outline-none @error('rol') border-red-500 @enderror">
                    <option value="vendedor" {{ old('rol', $usuario->rol ?? '') === 'vendedor' ? 'selected' : '' }}>Vendedor</option>
                    <option value="admin" {{ old('rol', $usuario->rol ?? '') === 'admin' ? 'selected' : '' }}>Administrador</option>
                </select>
                @error('rol')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password" class="block text-sm font-medium text-slate-700 mb-2">
                    Contraseña {{ isset($usuario) ? '(dejar vacío para no cambiar)' : '' }}
                </label>
                <input type="password"
                       name="password"
                       id="password"
                       {{ isset($usuario) ? '' : 'required' }}
                       class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:border-emerald-500 outline-none @error('password') border-red-500 @enderror">
                @error('password')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password_confirmation" class="block text-sm font-medium text-slate-700 mb-2">Confirmar contraseña</label>
                <input type="password"
                       name="password_confirmation"
                       id="password_confirmation"
                       class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:border-emerald-500 outline-none">
            </div>

            <div class="flex gap-3 pt-4">
                <button type="submit"
                        class="flex-1 py-3 rounded-xl font-semibold text-white bg-emerald-500 hover:bg-emerald-600">
                    {{ isset($usuario) ? 'Guardar Cambios' : 'Crear Usuario' }}
                </button>
                <a href="{{ route('admin.usuarios.index') }}"
                   class="px-6 py-3 rounded-xl font-semibold text-slate-600 bg-slate-100 hover:bg-slate-200">
                    Cancelar
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
