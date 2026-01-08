@extends('layouts.main')
@section('content')
<h2 class="text-2xl font-bold mb-4">Edit Produk</h2>

<form action="{{ route('admin.products.update', $product->id) }}" method="POST">
    @csrf
    @method('PUT')

    <div class="mb-4">
        <label class="block mb-1">Nama Produk</label>
        <input type="text" name="name" value="{{ old('name', $product->name) }}" class="border p-2 w-full" required>
    </div>

    <div class="mb-4">
        <label class="block mb-1">Harga</label>
        <input type="number" name="price" value="{{ old('price', $product->price) }}" class="border p-2 w-full" required>
    </div>

    <div class="mb-4">
        <label class="block mb-1">Stok</label>
        <input type="number" name="stock" value="{{ old('stock', $product->stock) }}" class="border p-2 w-full" required>
    </div>

    <div class="mb-4">
        <label class="block mb-1">Kategori</label>
        {{-- Ubah name dari category_id menjadi category --}}
        <input type="text" name="category" value="{{ old('category', $product->category) }}" 
               list="category_list" class="border p-2 w-full" required placeholder="Ketik atau pilih kategori...">
        
        {{-- Datalist memberikan saran kategori yang sudah ada di database --}}
        <datalist id="category_list">
            @foreach ($existingCategories as $cat)
                <option value="{{ $cat }}">
            @endforeach
        </datalist>
    </div>

    <div class="flex gap-2">
        <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700 transition">Update Produk</button>
        <a href="{{ route('admin.products.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded">Batal</a>
    </div>
</form>
@endsection