<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Kasir App' }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" />
    <style>
        .glass { background: rgba(30, 41, 59, 0.7); backdrop-filter: blur(10px); border: 1px solid rgba(255,255,255,0.05); }
    </style>
</head>
<body class="bg-[#0b1120] text-slate-200 antialiased font-sans">
    <div class="min-h-screen flex">
        <aside class="w-64 bg-slate-900 border-r border-white/5 p-6 flex flex-col shadow-2xl">
            <h2 class="text-xl font-bold text-white mb-6 flex items-center">
                <i class="fa-solid fa-store text-sky-400 mr-2"></i> ATK JAYA
            </h2>

            <div class="mb-8 p-4 rounded-2xl bg-white/5 border border-white/10">
                <div class="flex flex-col items-center text-center">
                    <div class="relative group">
                        <div class="absolute -inset-1 bg-gradient-to-r from-sky-500 to-indigo-500 rounded-full opacity-20 group-hover:opacity-40 transition blur"></div>
                        <img class="relative h-16 w-16 rounded-full object-cover border-2 border-white/10" 
                             src="{{ Auth::user()->photo ? asset('storage/' . Auth::user()->photo) : 'https://ui-avatars.com/api/?name='.urlencode(Auth::user()->name).'&background=0D8ABC&color=fff' }}" 
                             alt="{{ Auth::user()->name }}">
                        <div class="absolute bottom-0 right-0 h-4 w-4 bg-emerald-500 border-2 border-slate-900 rounded-full"></div>
                    </div>
                    
                    <div class="mt-3">
                        <p class="text-sm font-bold text-white truncate w-40 capitalize">
                            {{ Auth::user()->nickname ?? Auth::user()->name }}
                        </p>
                        <p class="text-[10px] text-sky-400 font-bold uppercase tracking-wider mt-0.5">
                            {{ Auth::user()->role }}
                        </p>
                    </div>

                    <a href="{{ route('profile.edit') }}" class="mt-3 text-[10px] bg-slate-800 hover:bg-sky-500 text-slate-300 hover:text-white px-3 py-1.5 rounded-full transition-all duration-300 border border-white/5">
                        <i class="fa-solid fa-user-gear mr-1"></i> Edit Profil
                    </a>
                </div>
            </div>

            <nav class="space-y-2 flex-1">
                @php $userRole = auth()->user()->role; @endphp
                <a href="{{ route('dashboard') }}" class="flex items-center p-3 rounded-xl hover:bg-white/5 transition {{ request()->routeIs('dashboard') ? 'bg-white/10 text-white font-bold border border-white/10' : '' }}">
                    <i class="fa-solid fa-chart-pie mr-3 text-sky-400"></i> Dashboard
                </a>
                
                @if($userRole === 'admin')
                <a href="{{ route('admin.categories.index') }}" class="flex items-center p-3 rounded-xl hover:bg-white/5 transition {{ request()->routeIs('admin.categories.*') ? 'bg-white/10 text-white font-bold border border-white/10' : '' }}">
                    <i class="fa-solid fa-tags mr-3 text-pink-400"></i> Kategori
                </a>
                <a href="{{ route('admin.products.index') }}" class="flex items-center p-3 rounded-xl hover:bg-white/5 transition {{ request()->routeIs('admin.products.*') ? 'bg-white/10 text-white font-bold border border-white/10' : '' }}">
                    <i class="fa-solid fa-box mr-3 text-emerald-400"></i> Produk
                </a>
                <a href="{{ route('admin.pos') }}" class="flex items-center p-3 rounded-xl hover:bg-white/5 transition {{ request()->routeIs('admin.pos') ? 'bg-white/10 text-white font-bold border border-white/10' : '' }}">
                    <i class="fa-solid fa-cash-register mr-3 text-amber-400"></i> Kasir POS
                </a>
                <a href="{{ route('admin.orders.index') }}" class="flex items-center p-3 rounded-xl hover:bg-white/5 transition {{ request()->routeIs('admin.orders.*') ? 'bg-white/10 text-white font-bold border border-white/10' : '' }}">
                    <i class="fa-solid fa-receipt mr-3 text-indigo-400"></i> Transaksi
                </a>
                <a href="{{ route('admin.reports.index') }}" 
                    class="flex items-center gap-3 p-3 rounded-xl transition {{ request()->routeIs('admin.reports.index') ? 'bg-sky-600 text-white' : 'text-slate-400 hover:bg-white/5' }}">
                        <i class="fa-solid fa-chart-line w-5"></i>
                        <span class="text-sm font-bold">Laporan Keuangan</span>
                 </a>
                @endif
            </nav>

            <form action="{{ route('logout') }}" method="POST" class="mt-auto pt-4 border-t border-white/5">
                @csrf
                <button type="submit" class="w-full text-left p-3 text-red-400 hover:bg-red-500/10 rounded-xl transition flex items-center">
                    <i class="fa-solid fa-right-from-bracket mr-3"></i> Logout
                </button>
            </form>
        </aside>

        <main class="flex-1 p-8 bg-[#0f172a] overflow-y-auto">
            @yield('content')
        </main>
    </div>
</body>
</html>