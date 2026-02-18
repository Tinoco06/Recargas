@extends('layouts.admin')

@section('title', 'Reportes - Admin')

@section('main')
<div class="space-y-6">
    <h2 class="text-xl font-semibold text-slate-800">Reportes</h2>

    {{-- Filtros con botones rapidos --}}
    <div class="bg-white rounded-2xl p-6 border border-slate-200">
        <form action="{{ route('admin.reportes') }}" method="GET" x-data="{
            fechaInicio: '{{ $fechaInicio }}',
            fechaFin: '{{ $fechaFin }}',
            setRango(inicio, fin) {
                this.fechaInicio = inicio;
                this.fechaFin = fin;
                this.$nextTick(() => this.$root.submit());
            }
        }">
            <div class="flex flex-wrap gap-2 mb-4">
                <button type="button"
                        @click="setRango('{{ now()->format('Y-m-d') }}', '{{ now()->format('Y-m-d') }}')"
                        class="px-3 py-1.5 rounded-lg text-xs font-medium transition-colors {{ $fechaInicio === now()->format('Y-m-d') && $fechaFin === now()->format('Y-m-d') ? 'bg-slate-800 text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                    Hoy
                </button>
                <button type="button"
                        @click="setRango('{{ now()->startOfWeek()->format('Y-m-d') }}', '{{ now()->format('Y-m-d') }}')"
                        class="px-3 py-1.5 rounded-lg text-xs font-medium transition-colors {{ $fechaInicio === now()->startOfWeek()->format('Y-m-d') && $fechaFin === now()->format('Y-m-d') ? 'bg-slate-800 text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                    Esta Semana
                </button>
                <button type="button"
                        @click="setRango('{{ now()->startOfMonth()->format('Y-m-d') }}', '{{ now()->format('Y-m-d') }}')"
                        class="px-3 py-1.5 rounded-lg text-xs font-medium transition-colors {{ $fechaInicio === now()->startOfMonth()->format('Y-m-d') && $fechaFin === now()->format('Y-m-d') ? 'bg-slate-800 text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                    Este Mes
                </button>
                <button type="button"
                        @click="setRango('{{ now()->subMonth()->startOfMonth()->format('Y-m-d') }}', '{{ now()->subMonth()->endOfMonth()->format('Y-m-d') }}')"
                        class="px-3 py-1.5 rounded-lg text-xs font-medium transition-colors {{ $fechaInicio === now()->subMonth()->startOfMonth()->format('Y-m-d') && $fechaFin === now()->subMonth()->endOfMonth()->format('Y-m-d') ? 'bg-slate-800 text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                    Mes Anterior
                </button>
            </div>

            <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
                <div>
                    <label class="block text-sm text-slate-500 mb-1">Fecha inicio</label>
                    <input type="date"
                           name="fecha_inicio"
                           x-model="fechaInicio"
                           class="w-full px-3 py-2 rounded-lg border border-slate-200 text-sm">
                </div>
                <div>
                    <label class="block text-sm text-slate-500 mb-1">Fecha fin</label>
                    <input type="date"
                           name="fecha_fin"
                           x-model="fechaFin"
                           class="w-full px-3 py-2 rounded-lg border border-slate-200 text-sm">
                </div>
                <div>
                    <label class="block text-sm text-slate-500 mb-1">Operadora</label>
                    <select name="operadora" class="w-full px-3 py-2 rounded-lg border border-slate-200 text-sm">
                        <option value="">Todas</option>
                        @foreach($operadoras as $operadora)
                            <option value="{{ $operadora->id }}" {{ request('operadora') == $operadora->id ? 'selected' : '' }}>
                                {{ $operadora->nombre }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="flex items-end">
                    <button type="submit" class="w-full px-4 py-2 bg-slate-800 text-white rounded-lg text-sm font-medium hover:bg-slate-700">
                        Generar Reporte
                    </button>
                </div>
            </div>
        </form>
    </div>

    {{-- KPIs con contexto --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white rounded-2xl p-5 border border-slate-200">
            <div class="flex items-center justify-between">
                <p class="text-slate-500 text-sm">Total Ventas</p>
                <div class="w-8 h-8 rounded-lg bg-blue-50 flex items-center justify-center">
                    <svg class="w-4 h-4 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
            </div>
            <p class="text-2xl font-bold text-slate-800 mt-2">L {{ number_format($totalVentas, 2) }}</p>
            <p class="text-xs text-slate-400 mt-1">Ticket promedio: L {{ number_format($ticketPromedio, 2) }}</p>
        </div>

        <div class="bg-gradient-to-br from-emerald-50 to-green-50 rounded-2xl p-5 border border-emerald-200">
            <div class="flex items-center justify-between">
                <p class="text-emerald-700 text-sm">Ganancia Neta</p>
                <div class="w-8 h-8 rounded-lg bg-emerald-100 flex items-center justify-center">
                    <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/>
                    </svg>
                </div>
            </div>
            <p class="text-2xl font-bold text-emerald-600 mt-2">L {{ number_format($totalGanancias, 2) }}</p>
            <p class="text-xs text-emerald-500 mt-1">Margen: {{ number_format($margenPorcentaje, 1) }}%</p>
        </div>

        <div class="bg-white rounded-2xl p-5 border border-slate-200">
            <div class="flex items-center justify-between">
                <p class="text-slate-500 text-sm">Transacciones</p>
                <div class="w-8 h-8 rounded-lg bg-violet-50 flex items-center justify-center">
                    <svg class="w-4 h-4 text-violet-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                    </svg>
                </div>
            </div>
            <p class="text-2xl font-bold text-slate-800 mt-2">{{ $cantidadVentas }}</p>
            <p class="text-xs text-slate-400 mt-1">~{{ number_format($promedioDiario, 1) }} ventas/dia</p>
        </div>

        <div class="bg-white rounded-2xl p-5 border border-slate-200">
            <div class="flex items-center justify-between">
                <p class="text-slate-500 text-sm">Ganancia Promedio</p>
                <div class="w-8 h-8 rounded-lg bg-amber-50 flex items-center justify-center">
                    <svg class="w-4 h-4 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/>
                    </svg>
                </div>
            </div>
            <p class="text-2xl font-bold text-slate-800 mt-2">L {{ number_format($gananciaPromedio, 2) }}</p>
            <p class="text-xs text-slate-400 mt-1">por cada recarga vendida</p>
        </div>
    </div>

    {{-- Grafico de tendencia diaria --}}
    <div class="bg-white rounded-2xl p-6 border border-slate-200">
        <div class="flex items-center justify-between mb-6">
            <h3 class="font-semibold text-slate-800">Tendencia de Ventas</h3>
            <div class="flex items-center gap-4">
                @foreach($operadoras as $operadora)
                    @php $color = $operadora->nombre === 'Tigo' ? '#00367A' : '#E31D27'; @endphp
                    <div class="flex items-center gap-1.5">
                        <div class="w-3 h-3 rounded-sm" style="background-color: {{ $color }}"></div>
                        <span class="text-xs text-slate-500">{{ $operadora->nombre }}</span>
                    </div>
                @endforeach
            </div>
        </div>

        @if(count($ventasDiarias) > 0 && $maxVentaDia > 0)
            {{-- Eje Y referencia --}}
            <div class="relative">
                <div class="absolute left-0 top-0 h-full flex flex-col justify-between text-[10px] text-slate-400 -ml-1 pr-2" style="width: 60px;">
                    <span>L {{ number_format($maxVentaDia, 0) }}</span>
                    <span>L {{ number_format($maxVentaDia * 0.5, 0) }}</span>
                    <span class="mb-6">L 0</span>
                </div>

                <div class="ml-14">
                    {{-- Lineas guia horizontales --}}
                    <div class="relative h-48 border-b border-slate-100">
                        <div class="absolute inset-0 flex flex-col justify-between pointer-events-none">
                            <div class="border-t border-dashed border-slate-100"></div>
                            <div class="border-t border-dashed border-slate-100"></div>
                            <div></div>
                        </div>

                        {{-- Barras --}}
                        <div class="absolute inset-0 flex items-end gap-[3px] px-1">
                            @foreach($ventasDiarias as $dia)
                                @php
                                    $tigoMonto = $dia['Tigo'] ?? 0;
                                    $claroMonto = $dia['Claro'] ?? 0;
                                    $tigoPct = $maxVentaDia > 0 ? ($tigoMonto / $maxVentaDia) * 100 : 0;
                                    $claroPct = $maxVentaDia > 0 ? ($claroMonto / $maxVentaDia) * 100 : 0;
                                @endphp
                                <div class="flex-1 flex gap-[1px] items-end h-full group relative">
                                    {{-- Tooltip --}}
                                    <div class="absolute -top-16 left-1/2 -translate-x-1/2 bg-slate-800 text-white text-[10px] rounded-lg px-2.5 py-1.5 hidden group-hover:block z-10 whitespace-nowrap shadow-lg">
                                        <p class="font-medium">{{ $dia['fecha'] }}</p>
                                        @if($tigoMonto > 0)<p>Tigo: L {{ number_format($tigoMonto, 0) }}</p>@endif
                                        @if($claroMonto > 0)<p>Claro: L {{ number_format($claroMonto, 0) }}</p>@endif
                                        <p class="font-medium border-t border-slate-600 mt-0.5 pt-0.5">Total: L {{ number_format($dia['total'], 0) }}</p>
                                    </div>
                                    <div class="flex-1 rounded-t transition-all duration-300 hover:opacity-80 min-h-[2px]"
                                         style="height: {{ $tigoPct }}%; background-color: #00367A;"></div>
                                    <div class="flex-1 rounded-t transition-all duration-300 hover:opacity-80 min-h-[2px]"
                                         style="height: {{ $claroPct }}%; background-color: #E31D27;"></div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    {{-- Labels del eje X --}}
                    <div class="flex gap-[3px] px-1 mt-2">
                        @foreach($ventasDiarias as $index => $dia)
                            <div class="flex-1 text-center">
                                @if(count($ventasDiarias) <= 15 || $index % 2 === 0)
                                    <span class="text-[10px] text-slate-400">{{ $dia['label'] }}</span>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        @else
            <div class="h-48 flex items-center justify-center">
                <p class="text-slate-400 text-sm">No hay ventas en este periodo</p>
            </div>
        @endif
    </div>

    {{-- Distribucion por operadora --}}
    @php
        $totalVentasOps = collect($ventasPorOperadora)->sum('total');
        $totalGananciaOps = collect($ventasPorOperadora)->sum('ganancia');
        $totalCantidadOps = collect($ventasPorOperadora)->sum('cantidad');
    @endphp
    <div class="bg-white rounded-2xl p-6 border border-slate-200">
        <h3 class="font-semibold text-slate-800 mb-6">Distribucion por Operadora</h3>

        <div class="space-y-6">
            {{-- Por ventas --}}
            <div>
                <div class="flex items-center justify-between mb-2">
                    <span class="text-sm text-slate-600 font-medium">Ventas</span>
                    <span class="text-sm text-slate-400">L {{ number_format($totalVentasOps, 2) }}</span>
                </div>
                <div class="flex h-8 rounded-xl overflow-hidden bg-slate-100">
                    @foreach($operadoras as $operadora)
                        @php
                            $color = $operadora->nombre === 'Tigo' ? '#00367A' : '#E31D27';
                            $ventasOp = $ventasPorOperadora[$operadora->id] ?? ['total' => 0, 'ganancia' => 0, 'cantidad' => 0];
                            $pct = $totalVentasOps > 0 ? ($ventasOp['total'] / $totalVentasOps) * 100 : 0;
                        @endphp
                        @if($pct > 0)
                            <div class="flex items-center justify-center text-white text-xs font-medium transition-all duration-500 relative group"
                                 style="width: {{ $pct }}%; background-color: {{ $color }};">
                                @if($pct > 15)
                                    {{ $operadora->nombre }} {{ number_format($pct, 0) }}%
                                @endif
                            </div>
                        @endif
                    @endforeach
                </div>
                <div class="flex justify-between mt-1.5">
                    @foreach($operadoras as $operadora)
                        @php
                            $color = $operadora->nombre === 'Tigo' ? '#00367A' : '#E31D27';
                            $ventasOp = $ventasPorOperadora[$operadora->id] ?? ['total' => 0];
                        @endphp
                        <span class="text-xs text-slate-400">
                            <span class="inline-block w-2 h-2 rounded-full mr-1" style="background-color: {{ $color }}"></span>
                            {{ $operadora->nombre }}: L {{ number_format($ventasOp['total'], 2) }}
                        </span>
                    @endforeach
                </div>
            </div>

            {{-- Por ganancias --}}
            <div>
                <div class="flex items-center justify-between mb-2">
                    <span class="text-sm text-slate-600 font-medium">Ganancias</span>
                    <span class="text-sm text-slate-400">L {{ number_format($totalGananciaOps, 2) }}</span>
                </div>
                <div class="flex h-8 rounded-xl overflow-hidden bg-slate-100">
                    @foreach($operadoras as $operadora)
                        @php
                            $color = $operadora->nombre === 'Tigo' ? '#00367A' : '#E31D27';
                            $ventasOp = $ventasPorOperadora[$operadora->id] ?? ['ganancia' => 0];
                            $pct = $totalGananciaOps > 0 ? ($ventasOp['ganancia'] / $totalGananciaOps) * 100 : 0;
                        @endphp
                        @if($pct > 0)
                            <div class="flex items-center justify-center text-white text-xs font-medium transition-all duration-500"
                                 style="width: {{ $pct }}%; background-color: {{ $color }};">
                                @if($pct > 15)
                                    {{ $operadora->nombre }} {{ number_format($pct, 0) }}%
                                @endif
                            </div>
                        @endif
                    @endforeach
                </div>
                <div class="flex justify-between mt-1.5">
                    @foreach($operadoras as $operadora)
                        @php
                            $color = $operadora->nombre === 'Tigo' ? '#00367A' : '#E31D27';
                            $ventasOp = $ventasPorOperadora[$operadora->id] ?? ['ganancia' => 0];
                        @endphp
                        <span class="text-xs text-slate-400">
                            <span class="inline-block w-2 h-2 rounded-full mr-1" style="background-color: {{ $color }}"></span>
                            {{ $operadora->nombre }}: L {{ number_format($ventasOp['ganancia'], 2) }}
                        </span>
                    @endforeach
                </div>
            </div>

            {{-- Por transacciones --}}
            <div>
                <div class="flex items-center justify-between mb-2">
                    <span class="text-sm text-slate-600 font-medium">Transacciones</span>
                    <span class="text-sm text-slate-400">{{ $totalCantidadOps }} ventas</span>
                </div>
                <div class="flex h-8 rounded-xl overflow-hidden bg-slate-100">
                    @foreach($operadoras as $operadora)
                        @php
                            $color = $operadora->nombre === 'Tigo' ? '#00367A' : '#E31D27';
                            $ventasOp = $ventasPorOperadora[$operadora->id] ?? ['cantidad' => 0];
                            $pct = $totalCantidadOps > 0 ? ($ventasOp['cantidad'] / $totalCantidadOps) * 100 : 0;
                        @endphp
                        @if($pct > 0)
                            <div class="flex items-center justify-center text-white text-xs font-medium transition-all duration-500"
                                 style="width: {{ $pct }}%; background-color: {{ $color }};">
                                @if($pct > 15)
                                    {{ $operadora->nombre }} {{ number_format($pct, 0) }}%
                                @endif
                            </div>
                        @endif
                    @endforeach
                </div>
                <div class="flex justify-between mt-1.5">
                    @foreach($operadoras as $operadora)
                        @php
                            $color = $operadora->nombre === 'Tigo' ? '#00367A' : '#E31D27';
                            $ventasOp = $ventasPorOperadora[$operadora->id] ?? ['cantidad' => 0];
                        @endphp
                        <span class="text-xs text-slate-400">
                            <span class="inline-block w-2 h-2 rounded-full mr-1" style="background-color: {{ $color }}"></span>
                            {{ $operadora->nombre }}: {{ $ventasOp['cantidad'] }} ventas
                        </span>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    {{-- Top productos con barras visuales --}}
    <div class="bg-white rounded-2xl p-6 border border-slate-200">
        <h3 class="font-semibold text-slate-800 mb-4">Productos Mas Vendidos</h3>
        <div class="space-y-3">
            @forelse($topProductos as $index => $item)
                @php
                    $color = $item->producto->operadora->nombre === 'Tigo' ? '#00367A' : '#E31D27';
                    $barPct = ($item->cantidad / $maxTopCantidad) * 100;
                @endphp
                <div class="flex items-center gap-3">
                    <span class="text-slate-400 font-medium w-5 text-sm text-right">#{{ $index + 1 }}</span>
                    <div class="flex-1">
                        <div class="flex items-center justify-between mb-1">
                            <div class="flex items-center gap-2">
                                <div class="w-2 h-2 rounded-full" style="background-color: {{ $color }}"></div>
                                <span class="text-sm font-medium text-slate-800">{{ $item->producto->nombre }}</span>
                            </div>
                            <div class="flex items-center gap-3">
                                <span class="text-xs text-slate-500">{{ $item->cantidad }} ventas</span>
                                <span class="text-xs font-semibold text-emerald-600">+L {{ number_format($item->ganancia_total, 2) }}</span>
                            </div>
                        </div>
                        <div class="h-2 rounded-full bg-slate-100 overflow-hidden">
                            <div class="h-full rounded-full transition-all duration-500"
                                 style="width: {{ $barPct }}%; background-color: {{ $color }}; opacity: 0.7;"></div>
                        </div>
                    </div>
                </div>
            @empty
                <p class="text-slate-500 text-center py-4">No hay datos para mostrar</p>
            @endforelse
        </div>
    </div>
</div>
@endsection
