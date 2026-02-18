@extends('layouts.vendedor')

@section('title', 'Registrar Entrada de Saldo')

@php
    $color = $operadora->nombre === 'Tigo' ? '#00367A' : '#E31D27';
    $saldo = $saldos[$operadora->id] ?? 0;
@endphp

@section('main')
<div class="space-y-6">
    <div>
        <a href="{{ route('vendedor.entradas.create') }}" class="text-slate-500 hover:text-slate-700 text-sm flex items-center gap-1">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
            </svg>
            Cambiar operadora
        </a>
    </div>

    <div class="max-w-lg">
        {{-- Operadora seleccionada --}}
        <div class="rounded-2xl p-5 mb-6 text-white" style="background-color: {{ $color }}">
            <p class="font-bold text-lg">{{ $operadora->nombre }}</p>
            <p class="text-white/80 text-sm">Saldo actual: L {{ number_format($saldo, 2) }}</p>
        </div>

        {{-- Formulario --}}
        <form action="{{ route('vendedor.entradas.store') }}" method="POST" class="space-y-4" x-data="{ monto: '' }">
            @csrf
            <input type="hidden" name="operadora_id" value="{{ $operadora->id }}">

            <div>
                <label for="monto" class="block text-sm font-medium text-slate-700 mb-2">Monto</label>
                <input type="number" 
                       name="monto" 
                       id="monto"
                       x-model="monto"
                       value="{{ old('monto') }}"
                       placeholder="0.00"
                       step="0.01"
                       min="0"
                       required
                       class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:border-emerald-500 outline-none text-lg @error('monto') border-red-500 @enderror">
                @error('monto')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Montos rápidos --}}
            <div class="grid grid-cols-4 gap-2">
                @foreach([1000, 2000, 5000, 10000] as $montoRapido)
                    <button type="button"
                            @click="monto = {{ $montoRapido }}"
                            class="py-2 rounded-lg text-sm font-medium bg-slate-100 hover:bg-slate-200 text-slate-700">
                        L{{ number_format($montoRapido) }}
                    </button>
                @endforeach
            </div>

            <div>
                <label for="referencia" class="block text-sm font-medium text-slate-700 mb-2">Referencia (opcional)</label>
                <input type="text" 
                       name="referencia" 
                       id="referencia"
                       value="{{ old('referencia') }}"
                       placeholder="Ej: TRF-001234"
                       class="w-full px-4 py-3 rounded-xl border border-slate-200">
            </div>

            <div>
                <label for="notas" class="block text-sm font-medium text-slate-700 mb-2">Notas (opcional)</label>
                <textarea name="notas" 
                          id="notas"
                          rows="2"
                          placeholder="Alguna observación..."
                          class="w-full px-4 py-3 rounded-xl border border-slate-200 resize-none">{{ old('notas') }}</textarea>
            </div>

            {{-- Preview del nuevo saldo --}}
            <div x-show="monto > 0" class="bg-emerald-50 border border-emerald-200 rounded-xl p-4">
                <div class="flex justify-between">
                    <span class="text-emerald-700">Nuevo saldo:</span>
                    <span class="text-emerald-700 font-bold">
                        L <span x-text="({{ $saldo }} + parseFloat(monto || 0)).toLocaleString('en-US', {minimumFractionDigits: 2})"></span>
                    </span>
                </div>
            </div>

            <button type="submit"
                    class="w-full py-4 rounded-xl font-semibold text-white bg-emerald-500 hover:bg-emerald-600">
                Registrar Entrada
            </button>
        </form>
    </div>
</div>
@endsection
