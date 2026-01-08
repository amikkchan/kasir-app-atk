@extends('layouts.main')
@section('content')
<div class="max-w-2xl mx-auto">
    <h2 class="text-3xl font-bold text-white mb-6">Tambah Produk ATK</h2>
    <div class="glass p-8 rounded-2xl shadow-xl">
        <form action="{{ route('admin.products.store') }}" method="POST">
            @csrf
            <div class="space-y-5">
                <div>
                    <label class="block text-slate-400 mb-2">Nama Produk</label>
                    <input type="text" name="name" class="w-full bg-slate-900 border border-slate-700 rounded-xl p-3 text-white focus:ring-2 focus:ring-sky-500 outline-none" required>
                </div>
                <div>
                    <label class="block text-slate-400 mb-2">Kategori</label>
                    <select name="category_id" class="w-full bg-slate-900 border border-slate-700 rounded-xl p-3 text-white focus:ring-2 focus:ring-sky-500 outline-none" required>
                        <option value="">-- Pilih Kategori --</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-slate-400 mb-2">Harga (Rp)</label>
                        <input type="number" name="price" class="w-full bg-slate-900 border border-slate-700 rounded-xl p-3 text-white focus:ring-2 focus:ring-sky-500 outline-none" required>
                    </div>
                    <div>
                        <label class="block text-slate-400 mb-2">Stok</label>
                        <input type="number" name="stock" class="w-full bg-slate-900 border border-slate-700 rounded-xl p-3 text-white focus:ring-2 focus:ring-sky-500 outline-none" required>
                    </div>
                </div>
                <button type="submit" class="w-full bg-sky-500 hover:bg-sky-600 text-white font-bold py-3 rounded-xl shadow-lg shadow-sky-500/20 transition">
                    Simpan Produk
                </button>
            </div>
        </form>
    </div>
</div>
@endsection