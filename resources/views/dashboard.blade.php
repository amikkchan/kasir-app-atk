@extends('layouts.main')

@section('content')
<div class="py-6 w-full">
    {{-- 1. HEADER SECTION --}}
    <div class="flex items-center justify-between flex-wrap gap-3 mb-6">
        <div>
            <p class="card-title text-sky-400 uppercase tracking-widest text-xs font-bold">Ringkasan Sistem</p>
            <h2 class="text-3xl font-bold text-white tracking-tight">Dashboard Admin</h2>
        </div>
        <div class="flex gap-3">
            <a href="{{ route('admin.logs.index') }}" class="btn-ghost border-slate-700 text-slate-300">
                <i class="fa-solid fa-clock-rotate-left mr-2"></i> Riwayat Log
            </a>
            <a href="{{ route('admin.pos') }}" class="btn-primary bg-gradient-to-r from-sky-600 to-indigo-600 hover:from-sky-500 hover:to-indigo-500 shadow-lg shadow-sky-900/40 border-none text-white px-6">
                <i class="fa-solid fa-plus mr-2"></i> Transaksi Baru
            </a>
        </div>
    </div>

    {{-- 2. STATISTIC CARDS --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        {{-- Total Produk --}}
        <div class="glass-panel p-6 flex items-start gap-5 border border-white/5 hover:border-sky-500/30 transition-all duration-300 group">
            <div class="h-14 w-14 rounded-2xl bg-gradient-to-br from-sky-500 to-cyan-400 flex items-center justify-center text-xl text-white shadow-xl shadow-sky-500/20 group-hover:scale-110 transition-transform">
                <i class="fa-solid fa-box"></i>
            </div>
            <div>
                <p class="text-slate-400 text-[10px] font-bold uppercase">Total Produk</p>
                <p class="text-2xl font-bold text-white mt-1">{{ $totalProducts ?? 0 }}</p>
            </div>
        </div>

        {{-- Omzet Lunas --}}
        <div class="glass-panel p-6 flex items-start gap-5 border border-white/5 hover:border-emerald-500/30 transition-all duration-300 group">
            <div class="h-14 w-14 rounded-2xl bg-gradient-to-br from-emerald-400 to-teal-500 flex items-center justify-center text-xl text-white shadow-xl shadow-emerald-500/20 group-hover:scale-110 transition-transform">
                <i class="fa-solid fa-money-bill-wave"></i>
            </div>
            <div>
                <p class="text-slate-400 text-[10px] font-bold uppercase">Omzet Lunas</p>
                <p class="text-2xl font-bold text-white mt-1">Rp {{ number_format($totalSales ?? 0, 0, ',', '.') }}</p>
            </div>
        </div>

        {{-- Total Nilai Aset --}}
        <div class="glass-panel p-6 flex items-start gap-5 border border-white/5 hover:border-indigo-500/30 transition-all duration-300 group">
            <div class="h-14 w-14 rounded-2xl bg-gradient-to-br from-indigo-500 to-purple-500 flex items-center justify-center text-xl text-white shadow-xl shadow-indigo-500/20 group-hover:scale-110 transition-transform">
                <i class="fa-solid fa-vault"></i>
            </div>
            <div>
                <p class="text-slate-400 text-[10px] font-bold uppercase tracking-tighter">Total Nilai Aset</p>
                <p class="text-2xl font-bold text-white mt-1">Rp {{ number_format($totalAssetValue ?? 0, 0, ',', '.') }}</p>
            </div>
        </div>

        {{-- Cancelled --}}
        <div class="glass-panel p-6 flex items-start gap-5 border border-white/5 hover:border-rose-500/30 transition-all duration-300 group">
            <div class="h-14 w-14 rounded-2xl bg-gradient-to-br from-rose-500 to-orange-400 flex items-center justify-center text-xl text-white shadow-xl shadow-rose-500/20 group-hover:scale-110 transition-transform">
                <i class="fa-solid fa-ban"></i>
            </div>
            <div>
                <p class="text-slate-400 text-[10px] font-bold uppercase">Cancelled</p>
                <p class="text-2xl font-bold text-white mt-1">{{ $totalCancelled ?? 0 }}</p>
            </div>
        </div>
    </div>

    {{-- 3. TABEL & AUDIT TRAIL --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-8">
        {{-- Tabel Transaksi --}}
        <div class="glass-panel p-6 border border-white/5 shadow-2xl">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-xl font-bold text-white tracking-tight">5 Transaksi Terbaru</h3>
                <a href="{{ route('admin.orders.index') }}" class="text-[10px] text-slate-400 hover:text-white transition uppercase font-bold tracking-widest">Lihat Semua</a>
            </div>
            <div class="overflow-x-auto text-sm text-left">
                <table class="w-full">
                    <thead class="text-slate-500 border-b border-white/5 uppercase text-[10px] font-bold">
                        <tr>
                            <th class="py-3 px-2">Invoice</th>
                            <th class="py-3 px-2 text-right">Total</th>
                            <th class="py-3 px-2 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-white/5">
                        @forelse (($recentOrders ?? collect([])) as $order)
                        <tr class="hover:bg-white/5 transition group">
                            <td class="py-4 px-2">
                                <span class="text-sky-300 font-mono group-hover:text-sky-200 transition">{{ $order->invoice ?? '-' }}</span>
                                <p class="text-[10px] text-slate-500 mt-1">{{ optional($order->created_at)->diffForHumans() }}</p>
                            </td>
                            <td class="py-4 px-2 text-right font-bold text-white">Rp {{ number_format($order->total ?? 0, 0, ',', '.') }}</td>
                            <td class="py-4 px-2 text-center">
                                <div class="flex items-center justify-center gap-2">
                                    <a href="{{ route('admin.orders.edit', $order->id) }}" class="p-2 rounded-lg bg-amber-500/10 text-amber-500 hover:bg-amber-500 hover:text-white transition shadow-sm" title="Edit">
                                        <i class="fa-solid fa-pen-to-square text-xs"></i>
                                    </a>
                                    <form action="{{ route('admin.orders.destroy', $order->id) }}" method="POST" onsubmit="return confirm('Yakin mau hapus transaksi ini? Stok bakal balik otomatis!')" class="inline">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="p-2 rounded-lg bg-rose-500/10 text-rose-500 hover:bg-rose-500 hover:text-white transition shadow-sm" title="Hapus">
                                            <i class="fa-solid fa-trash text-xs"></i>
                                        </button>
                                    </form>
                                    <a href="{{ route('admin.orders.pdf', $order->id) }}" target="_blank" class="p-2 rounded-lg bg-emerald-500/10 text-emerald-500 hover:bg-emerald-500 hover:text-white transition shadow-sm" title="PDF">
                                        <i class="fa-solid fa-file-pdf text-xs"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="3" class="py-10 text-center text-slate-500 italic">Belum ada transaksi.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Audit Trail --}}
        <div class="glass-panel p-6 border border-white/5 shadow-2xl">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-xl font-bold text-white tracking-tight">Audit Trail</h3>
                <a href="{{ route('admin.logs.index') }}" class="text-[11px] font-bold text-sky-400 hover:text-sky-300 underline">SEMUA LOG</a>
            </div>
            <div class="space-y-4">
                @forelse(($recentLogs ?? collect([])) as $log)
                <div class="flex gap-4 p-3 rounded-2xl bg-white/5 border border-white/5 hover:bg-white/10 transition">
                    <div class="flex-1 min-w-0 text-xs text-slate-400">
                        <div class="flex justify-between">
                            <p class="font-bold text-white">{{ $log->user->name ?? 'System' }}</p>
                            <p class="text-[9px] font-mono">{{ $log->created_at->diffForHumans() }}</p>
                        </div>
                        <p class="mt-1 leading-relaxed">{{ $log->description }}</p>
                    </div>
                </div>
                @empty
                <div class="text-center py-10 text-slate-500 italic text-xs">Aktivitas belum tercatat.</div>
                @endforelse
            </div>
        </div>
    </div>

    {{-- 4. 📊 CHART SECTION (DI BAWAH) --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <div class="lg:col-span-2 glass-panel p-6 border border-white/5">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-lg font-bold text-white tracking-tight">Tren Transaksi {{ date('Y') }}</h3>
                <span class="text-[10px] bg-sky-500/20 text-sky-400 px-2 py-1 rounded-md font-bold uppercase">Per Bulan</span>
            </div>
            <div class="h-[300px]">
                <canvas id="salesChart"></canvas>
            </div>
        </div>

        <div class="glass-panel p-6 border border-white/5">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-lg font-bold text-white tracking-tight">Proporsi Kategori</h3>
                <span class="text-[10px] bg-pink-500/20 text-pink-400 px-2 py-1 rounded-md font-bold uppercase">Kategori</span>
            </div>
            <div class="h-[300px] flex items-center justify-center">
                <canvas id="categoryChart"></canvas>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Bar Chart
    new Chart(document.getElementById('salesChart'), {
        type: 'bar',
        data: {
            labels: ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'],
            datasets: [{
                label: 'Transaksi Lunas',
                data: @json($monthlySales ?? []),
                backgroundColor: 'rgba(56, 189, 248, 0.4)',
                borderColor: '#0ea5e9',
                borderWidth: 2,
                borderRadius: 5
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                y: { beginAtZero: true, grid: { color: 'rgba(255,255,255,0.05)' }, ticks: { color: '#64748b' } },
                x: { grid: { display: false }, ticks: { color: '#64748b' } }
            },
            plugins: { legend: { display: false } }
        }
    });

    // Doughnut Chart
    new Chart(document.getElementById('categoryChart'), {
        type: 'doughnut',
        data: {
            labels: @json($categoryLabels ?? []),
            datasets: [{
                data: @json($categoryData ?? []),
                backgroundColor: ['#f472b6', '#38bdf8', '#fbbf24', '#a78bfa', '#34d399', '#f87171'],
                borderWidth: 0
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            cutout: '75%',
            plugins: {
                legend: { position: 'bottom', labels: { color: '#64748b', font: { size: 10 }, padding: 20 } }
            }
        }
    });
</script>
@endsection