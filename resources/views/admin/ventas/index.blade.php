@extends('layouts.admin')

@section('title', 'Ventas - Admin')

@section('main')
<div x-data class="space-y-6">
    <div class="flex items-center justify-between">
        <h2 class="text-xl font-semibold text-slate-800">Historial de Ventas</h2>
        
        {{-- Filtros --}}
        <form action="{{ route('admin.ventas.index') }}" method="GET" class="flex gap-2">
            <input type="date" 
                   name="fecha_inicio" 
                   value="{{ request('fecha_inicio') }}"
                   class="px-3 py-2 border border-slate-200 rounded-lg text-sm">
            <input type="date" 
                   name="fecha_fin" 
                   value="{{ request('fecha_fin') }}"
                   class="px-3 py-2 border border-slate-200 rounded-lg text-sm">
            <select name="operadora" class="px-3 py-2 border border-slate-200 rounded-lg text-sm">
                <option value="">Todas las operadoras</option>
                @foreach($operadoras as $operadora)
                    <option value="{{ $operadora->id }}" {{ request('operadora') == $operadora->id ? 'selected' : '' }}>
                        {{ $operadora->nombre }}
                    </option>
                @endforeach
            </select>
            <button type="submit" class="px-4 py-2 bg-slate-800 text-white rounded-lg text-sm font-medium hover:bg-slate-700">
                Filtrar
            </button>
        </form>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden">
        <table class="w-full">
            <thead class="bg-slate-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-slate-500 uppercase">Fecha</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-slate-500 uppercase">Número</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-slate-500 uppercase">Producto</th>
                    <th class="px-6 py-3 text-right text-xs font-semibold text-slate-500 uppercase">Costo</th>
                    <th class="px-6 py-3 text-right text-xs font-semibold text-slate-500 uppercase">Venta</th>
                    <th class="px-6 py-3 text-right text-xs font-semibold text-slate-500 uppercase">Ganancia</th>
                    <th class="px-6 py-3 text-center text-xs font-semibold text-slate-500 uppercase">Acciones</th>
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
                        <td class="px-6 py-4 text-sm text-slate-600 text-right">
                            L {{ number_format($venta->costo, 2) }}
                        </td>
                        <td class="px-6 py-4 text-sm font-medium text-slate-800 text-right">
                            L {{ number_format($venta->precio_venta, 2) }}
                        </td>
                        <td class="px-6 py-4 text-sm font-medium text-emerald-600 text-right">
                            L {{ number_format($venta->ganancia, 2) }}
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex justify-center gap-2">
                                <a href="{{ route('admin.ventas.edit', $venta) }}" 
                                   class="p-2 text-slate-400 hover:text-blue-600 hover:bg-blue-50 rounded-lg">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                    </svg>
                                </a>
                                <form id="delete-venta-{{ $venta->id }}" action="{{ route('admin.ventas.destroy', $venta) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                </form>
                                <button @click="$dispatch('confirm-delete', { formId: 'delete-venta-{{ $venta->id }}', message: '¿Estas seguro de eliminar esta venta? Esta accion no se puede deshacer.' })"
                                        class="p-2 text-slate-400 hover:text-red-600 hover:bg-red-50 rounded-lg">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                    </svg>
                                </button>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-6 py-8 text-center text-slate-500">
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
            {{ $ventas->appends(request()->query())->links() }}
        </div>
    @endif
</div>
@endsection
