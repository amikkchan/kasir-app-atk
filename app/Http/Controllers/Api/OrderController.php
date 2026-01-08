<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class OrderController extends Controller
{
    // GET /api/transaksi [cite: 143]
    public function index()
    {
        $orders = Order::with('items.product')->latest()->get();
        return response()->json([
            'status' => true,
            'message' => 'Data transaksi berhasil diambil',
            'data' => $orders
        ], 200); // Menggunakan panah => bukan titik dua : [cite: 88-92]
    }

    // POST /api/transaksi [cite: 155]
    public function store(Request $request)
    {
        // Validasi input [cite: 161]
        $validator = Validator::make($request->all(), [
            'paid' => 'required|numeric',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => 'Validasi gagal',
                'errors' => $validator->errors()
            ], 400); // Response error validasi [cite: 162]
        }

        DB::beginTransaction();
        try {
            $total = 0;
            // Hitung total harga berdasarkan produk di database
            foreach ($request->items as $item) {
                $product = Product::findOrFail($item['product_id']);
                $total += ($product->price * $item['quantity']);
            }

            // Simpan data Order [cite: 166]
            $order = Order::create([
                'invoice' => 'INV-' . strtoupper(Str::random(8)),
                'user_id' => auth()->id() ?? 1, // Gunakan ID 1 jika belum ada auth JWT
                'total' => $total,
                'paid' => $request->paid,
                'change' => $request->paid - $total,
                'status' => 'paid',
            ]);

            // Simpan detail item dan kurangi stok
            foreach ($request->items as $item) {
                $product = Product::findOrFail($item['product_id']);
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $product->id,
                    'quantity' => $item['quantity'],
                    'price' => $product->price,
                    'subtotal' => $product->price * $item['quantity'],
                ]);
                $product->decrement('stock', $item['quantity']);
            }

            DB::commit();

            return response()->json([
                'status' => true,
                'message' => 'Transaksi berhasil disimpan',
                'data' => $order->load('items.product')
            ], 201); // 201 untuk data baru berhasil dibuat [cite: 187]

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'status' => false,
                'message' => 'Gagal menyimpan transaksi: ' . $e->getMessage(),
            ], 500);
        }
    }
}