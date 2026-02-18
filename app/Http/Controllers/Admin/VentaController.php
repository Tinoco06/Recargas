<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Operadora;
use App\Models\Venta;
use Illuminate\Http\Request;

class VentaController extends Controller
{
    public function index(Request $request)
    {
        $operadoras = Operadora::all();

        $query = Venta::with('producto.operadora')->latest();

        if ($request->filled('fecha_inicio')) {
            $query->whereDate('created_at', '>=', $request->fecha_inicio);
        }

        if ($request->filled('fecha_fin')) {
            $query->whereDate('created_at', '<=', $request->fecha_fin);
        }

        if ($request->filled('operadora')) {
            $query->whereHas('producto', fn ($q) => $q->where('operadora_id', $request->operadora));
        }

        $ventas = $query->paginate(20);

        return view('admin.ventas.index', compact('operadoras', 'ventas'));
    }

    public function edit(Venta $venta)
    {
        $venta->load('producto.operadora');

        return view('admin.ventas.edit', compact('venta'));
    }

    public function update(Request $request, Venta $venta)
    {
        $venta->load('producto.operadora');
        $esTigo = $venta->producto->operadora->nombre === 'Tigo';
        $regexNumero = $esTigo ? '/^9\d{7}$/' : '/^[38]\d{7}$/';
        $mensajeRegex = $esTigo
            ? 'Para Tigo el numero debe tener 8 digitos y comenzar con 9.'
            : 'Para Claro el numero debe tener 8 digitos y comenzar con 3 o 8.';

        $validated = $request->validate([
            'numero_cliente' => ['required', 'string', 'regex:' . $regexNumero],
            'costo' => 'required|numeric|min:0',
            'precio_venta' => 'required|numeric|gt:costo',
        ], [
            'numero_cliente.regex' => $mensajeRegex,
            'precio_venta.gt' => 'El precio de venta debe ser mayor al costo.',
        ]);

        $validated['ganancia'] = $validated['precio_venta'] - $validated['costo'];

        $venta->update($validated);

        return redirect()->route('admin.ventas.index')
            ->with('success', 'Venta actualizada exitosamente.');
    }

    public function destroy(Venta $venta)
    {
        $venta->delete();

        return redirect()->route('admin.ventas.index')
            ->with('success', 'Venta eliminada exitosamente.');
    }
}
