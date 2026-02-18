@extends('layouts.admin')

@section('title', 'Dashboard - Admin')

@section('main')
<div class="space-y-6">
    {{-- Saldo disponible --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        @foreach($operadoras as $operadora)
            @php
                $color = $operadora->nombre === 'Tigo' ? '#00367A' : '#E31D27';
                $saldo = $saldos[$operadora->id] ?? 0;
            @endphp
            <div class="rounded-2xl p-6 text-white shadow-lg relative overflow-hidden" style="background-color: {{ $color }}">
                <div class="absolute top-0 right-0 w-32 h-32 bg-white/10 rounded-full -mr-10 -mt-10"></div>
                <div class="relative">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-white/70 text-sm font-medium">Saldo Disponible</p>
                            <p class="text-3xl font-black mt-1">{{ $operadora->nombre }}</p>
                        </div>
                        <div class="text-right">
                            <p class="text-3xl font-bold">L {{ number_format($saldo, 2) }}</p>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    {{-- KPIs --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white rounded-2xl p-5 border border-slate-200">
            <p class="text-slate-500 text-sm">Total Ventas</p>
            <p class="text-2xl font-bold text-slate-800 mt-1">L {{ number_format($totalVentas, 2) }}</p>
            <p class="text-xs text-slate-400 mt-1">{{ $cantidadVentas }} transacciones</p>
        </div>
        
        <div class="bg-gradient-to-br from-emerald-50 to-green-50 rounded-2xl p-5 border border-emerald-200">
            <p class="text-emerald-700 text-sm">Ganancias Totales</p>
            <p class="text-2xl font-bold text-emerald-600 mt-1">L {{ number_format($totalGanancias, 2) }}</p>
        </div>
        
        <div class="bg-white rounded-2xl p-5 border border-slate-200">
            <div class="flex items-center gap-2">
                <div class="w-3 h-3 rounded-full" style="background-color: #00367A"></div>
                <p class="text-slate-500 text-sm">Ventas Tigo</p>
            </div>
            <p class="text-2xl font-bold text-slate-800 mt-1">L {{ number_format($ventasTigo, 2) }}</p>
        </div>
        
        <div class="bg-white rounded-2xl p-5 border border-slate-200">
            <div class="flex items-center gap-2">
                <div class="w-3 h-3 rounded-full" style="background-color: #E31D27"></div>
                <p class="text-slate-500 text-sm">Ventas Claro</p>
            </div>
            <p class="text-2xl font-bold text-slate-800 mt-1">L {{ number_format($ventasClaro, 2) }}</p>
        </div>
    </div>

    {{-- Gráfico de ventas por día --}}
    <div class="bg-white rounded-2xl p-6 border border-slate-200">
        <h3 class="font-semibold text-slate-800 mb-4">Ventas de la Semana</h3>
        <div class="flex items-end gap-2 h-40">
            @foreach($ventasSemana as $dia)
                <div class="flex-1 flex flex-col items-center gap-2">
                    <div class="w-full flex gap-0.5" style="height: {{ $dia['porcentaje'] }}%">
                        <div class="flex-1 rounded-t-sm" style="height: {{ $dia['tigo_pct'] }}%; background-color: #00367A"></div>
                        <div class="flex-1 rounded-t-sm" style="height: {{ $dia['claro_pct'] }}%; background-color: #E31D27"></div>
                    </div>
                    <span class="text-xs text-slate-400">{{ $dia['label'] }}</span>
                </div>
            @endforeach
        </div>
        <div class="flex justify-center gap-6 mt-4">
            <div class="flex items-center gap-2">
                <div class="w-3 h-3 rounded-sm" style="background-color: #00367A"></div>
                <span class="text-sm text-slate-500">Tigo</span>
            </div>
            <div class="flex items-center gap-2">
                <div class="w-3 h-3 rounded-sm" style="background-color: #E31D27"></div>
                <span class="text-sm text-slate-500">Claro</span>
            </div>
        </div>
    </div>
</div>
@endsection
