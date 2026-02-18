<?php

namespace App\Http\Controllers\Vendedor;

use App\Http\Controllers\Controller;
use App\Models\EntradaSaldo;
use App\Models\Operadora;
use App\Models\Producto;
use App\Models\Venta;
use Illuminate\Http\Request;

class VentaController extends Controller
{
    public function index()
    {
        $ventas = Venta::with('producto.operadora')->latest()->paginate(20);

        return view('vendedor.ventas.index', compact('ventas'));
    }

    public function create()
    {
        $operadoras = Operadora::all();

        $saldos = [];
        foreach ($operadoras as $operadora) {
            $entradas = EntradaSaldo::where('operadora_id', $operadora->id)->sum('monto');
            $gastado = Venta::whereHas('producto', fn ($q) => $q->where('operadora_id', $operadora->id))
                ->sum('costo');
            $saldos[$operadora->id] = $entradas - $gastado;
        }

        return view('vendedor.ventas.create', compact('operadoras', 'saldos'));
    }

    public function productos(Operadora $operadora)
    {
        $productos = Producto::where('operadora_id', $operadora->id)->get();

        return view('vendedor.ventas.productos', compact('operadora', 'productos'));
    }

    public function confirmar(Producto $producto)
    {
        $producto->load('operadora');

        $saldo = $this->saldoOperadora($producto->operadora_id);
        $saldoSuficiente = $saldo >= $producto->costo;

        return view('vendedor.ventas.confirmar', compact('producto', 'saldo', 'saldoSuficiente'));
    }

    public function store(Request $request)
    {
        $producto = Producto::with('operadora')->findOrFail($request->producto_id);
        $esTigo = $producto->operadora->nombre === 'Tigo';
        $regexNumero = $esTigo ? '/^9\d{7}$/' : '/^[38]\d{7}$/';
        $mensajeRegex = $esTigo
            ? 'Para Tigo el numero debe tener 8 digitos y comenzar con 9.'
            : 'Para Claro el numero debe tener 8 digitos y comenzar con 3 o 8.';

        $validated = $request->validate([
            'producto_id' => 'required|exists:productos,id',
            'numero_cliente' => ['required', 'string', 'regex:' . $regexNumero],
        ], [
            'numero_cliente.regex' => $mensajeRegex,
        ]);

        // Validar saldo suficiente
        $saldo = $this->saldoOperadora($producto->operadora_id);
        if ($saldo < $producto->costo) {
            return back()->withInput()
                ->with('error', 'Saldo insuficiente en ' . $producto->operadora->nombre . '. Disponible: L ' . number_format($saldo, 2) . ', Necesario: L ' . number_format($producto->costo, 2));
        }

        Venta::create([
            'producto_id' => $producto->id,
            'numero_cliente' => $validated['numero_cliente'],
            'costo' => $producto->costo,
            'precio_venta' => $producto->precio_venta,
            'ganancia' => $producto->precio_venta - $producto->costo,
        ]);

        return redirect()->route('vendedor.dashboard')
            ->with('success', 'Venta registrada exitosamente.');
    }

    private function saldoOperadora(int $operadoraId): float
    {
        $entradas = EntradaSaldo::where('operadora_id', $operadoraId)->sum('monto');
        $gastado = Venta::whereHas('producto', fn ($q) => $q->where('operadora_id', $operadoraId))
            ->sum('costo');

        return $entradas - $gastado;
    }
}
