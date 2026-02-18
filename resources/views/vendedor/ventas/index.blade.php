@extends('layouts.vendedor')

@section('title', 'Mis Ventas')

@section('main')
<div class="space-y-6">
    <h2 class="text-xl font-semibold text-slate-800">Mis Ventas</h2>

    <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden">
        <table class="w-full">
            <thead class="bg-slate-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-slate-500 uppercase">Fecha</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-slate-500 uppercase">Número</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-slate-500 uppercase">Producto</th>
                    <th class="px-6 py-3 text-right text-xs font-semibold text-slate-500 uppercase">Venta</th>
                    <th class="px-6 py-3 text-right text-xs font-semibold text-slate-500 uppercase">Ganancia</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($ventas as $venta)
                    @php
                        $color = $venta->producto->operadora->nombre === 'Tigo' ? '#00367A' : '#E31D27';
                    @endphp
                    <tr class="hover:bg-slate-50">
                        <td class="px-6 py-4 text-sm text-slate-600">
                            {{ $venta->created_at->format('d/m/Y H:i') }}
                        </td>
                        <td class="px-6 py-4 text-sm font-mono text-slate-800">
                            {{ $venta->numero_cliente }}
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-2">
                                <span class="w-2 h-2 rounded-full" style="background-color: {{ $color }}"></span>
                                <span class="text-sm text-slate-800">{{ $venta->producto->nombre }}</span>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-sm font-medium text-slate-800 text-right">
                            L {{ number_format($venta->precio_venta, 2) }}
                        </td>
                        <td class="px-6 py-4 text-sm font-medium text-emerald-600 text-right">
                            +L {{ number_format($venta->ganancia, 2) }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-6 py-8 text-center text-slate-500">
                            No hay ventas registradas
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Paginación --}}
    @if($ventas->hasPages())
        <div class="mt-4">
            {{ $ventas->links() }}
        </div>
    @endif
</div>
@endsection
