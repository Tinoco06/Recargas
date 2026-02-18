<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Operadora;
use App\Models\Producto;
use Illuminate\Http\Request;

class ProductoController extends Controller
{
    public function index(Request $request)
    {
        $operadoras = Operadora::with('productos')->get();
        $operadoraId = $request->input('operadora', $operadoras->first()?->id);

        $productos = Producto::where('operadora_id', $operadoraId)->get();

        return view('admin.productos.index', compact('operadoras', 'productos'));
    }

    public function create()
    {
        $operadoras = Operadora::all();

        return view('admin.productos.form', compact('operadoras'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'operadora_id' => 'required|exists:operadoras,id',
            'nombre' => 'required|string|max:100',
            'descripcion' => 'nullable|string|max:255',
            'costo' => 'required|numeric|min:0',
            'precio_venta' => 'required|numeric|gt:costo',
        ], [
            'precio_venta.gt' => 'El precio de venta debe ser mayor al costo.',
        ]);

        Producto::create($validated);

        return redirect()->route('admin.productos.index')
            ->with('success', 'Producto creado exitosamente.');
    }

    public function edit(Producto $producto)
    {
        $operadoras = Operadora::all();

        return view('admin.productos.form', compact('producto', 'operadoras'));
    }

    public function update(Request $request, Producto $producto)
    {
        $validated = $request->validate([
            'operadora_id' => 'required|exists:operadoras,id',
            'nombre' => 'required|string|max:100',
            'descripcion' => 'nullable|string|max:255',
            'costo' => 'required|numeric|min:0',
            'precio_venta' => 'required|numeric|gt:costo',
        ], [
            'precio_venta.gt' => 'El precio de venta debe ser mayor al costo.',
        ]);

        $producto->update($validated);

        return redirect()->route('admin.productos.index')
            ->with('success', 'Producto actualizado exitosamente.');
    }

    public function destroy(Producto $producto)
    {
        $producto->delete();

        return redirect()->route('admin.productos.index')
            ->with('success', 'Producto eliminado exitosamente.');
    }
}
