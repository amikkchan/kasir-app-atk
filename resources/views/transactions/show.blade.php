@extends('layouts.main')

@section('content')
<div class="py-8 w-full px-10 lg:px-20">
    <div class="bg-white p-6 rounded shadow">

        <h2 class="font-semibold text-xl text-gray-800 leading-tight mb-6 text-center">
            Invoice #{{ $order->invoice }}
        </h2>

        <div class="mb-6 flex justify-between">
            <div>
                <p><strong>Tanggal:</strong> {{ $order->created_at->format('d M Y H:i') }}</p>
                <p><strong>Status:</strong> {{ ucfirst($order->status) }}</p>
            </div>
            <div class="text-right">
                <p><strong>Total:</strong> Rp {{ number_format($order->total, 0, ',', '.') }}</p>
                <p><strong>Dibayar:</strong> Rp {{ number_format($order->paid, 0, ',', '.') }}</p>
                <p><strong>Kembalian:</strong> Rp {{ number_format($order->change, 0, ',', '.') }}</p>
            </div>
        </div>

        <h3 class="font-semibold text-lg mb-3">Daftar Belanja</h3>

        <div class="overflow-x-auto">
            <table class="w-full text-sm border-collapse">
                <thead>
                    <tr class="border-b bg-gray-50">
                        <th class="text-left py-2 px-3">Produk</th>
                        <th class="text-center px-3">Qty</th>
                        <th class="text-right px-3">Harga</th>
                        <th class="text-right px-3">Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($order->items as $item)
                        <tr class="border-b hover:bg-gray-50 transition">
                            <td class="py-2 px-3">{{ $item->product->name ?? 'Produk dihapus' }}</td>
                            <td class="text-center px-3">{{ $item->quantity }}</td>
                            <td class="text-right px-3">Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                            <td class="text-right px-3">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="mt-6 flex justify-end">
            <a href="{{ url()->previous() }}"
               class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded transition">
                Kembali
            </a>

            <a href="{{ route('transactions.pdf', $order->id) }}"
               class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded transition ml-2"
               target="_blank">
                <i class="fa-solid fa-file-pdf mr-1"></i> Cetak ke PDF
            </a>
        </div>

    </div>
</div>
@endsection
