<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\ActivityLog;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;

class OrderController extends Controller
{
    public function index()
    {
        $query = Order::with(['user', 'items.product'])->latest();

        if (auth()->user()->role !== 'admin') {
            $query->where('user_id', auth()->id());
        }

        $orders = $query->get();
        return view('orders.index', compact('orders'));
    }

    public function pos()
    {
        // Cuma nampilin produk yang stoknya di atas 0
        $products = Product::where('stock', '>', 0)->get(); 
        return view('cashier.pos', compact('products'));
    }

    public function store(Request $r)
    {
        $r->validate([
            'items' => 'required|array|min:1',
            'paid' => 'required|numeric|min:0',
        ]);

        // Decode items dari JSON (karena biasanya dari frontend POS kirimnya string)
        $items = [];
        foreach ($r->items as $json) {
            $items[] = is_string($json) ? json_decode($json, true) : $json;
        }

        DB::beginTransaction();
        try {
            $total = 0;
            
            // ⚡ TAHAP 1: VALIDASI STOK (Sesuai Permintaan Dosen)
            foreach ($items as $it) {
                $p = Product::findOrFail($it['product_id']);
                if ($p->stock < $it['quantity']) {
                    // Dosen lo minta: Jika stok < permintaan, transaksi DITOLAK
                    throw new \Exception("Transaksi Ditolak! Stok {$p->name} cuma ada {$p->stock}, lo minta {$it['quantity']}.");
                }
                $total += $p->price * $it['quantity'];
            }

            // ⚡ TAHAP 2: CREATE ORDER
            $order = Order::create([
                'invoice' => 'INV-' . strtoupper(Str::random(8)),
                'user_id' => Auth::id(),
                'total' => $total,
                'paid' => $r->paid,
                'change' => max(0, $r->paid - $total),
                'status' => 'paid',
            ]);

            // ⚡ TAHAP 3: SIMPAN ITEM & POTONG STOK (Komputasi Otomatis)
            foreach ($items as $it) {
                $p = Product::findOrFail($it['product_id']);
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $p->id,
                    'quantity' => $it['quantity'],
                    'price' => $p->price,
                    'subtotal' => $p->price * $it['quantity'],
                ]);

                // Stok berkurang (Barang Keluar)
                $p->decrement('stock', $it['quantity']);
            }

            DB::commit();
            return redirect()->route('dashboard')->with('success', "Transaksi {$order->invoice} Berhasil!");

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function update(Request $r, Order $order)
    {
        $r->validate(['status' => 'required|in:paid,pending,cancelled']);

        $order->load('items.product');
        $oldStatus = $order->status;
        $newStatus = $r->status;

        DB::beginTransaction();
        try {
            // ⚡ LOGIKA KOMPUTASI STOK (Barang Masuk Kembali jika Cancel)
            if ($newStatus === 'cancelled' && $oldStatus !== 'cancelled') {
                foreach ($order->items as $item) {
                    $item->product->increment('stock', $item->quantity);
                }
            }

            // ⚡ LOGIKA KOMPUTASI STOK (Barang Keluar jika Reactivate)
            if ($oldStatus === 'cancelled' && $newStatus !== 'cancelled') {
                foreach ($order->items as $item) {
                    if ($item->product->stock < $item->quantity) {
                        throw new \Exception("Gagal aktivasi! Stok {$item->product->name} nggak cukup.");
                    }
                    $item->product->decrement('stock', $item->quantity);
                }
            }

            $order->update(['status' => $newStatus]);
            DB::commit();

            return back()->with('success', 'Status Berhasil Diperbarui!');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function destroy(Order $order)
    {
        DB::beginTransaction();
        try {
            $order->load('items.product');

            // ⚡ BALIKIN STOK SEBELUM HAPUS (Kecuali udah cancelled)
            if ($order->status !== 'cancelled') {
                foreach ($order->items as $item) {
                    $item->product->increment('stock', $item->quantity);
                }
            }

            $order->delete();
            DB::commit();
            return back()->with('success', 'Transaksi dihapus & stok dikembalikan!');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function show(Order $order) { 
        $order->load('items.product'); 
        return view('orders.show', compact('order')); 
    }

    public function generatePDF(Order $order) { 
        $order->load('items.product'); 
        $pdf = Pdf::loadView('transactions.invoice-pdf', compact('order')); 
        return $pdf->download("INV_{$order->invoice}.pdf"); 
    }

    public function edit(Order $order) { 
        $order->load('items.product'); 
        return view('orders.edit', compact('order')); 
    }
}