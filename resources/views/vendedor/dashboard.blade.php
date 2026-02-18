@extends('layouts.vendedor')

@section('title', 'Inicio - Vendedor')

@section('main')
<div class="space-y-6">
    {{-- Saldo Disponible --}}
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
                            <a href="{{ route('vendedor.entradas.create', ['operadora' => $operadora->id]) }}" 
                               class="mt-2 text-xs bg-white/20 hover:bg-white/30 px-3 py-1 rounded-full transition-colors inline-block">
                                + Agregar saldo
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    {{-- KPIs del día --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white rounded-2xl p-5 border border-slate-200">
            <p class="text-slate-500 text-sm">Ventas Hoy</p>
            <p class="text-2xl font-bold text-slate-800 mt-1">L {{ number_format($ventasHoy, 2) }}</p>
            <p class="text-xs text-slate-400 mt-1">{{ $cantidadVentasHoy }} transacciones</p>
        </div>
        
        <div class="bg-gradient-to-br from-emerald-50 to-green-50 rounded-2xl p-5 border border-emerald-200">
            <p class="text-emerald-700 text-sm">Ganancia Hoy</p>
            <p class="text-2xl font-bold text-emerald-600 mt-1">L {{ number_format($gananciaHoy, 2) }}</p>
            <p class="text-xs text-emerald-500 mt-1">Tu comisión del día</p>
        </div>
        
        <div class="bg-white rounded-2xl p-5 border border-slate-200">
            <div class="flex items-center gap-2">
                <div class="w-3 h-3 rounded-full" style="background-color: #00367A"></div>
                <p class="text-slate-500 text-sm">Tigo</p>
            </div>
            <p class="text-2xl font-bold text-slate-800 mt-1">L {{ number_format($ventasTigoHoy, 2) }}</p>
        </div>
        
        <div class="bg-white rounded-2xl p-5 border border-slate-200">
            <div class="flex items-center gap-2">
                <div class="w-3 h-3 rounded-full" style="background-color: #E31D27"></div>
                <p class="text-slate-500 text-sm">Claro</p>
            </div>
            <p class="text-2xl font-bold text-slate-800 mt-1">L {{ number_format($ventasClaroHoy, 2) }}</p>
        </div>
    </div>

    {{-- Últimas ventas --}}
    <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100 flex justify-between items-center">
            <h3 class="font-semibold text-slate-800">Últimas Ventas</h3>
            <a href="{{ route('vendedor.ventas.index') }}" class="text-sm text-emerald-600 hover:text-emerald-700 font-medium">
                Ver todas →
            </a>
        </div>
        <div class="divide-y divide-slate-100">
            @forelse($ultimasVentas as $venta)
                @php
                    $color = $venta->producto->operadora->nombre === 'Tigo' ? '#00367A' : '#E31D27';
                @endphp
                <div class="px-6 py-4 flex items-center justify-between">
                    <div class="flex items-center gap-4">
                        <div class="w-10 h-10 rounded-xl flex items-center justify-center text-white text-xs font-bold" style="background-color: {{ $color }}">
                            {{ substr($venta->producto->operadora->nombre, 0, 1) }}
                        </div>
                        <div>
                            <p class="font-medium text-slate-800">{{ $venta->producto->nombre }}</p>
                            <p class="text-sm text-slate-500">{{ $venta->numero_cliente }} · {{ $venta->created_at->format('H:i') }}</p>
                        </div>
                    </div>
                    <div class="text-right">
                        <p class="font-semibold text-slate-800">L {{ number_format($venta->precio_venta, 2) }}</p>
                        <p class="text-sm text-emerald-600">+L {{ number_format($venta->ganancia, 2) }}</p>
                    </div>
                </div>
            @empty
                <div class="px-6 py-8 text-center text-slate-500">
                    No hay ventas registradas hoy
                </div>
            @endforelse
        </div>
    </div>
</div>
@endsection
