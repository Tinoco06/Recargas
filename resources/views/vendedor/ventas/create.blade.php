@extends('layouts.vendedor')

@section('title', 'Nueva Venta')

@section('main')
<div class="space-y-6">
    <h2 class="text-xl font-semibold text-slate-800">Nueva Venta</h2>

    {{-- Selección de operadora --}}
    <div class="grid grid-cols-2 gap-4">
        @foreach($operadoras as $operadora)
            @php
                $color = $operadora->nombre === 'Tigo' ? '#00367A' : '#E31D27';
                $saldo = $saldos[$operadora->id] ?? 0;
            @endphp
            <a href="{{ route('vendedor.ventas.productos', $operadora) }}"
               class="text-white rounded-2xl p-8 shadow-lg transition-all hover:scale-105 text-left block"
               style="background-color: {{ $color }}">
                <p class="text-3xl font-black">{{ $operadora->nombre }}</p>
                <p class="text-white/70 mt-2 text-sm">Saldo: L {{ number_format($saldo, 2) }}</p>
            </a>
        @endforeach
    </div>
</div>
@endsection
