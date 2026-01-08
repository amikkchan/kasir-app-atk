<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Carbon\Carbon;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        // 1. Set Tanggal Default (awal bulan - hari ini)
        $startDate = $request->start_date ? Carbon::parse($request->start_date)->startOfDay() : Carbon::now()->startOfMonth();
        $endDate = $request->end_date ? Carbon::parse($request->end_date)->endOfDay() : Carbon::now()->endOfDay();

        // 2. Ambil Data Transaksi Berdasarkan Range
        $orders = Order::with('items.product')
            ->whereBetween('created_at', [$startDate, $endDate])
            ->where('status', 'paid')
            ->latest()
            ->get();

        // 3. Kalkulasi Keuangan Dinamis
        $totalRevenue = $orders->sum('total');
        
        $totalProfit = $orders->sum(function($order) {
            return $order->items->sum(function($item) {
                // Harga Jual - Harga Beli (Cost Price)
                return ($item->price - ($item->product->cost_price ?? 0)) * $item->quantity;
            });
        });

        return view('reports.index', compact('orders', 'startDate', 'endDate', 'totalRevenue', 'totalProfit'));
    }
}