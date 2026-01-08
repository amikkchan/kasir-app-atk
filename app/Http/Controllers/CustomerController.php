<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderDetail;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class CustomerController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'role:user']);
    }

    /**
     * 🔹 Dashboard pembeli
     */
    public function dashboard()
    {
        $user = Auth::user();

        $orders = Order::where('user_id', $user->id)
            ->latest()
            ->take(5)
            ->get();

        $totalSpent = Order::where('user_id', $user->id)
            ->where('status', 'paid')
            ->sum('total');

        return view('customer.dashboard', compact('user', 'orders', 'totalSpent'));
    }

    /**
     * 🔹 Lihat semua produk
     */
    public function products()
    {
        $products = Product::latest()->paginate(12);
        return view('customer.products', compact('products'));
    }

    /**
     * 🔹 Lihat semua pesanan user
     */
    public function orders()
    {
        $orders = Order::where('user_id', Auth::id())->latest()->paginate(10);
        return view('customer.orders.index', compact('orders'));
    }

    /**
     * 🔹 Detail satu pesanan
     */
    public function showOrder($id)
    {
        $order = Order::where('id', $id)
            ->where('user_id', Auth::id())
            ->with('details.product')
            ->firstOrFail();

        return view('customer.orders.show', compact('order'));
    }

    /**
     * 🔹 Simpan pesanan baru (checkout)
     */
    public function storeOrder(Request $request)
    {
        $request->validate([
            'items' => 'required|array',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1',
        ]);

        $user = Auth::user();

        // Hitung total
        $total = 0;
        foreach ($request->items as $item) {
            $product = Product::findOrFail($item['product_id']);
            $total += $product->price * $item['quantity'];
        }

        // Buat order
        $order = Order::create([
            'invoice' => 'INV-' . strtoupper(Str::random(6)),
            'user_id' => $user->id,
            'total' => $total,
            'paid' => $total, // sementara langsung paid
            'change' => 0,
            'status' => 'paid',
        ]);

        // Simpan detail order
        foreach ($request->items as $item) {
            $product = Product::find($item['product_id']);
            OrderDetail::create([
                'order_id' => $order->id,
                'product_id' => $product->id,
                'quantity' => $item['quantity'],
                'price' => $product->price,
                'subtotal' => $product->price * $item['quantity'],
            ]);
        }

        return redirect()->route('customer.orders.show', $order->id)
            ->with('success', 'Pesanan berhasil dibuat!');
    }
}
