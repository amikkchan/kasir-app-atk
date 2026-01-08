@extends('layouts.app')

@section('title', 'Detail Pesanan')

@section('content')
<div class="max-w-4xl mx-auto px-6 py-10">
    <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-6">
        <div class="flex items-center justify-between mb-4">
            <h1 class="text-2xl font-bold text-gray-800">🧾 Detail Pesanan</h1>
            <a href="{{ route('user.orders.index') }}" class="text-sm text-indigo-600 hover:underline">← Kembali ke Daftar Pesanan</a>
        </div>

        <div class="grid grid-cols-2 gap-6 mb-8">
            <div>
                <p class="text-gray-500 text-sm">Nomor Invoice</p>
                <p class="text-gray-900 font-semibold">{{ $order->invoice }}</p>
            </div>
            <div>
                <p class="text-gray-500 text-sm">Tanggal Pesanan</p>
                <p class="text-gray-900 font-semibold">{{ $order->created_at->format('d M Y, H:i') }}</p>
            </div>
            <div>
                <p class="text-gray-500 text-sm">Total Pembayaran</p>
                <p class="text-indigo-600 font-bold text-lg">Rp {{ number_format($order->total, 0, ',', '.') }}</p>
            </div>
            <div>
                <p class="text-gray-500 text-sm">Status</p>
                <span class="inline-block bg-green-100 text-green-800 px-3 py-1 rounded-full text-sm font-medium">
                    {{ ucfirst($order->status ?? 'Selesai') }}
                </span>
            </div>
        </div>

        <hr class="my-6 border-gray-200">

        <h2 class="text-lg font-semibold mb-4 text-gray-800">📦 Detail Produk</h2>

        <table class="w-full border-collapse border border-gray-200 rounded-lg overflow-hidden text-sm">
            <thead class="bg-gray-50">
                <tr>
                    <th class="border p-3 text-left">Nama Produk</th>
                    <th class="border p-3 text-center">Jumlah</th>
                    <th class="border p-3 text-right">Harga</th>
                    <th class="border p-3 text-right">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($order->details ?? [] as $item)
                    <tr class="hover:bg-gray-50 transition">
                        <td class="border p-3">{{ $item->product->name ?? '-' }}</td>
                        <td class="border p-3 text-center">{{ $item->quantity }}</td>
                        <td class="border p-3 text-right">Rp {{ number_format($item->product->price ?? 0, 0, ',', '.') }}</td>
                        <td class="border p-3 text-right">Rp {{ number_format(($item->product->price ?? 0) * $item->quantity, 0, ',', '.') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
