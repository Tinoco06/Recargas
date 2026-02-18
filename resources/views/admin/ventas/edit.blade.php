@extends('layouts.admin')

@section('title', 'Editar Venta')

@php
    $color = $venta->producto->operadora->nombre === 'Tigo' ? '#00367A' : '#E31D27';
    $esTigo = $venta->producto->operadora->nombre === 'Tigo';
@endphp

@section('main')
<div class="space-y-6">
    <div>
        <a href="{{ route('admin.ventas.index') }}" class="text-slate-500 hover:text-slate-700 text-sm flex items-center gap-1">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
            </svg>
            Volver a ventas
        </a>
        <h2 class="text-xl font-semibold text-slate-800 mt-2">Editar Venta</h2>
    </div>

    <div class="max-w-lg">
        {{-- Info del producto (solo lectura) --}}
        <div class="rounded-2xl p-5 mb-6 text-white" style="background-color: {{ $color }}">
            <p class="text-white/70 text-sm">{{ $venta->producto->operadora->nombre }}</p>
            <p class="font-bold text-lg">{{ $venta->producto->nombre }}</p>
            <p class="text-white/80 text-sm mt-1">Registrada: {{ $venta->created_at->format('d/m/Y H:i') }}</p>
        </div>

        <form action="{{ route('admin.ventas.update', $venta) }}" method="POST" class="space-y-4"
              x-data="{ costo: {{ old('costo', $venta->costo) ?: 0 }}, precioVenta: {{ old('precio_venta', $venta->precio_venta) ?: 0 }} }">
            @csrf
            @method('PUT')
            <input type="hidden" name="ganancia" :value="(precioVenta - costo).toFixed(2)">

            <div>
                <label for="numero_cliente" class="block text-sm font-medium text-slate-700 mb-2">Numero del cliente</label>
                <input type="text"
                       inputmode="numeric"
                       name="numero_cliente"
                       id="numero_cliente"
                       value="{{ old('numero_cliente', $venta->numero_cliente) }}"
                       maxlength="8"
                       pattern="{{ $esTigo ? '9\d{7}' : '[38]\d{7}' }}"
                       title="{{ $esTigo ? '8 digitos, debe comenzar con 9' : '8 digitos, debe comenzar con 3 o 8' }}"
                       oninput="this.value = this.value.replace(/\D/g, '')"
                       required
                       class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:border-emerald-500 outline-none text-lg font-mono @error('numero_cliente') border-red-500 @enderror">
                @error('numero_cliente')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label for="costo" class="block text-sm font-medium text-slate-700 mb-2">Costo</label>
                    <div class="relative">
                        <span class="absolute left-4 top-1/2 -translate-y-1/2 text-slate-400">L</span>
                        <input type="number"
                               name="costo"
                               id="costo"
                               x-model.number="costo"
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
                    <label for="precio_venta" class="block text-sm font-medium text-slate-700 mb-2">Precio Venta</label>
                    <div class="relative">
                        <span class="absolute left-4 top-1/2 -translate-y-1/2 text-slate-400">L</span>
                        <input type="number"
                               name="precio_venta"
                               id="precio_venta"
                               x-model.number="precioVenta"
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

            {{-- Ganancia calculada --}}
            <div x-show="costo > 0 && precioVenta > 0 && precioVenta > costo" class="bg-emerald-50 border border-emerald-200 rounded-xl p-4">
                <div class="flex justify-between">
                    <span class="text-emerald-700">Ganancia:</span>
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
                        :disabled="precioVenta <= costo"
                        :class="precioVenta <= costo ? 'bg-slate-300 cursor-not-allowed' : 'bg-emerald-500 hover:bg-emerald-600'"
                        class="flex-1 py-3 rounded-xl font-semibold text-white">
                    Guardar Cambios
                </button>
                <a href="{{ route('admin.ventas.index') }}"
                   class="px-6 py-3 rounded-xl font-semibold text-slate-600 bg-slate-100 hover:bg-slate-200">
                    Cancelar
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
