@extends('layouts.admin')

@section('title', 'Productos - Admin')

@section('main')
<div x-data class="space-y-6">
    <div class="flex items-center justify-between">
        <h2 class="text-xl font-semibold text-slate-800">Gestión de Productos</h2>
        <a href="{{ route('admin.productos.create') }}" 
           class="px-4 py-2 bg-emerald-500 text-white rounded-lg text-sm font-medium hover:bg-emerald-600 flex items-center gap-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
            </svg>
            Nuevo Producto
        </a>
    </div>

    {{-- Tabs de operadora --}}
    <div class="flex gap-2">
        @foreach($operadoras as $operadora)
            @php
                $color = $operadora->nombre === 'Tigo' ? '#00367A' : '#E31D27';
                $isActive = request('operadora', $operadoras->first()->id) == $operadora->id;
                $count = $operadora->productos->count();
            @endphp
            <a href="{{ route('admin.productos.index', ['operadora' => $operadora->id]) }}"
               class="px-4 py-2 rounded-lg text-sm font-medium transition-colors {{ $isActive ? 'text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}"
               style="{{ $isActive ? 'background-color: ' . $color : '' }}">
                {{ $operadora->nombre }} ({{ $count }})
            </a>
        @endforeach
    </div>

    {{-- Lista de productos --}}
    <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden">
        <table class="w-full">
            <thead class="bg-slate-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-slate-500 uppercase">Producto</th>
                    <th class="px-6 py-3 text-right text-xs font-semibold text-slate-500 uppercase">Costo</th>
                    <th class="px-6 py-3 text-right text-xs font-semibold text-slate-500 uppercase">Precio Venta</th>
                    <th class="px-6 py-3 text-right text-xs font-semibold text-slate-500 uppercase">Ganancia</th>
                    <th class="px-6 py-3 text-center text-xs font-semibold text-slate-500 uppercase">Acciones</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($productos as $producto)
                    <tr class="hover:bg-slate-50">
                        <td class="px-6 py-4">
                            <p class="font-medium text-slate-800">{{ $producto->nombre }}</p>
                            @if($producto->descripcion)
                                <p class="text-sm text-slate-500">{{ $producto->descripcion }}</p>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-sm text-slate-600 text-right">
                            L {{ number_format($producto->costo, 2) }}
                        </td>
                        <td class="px-6 py-4 text-sm font-semibold text-slate-800 text-right">
                            L {{ number_format($producto->precio_venta, 2) }}
                        </td>
                        <td class="px-6 py-4 text-sm font-semibold text-emerald-600 text-right">
                            L {{ number_format($producto->precio_venta - $producto->costo, 2) }}
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex justify-center gap-2">
                                <a href="{{ route('admin.productos.edit', $producto) }}" 
                                   class="p-2 text-slate-400 hover:text-blue-600 hover:bg-blue-50 rounded-lg transition-colors">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                    </svg>
                                </a>
                                <form id="delete-producto-{{ $producto->id }}" action="{{ route('admin.productos.destroy', $producto) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                </form>
                                <button @click="$dispatch('confirm-delete', { formId: 'delete-producto-{{ $producto->id }}', message: '¿Estas seguro de eliminar este producto? Esta accion no se puede deshacer.' })"
                                        class="p-2 text-slate-400 hover:text-red-600 hover:bg-red-50 rounded-lg transition-colors">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                    </svg>
                                </button>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-6 py-8 text-center text-slate-500">
                            No hay productos registrados
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
