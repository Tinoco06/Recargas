@extends('layouts.admin')

@section('title', isset($producto) ? 'Editar Producto' : 'Nuevo Producto')

@section('main')
<div class="space-y-6">
    <div>
        <a href="{{ route('admin.productos.index') }}" class="text-slate-500 hover:text-slate-700 text-sm flex items-center gap-1">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
            </svg>
            Volver a productos
        </a>
        <h2 class="text-xl font-semibold text-slate-800 mt-2">
            {{ isset($producto) ? 'Editar Producto' : 'Nuevo Producto' }}
        </h2>
    </div>

    <div class="max-w-lg">
        <form action="{{ isset($producto) ? route('admin.productos.update', $producto) : route('admin.productos.store') }}" 
              method="POST" 
              class="space-y-4"
              x-data="{ costo: {{ old('costo', $producto->costo ?? '') ?: 0 }}, precioVenta: {{ old('precio_venta', $producto->precio_venta ?? '') ?: 0 }} }">
            @csrf
            @if(isset($producto))
                @method('PUT')
            @endif

            <div>
                <label for="operadora_id" class="block text-sm font-medium text-slate-700 mb-2">Operadora</label>
                <select name="operadora_id" 
                        id="operadora_id" 
                        required
                        class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:border-emerald-500 outline-none @error('operadora_id') border-red-500 @enderror">
                    <option value="">Seleccionar operadora</option>
                    @foreach($operadoras as $operadora)
                        <option value="{{ $operadora->id }}" {{ old('operadora_id', $producto->operadora_id ?? '') == $operadora->id ? 'selected' : '' }}>
                            {{ $operadora->nombre }}
                        </option>
                    @endforeach
                </select>
                @error('operadora_id')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="nombre" class="block text-sm font-medium text-slate-700 mb-2">Nombre del producto</label>
                <input type="text" 
                       name="nombre" 
                       id="nombre"
                       value="{{ old('nombre', $producto->nombre ?? '') }}"
                       placeholder="Ej: Super Recarga $10"
                       required
                       class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:border-emerald-500 outline-none @error('nombre') border-red-500 @enderror">
                @error('nombre')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="descripcion" class="block text-sm font-medium text-slate-700 mb-2">Descripción (opcional)</label>
                <input type="text" 
                       name="descripcion" 
                       id="descripcion"
                       value="{{ old('descripcion', $producto->descripcion ?? '') }}"
                       placeholder="Ej: 20GB + 350 min"
                       class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:border-emerald-500 outline-none">
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label for="costo" class="block text-sm font-medium text-slate-700 mb-2">Costo (compra)</label>
                    <div class="relative">
                        <span class="absolute left-4 top-1/2 -translate-y-1/2 text-slate-400">L</span>
                        <input type="number"
                               name="costo"
                               id="costo"
                               x-model.number="costo"
                               placeholder="0.00"
                               step="0.01"
                               min="0"
                               required
                               class="w-full pl-10 pr-4 py-3 rounded-xl border border-slate-200 focus:border-emerald-500 outline-none @error('costo') border-red-500 @enderror">
                    </div>
                    @error('costo')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="precio_venta" class="block text-sm font-medium text-slate-700 mb-2">Precio de venta</label>
                    <div class="relative">
                        <span class="absolute left-4 top-1/2 -translate-y-1/2 text-slate-400">L</span>
                        <input type="number"
                               name="precio_venta"
                               id="precio_venta"
                               x-model.number="precioVenta"
                               placeholder="0.00"
                               step="0.01"
                               min="0"
                               required
                               class="w-full pl-10 pr-4 py-3 rounded-xl border border-slate-200 focus:border-emerald-500 outline-none @error('precio_venta') border-red-500 @enderror">
                    </div>
                    @error('precio_venta')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            {{-- Preview de ganancia --}}
            <div x-show="costo > 0 && precioVenta > 0 && precioVenta > costo" class="bg-emerald-50 border border-emerald-200 rounded-xl p-4">
                <div class="flex justify-between">
                    <span class="text-emerald-700">Ganancia por venta:</span>
                    <span class="text-emerald-700 font-bold">
                        L <span x-text="(precioVenta - costo).toFixed(2)"></span>
                    </span>
                </div>
            </div>

            {{-- Alerta ganancia negativa --}}
            <div x-show="costo > 0 && precioVenta > 0 && precioVenta <= costo" class="bg-red-50 border border-red-200 rounded-xl p-4">
                <p class="text-red-700 text-sm font-medium">El precio de venta debe ser mayor al costo para generar ganancia.</p>
            </div>

            <div class="flex gap-3 pt-4">
                <button type="submit"
                        :disabled="precioVenta <= costo || costo <= 0 || precioVenta <= 0"
                        :class="(precioVenta <= costo || costo <= 0 || precioVenta <= 0) ? 'bg-slate-300 cursor-not-allowed' : 'bg-emerald-500 hover:bg-emerald-600'"
                        class="flex-1 py-3 rounded-xl font-semibold text-white">
                    {{ isset($producto) ? 'Guardar Cambios' : 'Crear Producto' }}
                </button>
                <a href="{{ route('admin.productos.index') }}"
                   class="px-6 py-3 rounded-xl font-semibold text-slate-600 bg-slate-100 hover:bg-slate-200">
                    Cancelar
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
