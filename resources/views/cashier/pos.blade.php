@extends('layouts.main')
@section('content')
<div class="flex flex-col lg:flex-row gap-8">
    <div class="lg:w-2/3">
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-2xl font-bold text-white">Kasir POS</h2>
            <input type="text" id="search" placeholder="Cari ATK..." class="bg-slate-900 border border-slate-700 rounded-xl p-2 text-sm w-64 outline-none focus:ring-2 focus:ring-sky-500" oninput="filter()">
        </div>
        <div class="grid grid-cols-2 md:grid-cols-3 gap-4" id="p-list">
            @foreach($products as $p)
            <div class="p-item glass p-4 rounded-2xl cursor-pointer hover:border-sky-500 transition" data-name="{{ strtolower($p->name) }}" onclick="addItem({{ $p->id }}, @js($p->name), {{ $p->price }}, {{ $p->stock }})">
                <div class="text-xs text-sky-400 font-bold mb-1 uppercase tracking-widest">{{ $p->category->name ?? 'Tanpa Kategori' }}</div>
                <h4 class="text-white font-semibold truncate">{{ $p->name }}</h4>
                <div class="flex justify-between items-center mt-3">
                    <span class="text-emerald-400 font-bold">Rp{{ number_format($p->price,0,',','.') }}</span>
                    <span class="text-[10px] bg-slate-700 px-2 py-1 rounded text-slate-300">Stok: {{ $p->stock }}</span>
                </div>
            </div>
            @endforeach
        </div>
    </div>

    <div class="lg:w-1/3">
        <div class="glass p-6 rounded-2xl sticky top-8 border-t-4 border-sky-500">
            <h3 class="text-xl font-bold text-white mb-4"><i class="fa-solid fa-cart-shopping mr-2"></i> Keranjang</h3>
            <form id="posForm" action="{{ route('admin.orders.store') }}" method="POST">
                @csrf
                <div id="cartBody" class="space-y-4 mb-6 max-height-[400px] overflow-y-auto">
                    </div>
                <div class="border-t border-white/5 pt-4 space-y-2">
                    <div class="flex justify-between text-slate-400"><span>Total</span><span class="text-white font-bold" id="total-view">Rp0</span></div>
                    <div class="pt-4">
                        <label class="text-xs text-slate-500 uppercase font-bold">Uang Bayar</label>
                        <input type="number" name="paid" id="paid" class="w-full bg-slate-900 border border-slate-700 p-3 rounded-xl text-white mt-1" placeholder="Masukkan jumlah..." required oninput="calcChange()">
                    </div>
                    <div class="flex justify-between items-center mt-4">
                        <span class="text-sm text-slate-400">Kembalian</span>
                        <span class="text-xl font-bold text-emerald-400" id="change-view">Rp0</span>
                    </div>
                    <button type="submit" class="w-full bg-emerald-500 hover:bg-emerald-600 text-white font-bold py-4 rounded-xl mt-6 shadow-lg shadow-emerald-500/20 transition">
                        PROSES TRANSAKSI
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
let cart = [];
function addItem(id, name, price, stock) {
    let item = cart.find(i => i.id === id);
    if(item) {
        if(item.qty + 1 > stock) return alert('Stok mepet Bos!');
        item.qty++;
    } else {
        if(stock < 1) return alert('Stok abis!');
        cart.push({id, name, price, qty: 1});
    }
    render();
}
function render() {
    const body = document.getElementById('cartBody');
    body.innerHTML = ''; let total = 0;
    cart.forEach((i, idx) => {
        let sub = i.qty * i.price; total += sub;
        body.innerHTML += `<div class="flex justify-between items-center bg-white/5 p-3 rounded-xl">
            <div class="flex-1 pr-2"><div class="text-sm font-semibold truncate text-white">${i.name}</div><div class="text-xs text-slate-500">${i.qty} x Rp${i.price.toLocaleString()}</div></div>
            <div class="text-sm font-bold text-slate-200">Rp${sub.toLocaleString()}</div>
            <button type="button" onclick="cart.splice(${idx},1);render()" class="ml-3 text-red-500 hover:text-red-400"><i class="fa-solid fa-trash-can"></i></button>
        </div>`;
    });
    document.getElementById('total-view').innerText = 'Rp' + total.toLocaleString();
    const form = document.getElementById('posForm');
    form.querySelectorAll('.hidden-item').forEach(e => e.remove());
    cart.forEach(i => {
        let h = document.createElement('input'); h.type='hidden'; h.className='hidden-item';
        h.name='items[]'; h.value=JSON.stringify({product_id: i.id, quantity: i.qty});
        form.appendChild(h);
    });
    calcChange();
}
function calcChange() {
    let t = parseInt(document.getElementById('total-view').innerText.replace(/\D/g,''));
    let p = parseInt(document.getElementById('paid').value || 0);
    let c = p - t;
    document.getElementById('change-view').innerText = c > 0 ? 'Rp' + c.toLocaleString() : 'Rp0';
}
function filter() {
    let s = document.getElementById('search').value.toLowerCase();
    document.querySelectorAll('.p-item').forEach(e => {
        e.style.display = e.dataset.name.includes(s) ? 'block' : 'none';
    });
}
</script>
@endsection