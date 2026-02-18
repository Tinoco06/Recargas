@extends('layouts.vendedor')

@section('title', 'Seleccionar Producto')

@php
    $color = $operadora->nombre === 'Tigo' ? '#00367A' : '#E31D27';
@endphp

@section('main')
<div class="space-y-6">
    <div>
        <a href="{{ route('vendedor.ventas.create') }}" class="text-slate-500 hover:text-slate-700 text-sm flex items-center gap-1">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
            </svg>
            Cambiar operadora
        </a>
        <h2 class="text-xl font-semibold text-slate-800 mt-2">Productos {{ $operadora->nombre }}</h2>
    </div>

    <div class="grid grid-cols-2 lg:grid-cols-3 gap-3">
        @foreach($productos as $producto)
            <a href="{{ route('vendedor.ventas.confirmar', $producto) }}"
               class="text-left p-4 rounded-xl border-2 border-slate-200 hover:border-slate-400 transition-all bg-white block">
                <p class="font-semibold text-slate-800">{{ $producto->nombre }}</p>
                @if($producto->descripcion)
                    <p class="text-slate-500 text-xs mt-1">{{ $producto->descripcion }}</p>
                @endif
                <div class="flex justify-between items-center mt-3">
                    <span class="font-bold" style="color: {{ $color }}">
                        L {{ number_format($producto->precio_venta, 2) }}
                    </span>
                    <span class="text-xs text-emerald-600 bg-emerald-50 px-2 py-1 rounded-full">
                        +L {{ number_format($producto->precio_venta - $producto->costo, 2) }}
                    </span>
                </div>
            </a>
        @endforeach
    </div>
</div>
@endsection
