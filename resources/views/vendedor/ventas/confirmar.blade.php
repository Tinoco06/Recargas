@extends('layouts.vendedor')

@section('title', 'Confirmar Venta')

@php
    $color = $producto->operadora->nombre === 'Tigo' ? '#00367A' : '#E31D27';
    $ganancia = $producto->precio_venta - $producto->costo;
    $esTigo = $producto->operadora->nombre === 'Tigo';
@endphp

@section('main')
<div class="space-y-6">
    <div>
        <a href="{{ route('vendedor.ventas.productos', $producto->operadora) }}" class="text-slate-500 hover:text-slate-700 text-sm flex items-center gap-1">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
            </svg>
            Cambiar producto
        </a>
    </div>

    <div class="max-w-md mx-auto">
        {{-- Producto seleccionado --}}
        <div class="rounded-2xl p-6 mb-6 text-white" style="background-color: {{ $color }}">
            <p class="text-white/70 text-sm">{{ $producto->operadora->nombre }}</p>
            <p class="font-bold text-xl mt-1">{{ $producto->nombre }}</p>
            @if($producto->descripcion)
                <p class="text-white/80 text-sm">{{ $producto->descripcion }}</p>
            @endif
        </div>

        {{-- Formulario --}}
        <form action="{{ route('vendedor.ventas.store') }}" method="POST" class="space-y-4">
            @csrf
            <input type="hidden" name="producto_id" value="{{ $producto->id }}">

            <div>
                <label for="numero_cliente" class="block text-sm font-medium text-slate-700 mb-2">
                    Número del cliente
                </label>
                <input type="text"
                       inputmode="numeric"
                       name="numero_cliente"
                       id="numero_cliente"
                       value="{{ old('numero_cliente') }}"
                       placeholder="{{ $esTigo ? '9XXXXXXX' : '3XXXXXXX' }}"
                       maxlength="8"
                       pattern="{{ $esTigo ? '9\d{7}' : '[38]\d{7}' }}"
                       title="{{ $esTigo ? '8 digitos, debe comenzar con 9' : '8 digitos, debe comenzar con 3 o 8' }}"
                       oninput="this.value = this.value.replace(/\D/g, '')"
                       required
                       class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 outline-none text-lg font-mono @error('numero_cliente') border-red-500 @enderror">
                @error('numero_cliente')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Resumen --}}
            <div class="bg-slate-50 rounded-xl p-4 space-y-2">
                <div class="flex justify-between text-sm">
                    <span class="text-slate-500">Precio de venta</span>
                    <span class="font-semibold text-slate-800">L {{ number_format($producto->precio_venta, 2) }}</span>
                </div>
                <div class="flex justify-between text-sm">
                    <span class="text-slate-500">Tu ganancia</span>
                    <span class="font-semibold text-emerald-600">+L {{ number_format($ganancia, 2) }}</span>
                </div>
                <div class="flex justify-between text-sm border-t border-slate-200 pt-2 mt-2">
                    <span class="text-slate-500">Saldo {{ $producto->operadora->nombre }}</span>
                    <span class="font-semibold {{ $saldoSuficiente ? 'text-slate-800' : 'text-red-600' }}">L {{ number_format($saldo, 2) }}</span>
                </div>
            </div>

            @if(!$saldoSuficiente)
                <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl text-sm">
                    Saldo insuficiente en {{ $producto->operadora->nombre }}. Necesitas L {{ number_format($producto->costo, 2) }} pero solo hay L {{ number_format($saldo, 2) }} disponible.
                </div>
            @endif

            <button type="submit"
                    {{ !$saldoSuficiente ? 'disabled' : '' }}
                    class="w-full py-4 rounded-xl font-semibold text-white transition-all {{ $saldoSuficiente ? 'bg-emerald-500 hover:bg-emerald-600' : 'bg-slate-300 cursor-not-allowed' }}">
                Confirmar Venta
            </button>
        </form>
    </div>
</div>
@endsection
