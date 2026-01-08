<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Invoice {{ $order->invoice }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; color: #333; }
        h2 { text-align: center; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { border: 1px solid #999; padding: 6px; text-align: left; }
        th { background: #f2f2f2; }
        .right { text-align: right; }
        .center { text-align: center; }
    </style>
</head>
<body>

    <h2>Invoice {{ $order->invoice }}</h2>

    <p><strong>Tanggal:</strong> {{ $order->created_at->format('d M Y H:i') }}</p>
    <p><strong>Status:</strong> {{ ucfirst($order->status) }}</p>

    <table>
        <thead>
            <tr>
                <th>Produk</th>
                <th class="center">Qty</th>
                <th class="right">Harga</th>
                <th class="right">Subtotal</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($order->items as $item)
            <tr>
                <td>{{ $item->product->name ?? 'Produk dihapus' }}</td>
                <td class="center">{{ $item->quantity }}</td>
                <td class="right">Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                <td class="right">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <h3 style="text-align:right; margin-top:20px;">
        Total: Rp {{ number_format($order->total, 0, ',', '.') }}<br>
        Dibayar: Rp {{ number_format($order->paid, 0, ',', '.') }}<br>
        Kembalian: Rp {{ number_format($order->change, 0, ',', '.') }}
    </h3>

    <p style="text-align:center; margin-top:30px;">Terima kasih telah berbelanja!</p>

</body>
</html>
