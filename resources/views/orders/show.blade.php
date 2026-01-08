@extends('layouts.main')

@section('content')
<div class="container mx-auto px-4 py-6">
    <div class="flex flex-col md:flex-row justify-between items-center mb-6 gap-4">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">Detail Transaksi</h2>
            <p class="text-gray-500 text-sm">No. Invoice: <span class="font-mono font-semibold text-blue-600">{{ $order->invoice }}</span></p>
        </div>
        <a href="{{ auth()->user()->role === 'admin' ? route('admin.orders.index') : route('customer.orders.index') }}" 
           class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded transition flex items-center gap-2">
            <i class="fa-solid fa-arrow-left"></i> Kembali
        </a>
    </div>

    <div class="bg-white shadow-lg rounded-xl overflow-hidden border border-gray-100">
        <div class="bg-gray-50 p-6 border-b border-gray-100 grid grid-cols-2 md:grid-cols-4 gap-4">
            <div>
                <p class="text-xs text-gray-400 uppercase font-bold tracking-wider">Tanggal</p>
                <p class="font-semibold text-gray-700">{{ $order->created_at->format('d M Y, H:i') }}</p>
            </div>
            <div>
                <p class="text-xs text-gray-400 uppercase font-bold tracking-wider">Pelanggan</p>
                <p class="font-semibold text-gray-700">{{ $order->user->name ?? 'Guest' }}</p>
            </div>
            <div>
                <p class="text-xs text-gray-400 uppercase font-bold tracking-wider">Kasir</p>
                <p class="font-semibold text-gray-700">Admin</p>
            </div>
            <div>
                <p class="text-xs text-gray-400 uppercase font-bold tracking-wider">Status</p>
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $order->status == 'paid' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                    {{ strtoupper($order->status) }}
                </span>
            </div>
        </div>

        <div class="p-6">
            <h3 class="text-lg font-semibold text-gray-700 mb-4">Rincian Pesanan</h3>
            <div class="overflow-x-auto rounded-lg border border-gray-200">
                <table class="w-full text-sm text-left">
                    <thead class="bg-gray-50 text-gray-500 uppercase text-xs">
                        <tr>
                            <th class="px-6 py-3 font-semibold">Produk</th>
                            <th class="px-6 py-3 font-semibold text-center">Harga Satuan</th>
                            <th class="px-6 py-3 font-semibold text-center">Qty</th>
                            <th class="px-6 py-3 font-semibold text-right">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @foreach($order->items as $item)
                        <tr class="hover:bg-gray-50 transition">
                            <td class="px-6 py-4 font-medium text-gray-800">{{ $item->product->name }}</td>
                            <td class="px-6 py-4 text-center text-gray-500">Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                            <td class="px-6 py-4 text-center text-gray-500">{{ $item->quantity }}</td>
                            <td class="px-6 py-4 text-right font-semibold text-gray-700">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="p-6 bg-gray-50 border-t border-gray-200">
            <div class="flex flex-col md:flex-row justify-end items-end">
                <div class="w-full md:w-1/3 space-y-3">
                    <div class="flex justify-between text-gray-600">
                        <span>Total Tagihan</span>
                        <span class="font-semibold text-gray-800">Rp {{ number_format($order->total, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between text-gray-600">
                        <span>Uang Tunai</span>
                        <span class="font-semibold text-gray-800">Rp {{ number_format($order->paid, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between text-lg font-bold border-t border-gray-300 pt-3 mt-2">
                        <span>Kembalian</span>
                        <span class="text-emerald-600">Rp {{ number_format($order->change, 0, ',', '.') }}</span>
                    </div>
                </div>
            </div>
            
            <div class="mt-8 flex justify-end gap-3 pt-4 border-t border-gray-200">
                <a href="{{ auth()->user()->role === 'admin' ? route('admin.orders.pdf', $order->id) : route('customer.orders.pdf', $order->id) }}" 
                   target="_blank"
                   class="bg-red-600 hover:bg-red-700 text-white px-5 py-2.5 rounded shadow-sm hover:shadow transition flex items-center gap-2 font-medium">
                    <i class="fa-solid fa-file-pdf"></i> Download Invoice
                </a>
            </div>
        </div>
    </div>
</div>
@endsection