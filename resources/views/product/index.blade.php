@extends('layouts.main')

@section('content')
<div class="py-6 w-full">
    <div class="flex items-center justify-between flex-wrap gap-3 mb-6">
        <div>
            <p class="card-title text-slate-400">Manajemen Stok</p>
            <h2 class="text-2xl font-bold text-white">Daftar Produk</h2>
        </div>
        
        @if(auth()->user()->role === 'admin')
            <a href="{{ route('admin.products.create') }}" class="btn-primary bg-sky-500 hover:bg-sky-600 px-4 py-2 rounded-lg text-white font-bold transition">
                <i class="fa-solid fa-plus mr-2"></i> Tambah Produk
            </a>
        @endif
    </div>

    <form action="{{ route('admin.products.index') }}" method="GET" class="mb-6 flex gap-2">
        <div class="relative w-full md:w-1/3">
            <i class="fa-solid fa-magnifying-glass absolute left-3 top-1/2 -translate-y-1/2 text-slate-400"></i>
            <input type="text" name="search" value="{{ request('search') }}" 
                   placeholder="Cari nama produk..." 
                   class="glass-panel w-full pl-10 pr-4 py-2 text-white bg-slate-800 border border-slate-700 rounded-lg focus:ring-2 focus:ring-sky-500 outline-none">
        </div>
        <button type="submit" class="btn-ghost border border-sky-500/50 text-sky-300 px-4 py-2 rounded-lg">Cari</button>
        @if(request('search'))
            <a href="{{ route('admin.products.index') }}" class="btn-ghost border border-slate-500/50 text-slate-300 px-4 py-2 rounded-lg ml-2">Reset</a>
        @endif
    </form>

    @if (session('success'))
        <div class="glass-panel border-emerald-500/30 bg-emerald-500/10 text-emerald-300 p-4 rounded-xl mb-6">
            <i class="fa-solid fa-check-circle mr-2"></i> {{ session('success') }}
        </div>
    @endif

    @forelse ($products as $categoryName => $items)
        <div class="mb-8 bg-slate-800/40 rounded-2xl border border-slate-700 overflow-hidden shadow-xl">
            <div class="bg-slate-700/50 px-6 py-3 border-b border-slate-700">
                <h3 class="text-lg font-bold text-sky-400 italic">
                    📦 {{ $categoryName ?: 'Umum / Tanpa Kategori' }}
                </h3>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="text-slate-400 border-b border-slate-700 bg-slate-800/50">
                            <th class="p-4 text-left font-semibold">Nama Produk</th>
                            <th class="p-4 text-left font-semibold">Harga</th>
                            <th class="p-4 text-center font-semibold">Stok</th>
                            <th class="p-4 text-center font-semibold w-32">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-700">
                        @foreach ($items as $p)
                        <tr class="hover:bg-slate-700/30 transition text-slate-200">
                            <td class="p-4 font-medium">{{ $p->name }}</td>
                            <td class="p-4">Rp {{ number_format($p->price, 0, ',', '.') }}</td>
                            <td class="p-4 text-center">
                                <span class="px-2 py-1 rounded text-xs {{ $p->stock <= 5 ? 'bg-red-500/20 text-red-400' : 'bg-emerald-500/20 text-emerald-400' }}">
                                    {{ $p->stock }}
                                </span>
                            </td>
                            <td class="p-4 text-center">
                                <div class="flex justify-center gap-3">
                                    <a href="{{ route('admin.products.edit', $p->id) }}" class="text-sky-400 hover:text-sky-300 transition">
                                        <i class="fa-solid fa-pen-to-square"></i>
                                    </a>
                                    <form action="{{ route('admin.products.destroy', $p->id) }}" method="POST" onsubmit="return confirm('Yakin mau hapus?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="text-red-500 hover:text-red-400 transition">
                                            <i class="fa-solid fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @empty
        <div class="text-center py-20 bg-slate-800/50 rounded-2xl border border-dashed border-slate-700">
            <i class="fa-solid fa-box-open text-5xl text-slate-600 mb-4"></i>
            <p class="text-slate-400">Produk tidak ditemukan, Bos!</p>
        </div>
    @endforelse
    
</div>
@endsection