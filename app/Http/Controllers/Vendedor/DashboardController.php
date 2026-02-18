<?php

namespace App\Http\Controllers\Vendedor;

use App\Http\Controllers\Controller;
use App\Models\EntradaSaldo;
use App\Models\Operadora;
use App\Models\Venta;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $operadoras = Operadora::all();

        // Saldo por operadora
        $saldos = [];
        foreach ($operadoras as $operadora) {
            $entradas = EntradaSaldo::where('operadora_id', $operadora->id)->sum('monto');
            $gastado = Venta::whereHas('producto', fn ($q) => $q->where('operadora_id', $operadora->id))
                ->sum('costo');
            $saldos[$operadora->id] = $entradas - $gastado;
        }

        // KPIs del día
        $hoy = Carbon::today();
        $ventasHoy = Venta::whereDate('created_at', $hoy)->sum('precio_venta');
        $cantidadVentasHoy = Venta::whereDate('created_at', $hoy)->count();
        $gananciaHoy = Venta::whereDate('created_at', $hoy)->sum('ganancia');

        $ventasTigoHoy = Venta::whereDate('created_at', $hoy)
            ->whereHas('producto', fn ($q) => $q->whereHas('operadora', fn ($q2) => $q2->where('nombre', 'Tigo')))
            ->sum('precio_venta');

        $ventasClaroHoy = Venta::whereDate('created_at', $hoy)
            ->whereHas('producto', fn ($q) => $q->whereHas('operadora', fn ($q2) => $q2->where('nombre', 'Claro')))
            ->sum('precio_venta');

        // Últimas ventas
        $ultimasVentas = Venta::with('producto.operadora')
            ->whereDate('created_at', $hoy)
            ->latest()
            ->limit(10)
            ->get();

        return view('vendedor.dashboard', compact(
            'operadoras',
            'saldos',
            'ventasHoy',
            'cantidadVentasHoy',
            'gananciaHoy',
            'ventasTigoHoy',
            'ventasClaroHoy',
            'ultimasVentas',
        ));
    }
}
