<?php

namespace App\Http\Controllers\Admin;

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

        // Saldo por operadora: entradas - costo de ventas
        $saldos = [];
        foreach ($operadoras as $operadora) {
            $entradas = EntradaSaldo::where('operadora_id', $operadora->id)->sum('monto');
            $gastado = Venta::whereHas('producto', fn ($q) => $q->where('operadora_id', $operadora->id))
                ->sum('costo');
            $saldos[$operadora->id] = $entradas - $gastado;
        }

        // KPIs generales
        $totalVentas = Venta::sum('precio_venta');
        $cantidadVentas = Venta::count();
        $totalGanancias = Venta::sum('ganancia');

        // Ventas por operadora
        $ventasTigo = Venta::whereHas('producto', fn ($q) => $q->whereHas('operadora', fn ($q2) => $q2->where('nombre', 'Tigo')))
            ->sum('precio_venta');
        $ventasClaro = Venta::whereHas('producto', fn ($q) => $q->whereHas('operadora', fn ($q2) => $q2->where('nombre', 'Claro')))
            ->sum('precio_venta');

        // Ventas de la semana (últimos 7 días)
        $ventasSemana = [];
        $maxVenta = 0;

        for ($i = 6; $i >= 0; $i--) {
            $fecha = Carbon::today()->subDays($i);
            $tigoDelDia = Venta::whereDate('created_at', $fecha)
                ->whereHas('producto', fn ($q) => $q->whereHas('operadora', fn ($q2) => $q2->where('nombre', 'Tigo')))
                ->sum('precio_venta');
            $claroDelDia = Venta::whereDate('created_at', $fecha)
                ->whereHas('producto', fn ($q) => $q->whereHas('operadora', fn ($q2) => $q2->where('nombre', 'Claro')))
                ->sum('precio_venta');
            $totalDia = $tigoDelDia + $claroDelDia;
            $maxVenta = max($maxVenta, $totalDia);

            $ventasSemana[] = [
                'label' => $fecha->locale('es')->isoFormat('ddd'),
                'tigo' => $tigoDelDia,
                'claro' => $claroDelDia,
                'total' => $totalDia,
            ];
        }

        // Calcular porcentajes para el gráfico
        foreach ($ventasSemana as &$dia) {
            $dia['porcentaje'] = $maxVenta > 0 ? ($dia['total'] / $maxVenta) * 100 : 0;
            $dia['tigo_pct'] = $dia['total'] > 0 ? ($dia['tigo'] / $dia['total']) * 100 : 0;
            $dia['claro_pct'] = $dia['total'] > 0 ? ($dia['claro'] / $dia['total']) * 100 : 0;
        }

        return view('admin.dashboard', compact(
            'operadoras',
            'saldos',
            'totalVentas',
            'cantidadVentas',
            'totalGanancias',
            'ventasTigo',
            'ventasClaro',
            'ventasSemana',
        ));
    }
}
