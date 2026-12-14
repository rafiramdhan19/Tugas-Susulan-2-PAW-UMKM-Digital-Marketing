@extends('layouts.app')
@section('title', 'Keranjang')
@section('content')
<h1 class="text-xl font-bold mb-4">Keranjang Belanja</h1>
@if($items->isEmpty())
    <p class="text-gray-500">Keranjang kosong. <a href="{{ route('shop.index') }}" class="text-emerald-700 underline">Belanja dulu</a>.</p>
@else
<div class="bg-white rounded shadow overflow-x-auto">
<table class="w-full text-sm">
    <thead class="bg-gray-100 text-left"><tr><th class="p-3">Produk</th><th>Toko</th><th>Harga</th><th>Qty</th><th>Subtotal</th><th></th></tr></thead>
    <tbody>
    @foreach($items as $i)
        <tr class="border-t">
            <td class="p-3">{{ $i->product->name }}</td>
            <td>{{ $i->product->seller->store_name ?? $i->product->seller->name }}</td>
            <td>Rp {{ number_format($i->product->price, 0, ',', '.') }}</td>
            <td>
                <form method="POST" action="{{ route('cart.update', $i) }}" class="flex gap-1">
                    @csrf @method('PUT')
                    <input type="number" name="qty" value="{{ $i->qty }}" min="1" max="{{ $i->product->stock }}" class="border rounded px-2 py-1 w-16">
                    <button class="text-emerald-700">Ubah</button>
                </form>
            </td>
            <td>Rp {{ number_format($i->qty * $i->product->price, 0, ',', '.') }}</td>
            <td>
                <form method="POST" action="{{ route('cart.destroy', $i) }}">@csrf @method('DELETE')
                    <button class="text-red-600">Hapus</button></form>
            </td>
        </tr>
    @endforeach
    </tbody>
</table>
</div>
<div class="mt-4 flex justify-between items-center">
    <div class="text-lg font-bold">Total barang: Rp {{ number_format($total, 0, ',', '.') }}</div>
    <a href="{{ route('checkout.show') }}" class="bg-emerald-600 text-white px-5 py-2 rounded">Checkout</a>
</div>
@endif
@endsection
