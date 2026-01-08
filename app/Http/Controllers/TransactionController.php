<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    /**
     * Menampilkan detail transaksi (invoice) beserta item belanjaannya.
     */
    public function show($id)
    {
        // Ambil order beserta relasi items dan product
        $order = Order::with('items.product')->findOrFail($id);

        // Kirim ke view
        return view('transactions.show', compact('order'));
    }
}
