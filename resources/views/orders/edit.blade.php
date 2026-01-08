<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Status Transaksi') }}
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-8 rounded-2xl shadow-lg border border-gray-200 text-gray-800">
                <div class="flex justify-between items-center mb-8 pb-4 border-b">
                    <div>
                        <p class="text-sm text-gray-500 uppercase tracking-widest font-bold">Nomor Invoice</p>
                        <h3 class="text-2xl font-black text-blue-600">{{ $order->invoice }}</h3>
                    </div>
                    <div class="text-right">
                        <p class="text-sm text-gray-500 font-bold uppercase">Status Saat Ini</p>
                        <span class="px-4 py-1 rounded-full text-xs font-black {{ $order->status == 'paid' ? 'bg-green-100 text-green-700' : ($order->status == 'pending' ? 'bg-yellow-100 text-yellow-700' : 'bg-red-100 text-red-700') }}">
                            {{ strtoupper($order->status) }}
                        </span>
                    </div>
                </div>

                <form action="{{ route('admin.orders.update', $order->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="mb-8">
                        <label class="block text-sm font-black text-gray-700 mb-3 uppercase tracking-wider">Pilih Status Baru</label>
                        <select name="status" class="w-full border-2 border-gray-200 rounded-xl p-4 bg-gray-50 text-white-900 font-bold focus:border-blue-500 focus:ring-0 outline-none transition cursor-pointer">
                            <option value="paid" class="text-gray-900 bg-white" {{ $order->status == 'paid' ? 'selected' : '' }}>PAID (Lunas)</option>
                            <option value="pending" class="text-gray-900 bg-white" {{ $order->status == 'pending' ? 'selected' : '' }}>PENDING (Menunggu Pembayaran)</option>
                            <option value="cancelled" class="text-gray-900 bg-white" {{ $order->status == 'cancelled' ? 'selected' : '' }}>CANCELLED (Batalkan Pesanan)</option>
                        </select>
                        <div class="mt-4 p-4 bg-blue-50 border-l-4 border-blue-500 rounded-r-lg">
                            <p class="text-xs text-blue-700 font-medium">
                                <i class="fa-solid fa-circle-info mr-1"></i> 
                                <strong>Catatan:</strong> Mengubah status ke <b>CANCELLED</b> akan otomatis mengembalikan stok barang ke gudang.
                            </p>
                        </div>
                    </div>

                    <div class="flex gap-4">
                        <button type="submit" class="flex-1 bg-blue-600 hover:bg-blue-700 text-white font-black py-4 rounded-xl shadow-lg transition-all active:scale-95">
                            SIMPAN PERUBAHAN
                        </button>
                        <a href="{{ route('admin.orders.index') }}" class="px-8 py-4 bg-red-70 hover:bg-gray-200 text-gray-600 font-bold rounded-xl transition-all">
                            BATAL
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>