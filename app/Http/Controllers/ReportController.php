<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    // Pantalla principal de reportes
    public function index()
    {
        $users = User::orderBy('name')->get();

        return view('reports.index', compact('users'));
    }

    // Reporte de ventas por mes
    public function monthly(Request $request)
    {
        $request->validate([
            'month' => ['required', 'integer', 'between:1,12'],
            'year' => ['required', 'integer', 'min:2020', 'max:2100'],
        ]);

        $month = (int) $request->month;
        $year = (int) $request->year;

        $orders = Order::with(['user', 'items'])
            ->whereYear('created_at', $year)
            ->whereMonth('created_at', $month)
            ->orderBy('created_at')
            ->get();

        $totalVentas = $orders->sum('total');
        $totalImpuestos = $orders->sum('tax');
        $totalEnvios = $orders->sum('shipping_cost');
        $cantidadPedidos = $orders->count();

        $pdf = Pdf::loadView('reports.monthly-pdf', [
            'orders' => $orders,
            'month' => $month,
            'year' => $year,
            'totalVentas' => $totalVentas,
            'totalImpuestos' => $totalImpuestos,
            'totalEnvios' => $totalEnvios,
            'cantidadPedidos' => $cantidadPedidos,
        ]);

        return $pdf->download(
            'reporte-ventas-' .
            $year . '-' .
            str_pad($month, 2, '0', STR_PAD_LEFT) .
            '.pdf'
        );
    }

    // Reporte de ventas por cliente
    public function customer(Request $request)
    {
        $request->validate([
            'user_id' => ['required', 'exists:users,id'],
        ]);

        $user = User::findOrFail($request->user_id);

        $orders = Order::with('items')
            ->where('user_id', $user->id)
            ->orderBy('created_at')
            ->get();

        $totalVentas = $orders->sum('total');
        $totalImpuestos = $orders->sum('tax');
        $totalEnvios = $orders->sum('shipping_cost');
        $cantidadPedidos = $orders->count();

        $pdf = Pdf::loadView('reports.customer-pdf', [
            'user' => $user,
            'orders' => $orders,
            'totalVentas' => $totalVentas,
            'totalImpuestos' => $totalImpuestos,
            'totalEnvios' => $totalEnvios,
            'cantidadPedidos' => $cantidadPedidos,
        ]);

        return $pdf->download(
            'reporte-cliente-' . $user->id . '.pdf'
        );
    }
}