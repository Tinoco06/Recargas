<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Operadora;
use App\Models\Venta;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Http\Request;

class ReporteController extends Controller
{
    public function index(Request $request)
    {
        $operadoras = Operadora::all();
        $fechaInicio = $request->input('fecha_inicio', now()->startOfMonth()->format('Y-m-d'));
        $fechaFin = $request->input('fecha_fin', now()->format('Y-m-d'));

        $query = Venta::whereDate('created_at', '>=', $fechaInicio)
            ->whereDate('created_at', '<=', $fechaFin);

        if ($request->filled('operadora')) {
            $query->whereHas('producto', fn ($q) => $q->where('operadora_id', $request->operadora));
        }

        $totalVentas = (clone $query)->sum('precio_venta');
        $totalCosto = (clone $query)->sum('costo');
        $totalGanancias = (clone $query)->sum('ganancia');
        $cantidadVentas = (clone $query)->count();

        // KPIs con contexto
        $diasPeriodo = max(1, Carbon::parse($fechaInicio)->diffInDays(Carbon::parse($fechaFin)) + 1);
        $ticketPromedio = $cantidadVentas > 0 ? $totalVentas / $cantidadVentas : 0;
        $margenPorcentaje = $totalVentas > 0 ? ($totalGanancias / $totalVentas) * 100 : 0;
        $promedioDiario = $cantidadVentas / $diasPeriodo;
        $gananciaPromedio = $cantidadVentas > 0 ? $totalGanancias / $cantidadVentas : 0;

        // Ventas por operadora
        $ventasPorOperadora = [];
        foreach ($operadoras as $operadora) {
            $opQuery = Venta::whereDate('created_at', '>=', $fechaInicio)
                ->whereDate('created_at', '<=', $fechaFin)
                ->whereHas('producto', fn ($q) => $q->where('operadora_id', $operadora->id));

            $ventasPorOperadora[$operadora->id] = [
                'total' => (clone $opQuery)->sum('precio_venta'),
                'ganancia' => (clone $opQuery)->sum('ganancia'),
                'cantidad' => (clone $opQuery)->count(),
            ];
        }

        // Tendencia diaria
        $ventasDiarias = [];
        $maxVentaDia = 0;
        $period = CarbonPeriod::create($fechaInicio, $fechaFin);

        foreach ($period as $fecha) {
            $datosDia = ['fecha' => $fecha->format('d/m'), 'label' => $fecha->locale('es')->isoFormat('dd D')];

            foreach ($operadoras as $operadora) {
                $monto = Venta::whereDate('created_at', $fecha)
                    ->whereHas('producto', fn ($q) => $q->where('operadora_id', $operadora->id))
                    ->sum('precio_venta');
                $datosDia[$operadora->nombre] = $monto;
            }

            $datosDia['total'] = collect($operadoras)->sum(fn ($op) => $datosDia[$op->nombre]);
            $maxVentaDia = max($maxVentaDia, $datosDia['total']);
            $ventasDiarias[] = $datosDia;
        }

        // Calcular porcentajes para el grafico
        foreach ($ventasDiarias as &$dia) {
            $dia['porcentaje'] = $maxVentaDia > 0 ? ($dia['total'] / $maxVentaDia) * 100 : 0;
        }

        // Top productos
        $topQuery = Venta::whereDate('created_at', '>=', $fechaInicio)
            ->whereDate('created_at', '<=', $fechaFin);

        if ($request->filled('operadora')) {
            $topQuery->whereHas('producto', fn ($q) => $q->where('operadora_id', $request->operadora));
        }

        $topProductos = $topQuery->select('producto_id')
            ->selectRaw('COUNT(*) as cantidad')
            ->selectRaw('SUM(ganancia) as ganancia_total')
            ->groupBy('producto_id')
            ->orderByDesc('cantidad')
            ->limit(10)
            ->with('producto.operadora')
            ->get();

        $maxTopCantidad = $topProductos->max('cantidad') ?: 1;

        return view('admin.reportes', compact(
            'operadoras',
            'fechaInicio',
            'fechaFin',
            'totalVentas',
            'totalCosto',
            'totalGanancias',
            'cantidadVentas',
            'ticketPromedio',
            'margenPorcentaje',
            'promedioDiario',
            'gananciaPromedio',
            'ventasPorOperadora',
            'ventasDiarias',
            'maxVentaDia',
            'topProductos',
            'maxTopCantidad',
        ));
    }
}
