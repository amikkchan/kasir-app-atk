@extends('layouts.main')

@section('content')
<div class="py-6 w-full space-y-6">
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-4">
        <div>
            <h2 class="text-3xl font-bold text-white tracking-tight">Laporan Keuangan</h2>
            <p class="text-slate-500 text-sm">Analisa pendapatan berdasarkan rentang waktu</p>
        </div>

        {{-- FORM FILTER TANGGAL --}}
        <form action="{{ route('admin.reports.index') }}" method="GET" class="flex flex-wrap gap-3 items-end">
            <div>
                <label class="text-[10px] font-bold text-slate-400 uppercase mb-1 block">Mulai</label>
                <input type="date" name="start_date" value="{{ $startDate->format('Y-m-d') }}" class="bg-white/5 border border-white/10 rounded-lg p-2 text-white text-sm focus:ring-sky-500">
            </div>
            <div>
                <label class="text-[10px] font-bold text-slate-400 uppercase mb-1 block">Sampai</label>
                <input type="date" name="end_date" value="{{ $endDate->format('Y-m-d') }}" class="bg-white/5 border border-white/10 rounded-lg p-2 text-white text-sm focus:ring-sky-500">
            </div>
            <button type="submit" class="bg-sky-600 hover:bg-sky-500 text-white px-4 py-2 rounded-lg font-bold text-sm transition">
                <i class="fa-solid fa-filter mr-2"></i> Filter
            </button>
        </form>
    </div>

    {{-- SUMMARY CARDS --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div class="glass-panel p-6 border border-emerald-500/20">
            <p class="text-xs text-slate-500 font-bold uppercase">Total Omzet (Revenue)</p>
            <p class="text-3xl font-bold text-emerald-400 mt-2">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</p>
        </div>
        <div class="glass-panel p-6 border border-sky-500/20">
            <p class="text-xs text-slate-500 font-bold uppercase">Estimasi Keuntungan (Profit)</p>
            <p class="text-3xl font-bold text-sky-400 mt-2">Rp {{ number_format($totalProfit, 0, ',', '.') }}</p>
        </div>
    </div>

    {{-- TABEL LAPORAN --}}
    <div class="glass-panel p-6 border border-white/5">
        <table class="w-full text-sm text-left">
            <thead class="text-slate-500 border-b border-white/5 uppercase text-[10px] font-bold">
                <tr>
                    <th class="py-3 px-2">Tanggal</th>
                    <th class="py-3 px-2">Invoice</th>
                    <th class="py-3 px-2 text-right">Omzet</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-white/5">
                @forelse($orders as $order)
                <tr class="hover:bg-white/5 transition">
                    <td class="py-4 px-2 text-slate-400 font-mono">{{ $order->created_at->format('d M Y') }}</td>
                    <td class="py-4 px-2 text-white font-bold">{{ $order->invoice }}</td>
                    <td class="py-4 px-2 text-right text-emerald-400 font-bold">Rp {{ number_format($order->total, 0, ',', '.') }}</td>
                </tr>
                @empty
                <tr><td colspan="3" class="py-10 text-center text-slate-500 italic">Data tidak ditemukan untuk rentang ini.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection