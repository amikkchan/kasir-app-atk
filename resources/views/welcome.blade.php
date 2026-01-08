<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kasir App</title>

    {{-- Vite CSS & JS --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen overflow-hidden text-slate-100 relative">
    <div class="pointer-events-none absolute inset-0 bg-[radial-gradient(circle_at_15%_20%,rgba(56,189,248,0.18),transparent_28%),radial-gradient(circle_at_85%_10%,rgba(129,140,248,0.14),transparent_24%),radial-gradient(circle_at_50%_80%,rgba(99,102,241,0.1),transparent_34%)]"></div>

    <div class="relative max-w-6xl mx-auto px-6 py-16 flex flex-col lg:flex-row items-center gap-10">
        <div class="flex-1 space-y-5">
            <p class="card-title">Kasir App</p>
            <h1 class="text-4xl sm:text-5xl font-semibold leading-tight text-white">
                Kelola transaksi dan stok <span class="text-sky-300">lebih cepat</span> dengan tampilan futuristik.
            </h1>
            <p class="text-lg text-slate-300">
                Ringkas, bersih, dan siap dipakai untuk tim kasir maupun admin. Pantau penjualan, kategori, dan produk dalam satu layar.
            </p>
            <div class="flex flex-wrap gap-3">
                <a href="{{ route('login') }}" class="btn-primary">
                    <i class="fa-solid fa-arrow-right-to-bracket mr-2"></i> Masuk
                </a>
                <a href="{{ route('register') }}" class="btn-ghost">
                    <i class="fa-solid fa-user-plus mr-2"></i> Daftar
                </a>
            </div>
            <div class="flex items-center gap-3 text-slate-300 pt-2">
                <span class="h-2 w-2 rounded-full bg-emerald-400 animate-pulse"></span>
                <p class="text-sm">Realtime update & pencetakan struk siap pakai</p>
            </div>
        </div>

        <div class="flex-1 w-full">
            <div class="glass-panel p-8 rounded-3xl shadow-2xl shadow-sky-900/30 relative overflow-hidden">
                <div class="absolute -right-10 -top-10 h-48 w-48 rounded-full bg-gradient-to-br from-sky-500/30 to-indigo-500/20 blur-3xl"></div>
                <div class="absolute -left-8 bottom-0 h-32 w-32 rounded-full bg-gradient-to-br from-emerald-400/20 to-cyan-400/10 blur-2xl"></div>

                <div class="flex items-center gap-4 mb-6">
                    <div class="h-12 w-12 rounded-xl bg-gradient-to-br from-sky-500 to-indigo-500 shadow-lg shadow-sky-500/30 flex items-center justify-center">
                        <i class="fa-solid fa-cash-register text-white text-xl"></i>
                    </div>
                    <div>
                        <p class="card-title">Preview Dashboard</p>
                        <p class="text-xl font-semibold text-white">Kasir & Admin</p>
                    </div>
                </div>

                <div class="space-y-3">
                    <div class="glass-panel border border-white/5 p-4 flex items-center justify-between">
                        <div>
                            <p class="card-title">Total Penjualan</p>
                            <p class="text-2xl font-semibold">Rp {{ number_format($totalSales, 0, ',', '.') }}</p>
                        </div>
                        <span class="text-emerald-300 text-sm">Realtime</span>
                    </div>

                    <div class="glass-panel border border-white/5 p-4 flex items-center justify-between">
                        <div>
                            <p class="card-title">Produk Aktif</p>
                            <p class="text-2xl font-semibold">{{ $totalProducts }} item</p>
                        </div>
                        <span class="text-sky-300 text-sm">Terdaftar</span>
                    </div>

                    <div class="glass-panel border border-white/5 p-4 flex items-center justify-between">
                        <div>
                            <p class="card-title">Transaksi Hari Ini</p>
                            <p class="text-2xl font-semibold">{{ $todayOrders }} transaksi</p>
                        </div>
                        <span class="text-amber-300 text-sm">POS Aktif</span>
                    </div>
                </div>
                </div>
            </div>
        </div>
    </div>

    <footer class="relative text-center text-slate-400 text-sm pb-8">
        &copy; {{ date('Y') }} Kasir App — Minimal, cepat, futuristik.
    </footer>
</body>
</html>
