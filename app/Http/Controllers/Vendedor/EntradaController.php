<?php

namespace App\Http\Controllers\Vendedor;

use App\Http\Controllers\Controller;
use App\Models\EntradaSaldo;
use App\Models\Operadora;
use App\Models\Venta;
use Illuminate\Http\Request;

class EntradaController extends Controller
{
    public function create()
    {
        $operadoras = Operadora::all();
        $saldos = $this->calcularSaldos($operadoras);

        return view('vendedor.entradas.create', compact('operadoras', 'saldos'));
    }

    public function form(Operadora $operadora)
    {
        $saldos = $this->calcularSaldos(collect([$operadora]));

        return view('vendedor.entradas.form', compact('operadora', 'saldos'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'operadora_id' => 'required|exists:operadoras,id',
            'monto' => 'required|numeric|min:0.01',
            'referencia' => 'nullable|string|max:100',
            'notas' => 'nullable|string',
        ]);

        EntradaSaldo::create($validated);

        return redirect()->route('vendedor.dashboard')
            ->with('success', 'Entrada de saldo registrada exitosamente.');
    }

    private function calcularSaldos($operadoras): array
    {
        $saldos = [];
        foreach ($operadoras as $operadora) {
            $entradas = EntradaSaldo::where('operadora_id', $operadora->id)->sum('monto');
            $gastado = Venta::whereHas('producto', fn ($q) => $q->where('operadora_id', $operadora->id))
                ->sum('costo');
            $saldos[$operadora->id] = $entradas - $gastado;
        }

        return $saldos;
    }
}
