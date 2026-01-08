@extends('layouts.main')

@section('content')
<div class="py-6 w-full text-white">
    <div class="flex items-center justify-between mb-6">
        <div>
            <p class="text-slate-400 text-sm">Riwayat Transaksi</p>
            <h2 class="text-2xl font-bold">Semua Transaksi</h2>
        </div>
    </div>

    @if (session('success'))
        <div class="bg-emerald-500/10 border border-emerald-500/30 text-emerald-400 p-4 rounded-xl mb-6">
            <i class="fa-solid fa-check-circle mr-2"></i> {{ session('success') }}
        </div>
    @endif

    <div class="bg-slate-800/50 rounded-2xl border border-slate-700 overflow-hidden shadow-xl">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="text-slate-400 border-b border-slate-700 bg-slate-800/50">
                        <th class="p-4 text-left font-semibold">Invoice</th>
                        <th class="p-4 text-left font-semibold">Pelanggan</th>
                        <th class="p-4 text-left font-semibold">Total</th>
                        <th class="p-4 text-center font-semibold">Status</th>
                        <th class="p-4 text-center font-semibold">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-700">
                    @foreach($orders as $order)
                    <tr class="hover:bg-slate-700/30 transition">
                        <td class="p-4 font-mono text-sky-400">{{ $order->invoice }}</td>
                        <td class="p-4">{{ $order->user->name ?? 'Guest' }}</td>
                        <td class="p-4 font-bold text-slate-200">Rp {{ number_format($order->total, 0, ',', '.') }}</td>
                        <td class="p-4 text-center">
                            @php
                                $statusClass = [
                                    'paid' => 'bg-emerald-500/20 text-emerald-400 border-emerald-500/30',
                                    'pending' => 'bg-amber-500/20 text-amber-400 border-amber-500/30',
                                    'cancelled' => 'bg-red-500/20 text-red-400 border-red-500/30'
                                ][$order->status] ?? 'bg-slate-500/20 text-slate-400';
                            @endphp
                            <span class="px-3 py-1 rounded-full text-[10px] font-bold border {{ $statusClass }}">
                                {{ strtoupper($order->status) }}
                            </span>
                        </td>
                        <td class="p-4 text-center">
                            <div class="flex justify-center gap-3">
                                <a href="{{ auth()->user()->role === 'admin' ? route('admin.orders.show', $order->id) : route('customer.orders.show', $order->id) }}" 
                                   class="text-slate-400 hover:text-white transition" title="Detail">
                                    <i class="fa-solid fa-eye"></i>
                                </a>
                                
                                @if(auth()->user()->role === 'admin')
                                <a href="{{ route('admin.orders.edit', $order->id) }}" 
                                   class="text-amber-400 hover:text-amber-300 transition" title="Edit Status">
                                    <i class="fa-solid fa-pen-to-square"></i>
                                </a>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection