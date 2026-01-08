<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Order;
use App\Models\ActivityLog;
use App\Models\Category;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    /**
     * Dashboard untuk admin
     */
    public function index()
        {
            // Data Statistik
            $totalProducts = Product::count();
            $totalSales = Order::where('status', 'paid')->sum('total');
            $totalCancelled = Order::where('status', 'cancelled')->count();
            $totalAssetValue = Product::all()->sum(function ($p) {
                return ($p->cost_price ?? 0) * $p->stock;
            });

            // 📊 DATA GRAFIK BATANG (Transaksi per Bulan di Tahun Berjalan)
            $monthlySales = [];
            for ($m = 1; $m <= 12; $m++) {
                $monthlySales[] = Order::whereMonth('created_at', $m)
                    ->whereYear('created_at', date('Y'))
                    ->where('status', 'paid')
                    ->count();
            }

            // 📊 DATA GRAFIK LINGKARAN (Kategori Terjual)
            $categories = Category::withCount(['products'])->get();
            $categoryLabels = $categories->pluck('name');
            $categoryData = $categories->map(function($cat) {
                // Hitung jumlah item terjual berdasarkan kategori produk
                return OrderItem::whereHas('product', function($q) use ($cat) {
                    $q->where('category_id', $cat->id);
                })->whereHas('order', function($q) {
                    $q->where('status', 'paid');
                })->sum('quantity');
            });

            // Data Tabel
            $recentOrders = Order::with('user')->latest()->take(5)->get();
            $recentLogs = ActivityLog::with('user')->latest()->take(5)->get();

            return view('dashboard', compact(
                'totalProducts', 'totalSales', 'totalCancelled', 'totalAssetValue',
                'recentOrders', 'recentLogs', 
                'monthlySales', 'categoryLabels', 'categoryData'
            ));
        }

    /**
     * Dashboard untuk user
     */
    public function userDashboard()
    {
        $totalProducts = Product::count();
        
        // Cuma hitung belanjaan dia yang sukses dibayar
        $totalSales = Order::where('user_id', Auth::id())
                            ->where('status', 'paid')
                            ->sum('total');

        $recentOrders = Order::where('user_id', Auth::id())
                            ->latest()
                            ->take(5)
                            ->get();

        return view('users.dashboard', compact('totalProducts', 'totalSales', 'recentOrders'));
    }
}