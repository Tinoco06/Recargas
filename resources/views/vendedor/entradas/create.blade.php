@extends('layouts.vendedor')

@section('title', 'Entrada de Saldo')

@section('main')
<div class="space-y-6">
    <h2 class="text-xl font-semibold text-slate-800">Entrada de Saldo</h2>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        @foreach($operadoras as $operadora)
            @php
                $color = $operadora->nombre === 'Tigo' ? '#00367A' : '#E31D27';
                $saldo = $saldos[$operadora->id] ?? 0;
            @endphp
            <a href="{{ route('vendedor.entradas.form', $operadora) }}"
               class="text-white rounded-2xl p-6 shadow-lg transition-all hover:scale-102 text-left block"
               style="background-color: {{ $color }}">
                <p class="text-white/70 text-sm">Agregar saldo a</p>
                <p class="text-2xl font-black mt-1">{{ $operadora->nombre }}</p>
                <p class="text-white/80 text-sm mt-3">Saldo actual: L {{ number_format($saldo, 2) }}</p>
            </a>
        @endforeach
    </div>
</div>
@endsection
