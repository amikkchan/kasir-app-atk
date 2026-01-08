<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\{
    OrderController,
    ProfileController,
    ReportController,
    DashboardController,
    ProductController,
    CategoryController,
    ActivityLogController,
    UserController,
};

Route::get('/', function () {
    if (Auth::check()) {
        return redirect()->route('dashboard'); 
    }

    // Ambil data asli untuk dipamerin di Landing Page
    $totalSales = \App\Models\Order::where('status', 'paid')->sum('total');
    $totalProducts = \App\Models\Product::count();
    $todayOrders = \App\Models\Order::whereDate('created_at', now())->count();

    return view('welcome', compact('totalSales', 'totalProducts', 'todayOrders'));
});

// 2. Dashboard Penengah (Traffic Controller)
// Di Blade panggilnya: route('dashboard')
Route::get('/dashboard', function () {
    if (auth()->user()->role === 'admin') {
        return redirect()->route('admin.dashboard');
    }
    return redirect()->route('customer.dashboard');
})->middleware(['auth'])->name('dashboard');

// ==========================
// 🔹 ADMIN ROUTES (Semua harus diawali admin.)
// ==========================
Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.') 
    ->group(function () {
        // Panggilnya: route('admin.dashboard')
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
        
        // Panggilnya: route('admin.orders.pdf', $order->id)
        Route::get('/orders/{order}/pdf', [OrderController::class, 'generatePDF'])->name('orders.pdf');
        
        // Resource Route (Panggilnya: admin.products.index, admin.products.create, dll)
        Route::resource('products', ProductController::class);
        Route::resource('categories', CategoryController::class);
        
        // Panggilnya: route('admin.pos')
        Route::get('/pos', [OrderController::class, 'pos'])->name('pos');
        
        // Resource Route (Panggilnya: admin.orders.index, admin.orders.edit, admin.orders.update, dll)
        // INI YANG TADI LO SALAH PANGGIL DI FILE EDIT!
        Route::resource('orders', OrderController::class); 
        Route::get('/logs', [ActivityLogController::class, 'index'])->name('logs.index');
        Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
    });

// ==========================
// 🔹 USER ROUTES (Semua harus diawali customer.)
// ==========================
Route::middleware(['auth', 'role:user'])
    ->prefix('customer')
    ->name('customer.')
    ->group(function () {
        // Panggilnya: route('customer.dashboard')
        Route::get('/dashboard', [DashboardController::class, 'userDashboard'])->name('dashboard');
        Route::get('/orders/{order}/pdf', [OrderController::class, 'generatePDF'])->name('orders.pdf');
        Route::get('/pos', [OrderController::class, 'pos'])->name('pos');
        
        // Panggilnya: customer.orders.index, dll
        Route::resource('orders', OrderController::class);
    });

// ==========================
// 🔹 PROFILE (Panggilnya: profile.edit, profile.update, profile.destroy)
// ==========================
Route::middleware(['auth'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';