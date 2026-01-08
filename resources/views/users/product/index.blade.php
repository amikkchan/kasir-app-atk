@extends('layouts.app')

@section('title', 'Daftar Produk')

@section('content')
<div class="max-w-7xl mx-auto px-6 py-8">
    <h1 class="text-2xl font-bold text-gray-800 mb-6">🛍️ Daftar Produk</h1>

    @if(session('success'))
        <div class="mb-4 bg-green-100 text-green-800 px-4 py-2 rounded-lg">
            {{ session('success') }}
        </div>
    @endif

    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
        @forelse($products as $product)
            <div class="bg-white border border-gray-200 rounded-2xl shadow-sm overflow-hidden hover:shadow-md transition duration-200">
                <img src="{{ $product->image_url ?? 'https://via.placeholder.com/400x300' }}" alt="{{ $product->name }}" class="w-full h-48 object-cover">

                <div class="p-4">
                    <h2 class="text-lg font-semibold text-gray-800 truncate">{{ $product->name }}</h2>
                    <p class="text-gray-600 text-sm mt-1 h-10 overflow-hidden">{{ $product->description }}</p>

                    <div class="mt-4 flex items-center justify-between">
                        <span class="text-indigo-600 font-bold text-lg">Rp {{ number_format($product->price, 0, ',', '.') }}</span>

                        <form method="POST" action="{{ route('user.orders.store') }}">
                            @csrf
                            <input type="hidden" name="product_id" value="{{ $product->id }}">
                            <input type="hidden" name="quantity" value="1">
                            <button type="submit" class="bg-indigo-600 text-white px-3 py-2 rounded-lg hover:bg-indigo-700 text-sm font-medium">
                                Beli
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <p class="text-gray-500 col-span-full text-center py-10">Belum ada produk tersedia.</p>
        @endforelse
    </div>

    <div class="mt-6">
        {{ $products->links() }}
    </div>
</div>
@endsection
