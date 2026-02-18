<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\EntradaSaldo;
use App\Models\Operadora;
use App\Models\Venta;

class EntradaController extends Controller
{
    public function index()
    {
        $operadoras = Operadora::all();

        $saldos = [];
        foreach ($operadoras as $operadora) {
            $entradas = EntradaSaldo::where('operadora_id', $operadora->id)->sum('monto');
            $gastado = Venta::whereHas('producto', fn ($q) => $q->where('operadora_id', $operadora->id))
                ->sum('costo');
            $saldos[$operadora->id] = $entradas - $gastado;
        }

        $entradas = EntradaSaldo::with('operadora')->latest()->paginate(20);

        return view('admin.entradas.index', compact('operadoras', 'saldos', 'entradas'));
    }
}
