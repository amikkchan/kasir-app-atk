@extends('layouts.main')

@section('content')
<div class="py-8 w-full px-10 lg:px-20">
    <div class="bg-white p-8 rounded shadow max-w-3xl mx-auto">
        <h2 class="text-2xl font-bold text-center mb-6 text-gray-800">Invoice</h2>

        <!-- Info Invoice -->
        <div class="mb-6">
            <p><strong>Nomor Invoice:</strong> {{ $order->invoice }}</p>
            <p><strong>Tanggal:</strong> {{ $order->created_at->format('d M Y H:i') }}</p>
            <p><strong>Status:</strong> 
                <span class="px-2 py-1 rounded text-white 
                    {{ $order->status == 'selesai' ? 'bg-green-500' : 'bg-yellow-500' }}">
                    {{ ucfirst($order->status) }}
                </span>
            </p>
        </div>

        <!-- Daftar Barang -->
        <table class="w-full border-collapse mb-6">
            <thead>
                <tr class="bg-gray-100 border-b">
                    <th class="text-left px-3 py-2">Nama Barang</th>
                    <th class="text-center px-3 py-2">Jumlah</th>
                    <th class="text-right px-3 py-2">Harga</th>
                    <th class="text-right px-3 py-2">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($order->items as $item)
                    <tr class="border-b">
                        <td class="px-3 py-2">{{ $item->product->name ?? '-' }}</td>
                        <td class="text-center px-3 py-2">{{ $item->quantity }}</td>
                        <td class="text-right px-3 py-2">
                            Rp {{ number_format($item->price, 0, ',', '.') }}
                        </td>
                        <td class="text-right px-3 py-2">
                            Rp {{ number_format($item->price * $item->quantity, 0, ',', '.') }}
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <!-- Total -->
        <div class="text-right text-lg font-semibold mb-2">
            Total: Rp {{ number_format($order->total, 0, ',', '.') }}
        </div>
        <div class="text-right mb-2">
            Dibayar: Rp {{ number_format($order->paid, 0, ',', '.') }}
        </div>
        <div class="text-right text-green-600 font-semibold">
            Kembalian: Rp {{ number_format($order->change, 0, ',', '.') }}
        </div>

        <!-- Tombol -->
        <div class="text-center mt-6">
            <a href="{{ url()->previous() }}" 
               class="bg-blue-600 text-white px-5 py-2 rounded hover:bg-blue-700 transition">
                ← Kembali
            </a>
        </div>
    </div>
</div>
@endsection
