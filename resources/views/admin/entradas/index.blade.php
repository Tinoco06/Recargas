@extends('layouts.admin')

@section('title', 'Entradas de Saldo - Admin')

@section('main')
<div class="space-y-6">
    <h2 class="text-xl font-semibold text-slate-800">Historial de Entradas de Saldo</h2>

    {{-- Resumen de saldos actuales --}}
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

    {{-- Tabla de entradas --}}
    <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden">
        <table class="w-full">
            <thead class="bg-slate-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-slate-500 uppercase">Fecha</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-slate-500 uppercase">Operadora</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-slate-500 uppercase">Referencia</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-slate-500 uppercase">Notas</th>
                    <th class="px-6 py-3 text-right text-xs font-semibold text-slate-500 uppercase">Monto</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($entradas as $entrada)
                    @php
                        $color = $entrada->operadora->nombre === 'Tigo' ? '#00367A' : '#E31D27';
                    @endphp
                    <tr class="hover:bg-slate-50">
                        <td class="px-6 py-4 text-sm text-slate-600">
                            {{ $entrada->created_at->format('d/m/Y H:i') }}
                        </td>
                        <td class="px-6 py-4">
                            <span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-medium text-white"
                                  style="background-color: {{ $color }}">
                                {{ $entrada->operadora->nombre }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-sm font-mono text-slate-500">
                            {{ $entrada->referencia ?? '-' }}
                        </td>
                        <td class="px-6 py-4 text-sm text-slate-500">
                            {{ Str::limit($entrada->notas, 50) ?? '-' }}
                        </td>
                        <td class="px-6 py-4 text-sm font-semibold text-emerald-600 text-right">
                            +L {{ number_format($entrada->monto, 2) }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-6 py-8 text-center text-slate-500">
                            No hay entradas de saldo registradas
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Paginación --}}
    @if($entradas->hasPages())
        <div class="mt-4">
            {{ $entradas->links() }}
        </div>
    @endif
</div>
@endsection
