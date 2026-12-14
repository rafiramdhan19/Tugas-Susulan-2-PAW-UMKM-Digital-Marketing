@extends('layouts.app')
@section('title', $product->name)
@section('content')
<div class="bg-white rounded shadow p-6 grid md:grid-cols-2 gap-6">
    <img src="{{ $product->photo_url }}" alt="{{ $product->name }}" class="w-full rounded">
    <div class="space-y-3">
        <h1 class="text-2xl font-bold">{{ $product->name }}</h1>
        <div class="text-2xl text-emerald-700 font-bold">Rp {{ number_format($product->price, 0, ',', '.') }}</div>
        <div class="text-sm text-gray-600">Toko: <b>{{ $product->seller->store_name ?? $product->seller->name }}</b> ({{ $product->seller->destination_label ?? 'lokasi belum diatur' }})</div>
        <div class="text-sm text-gray-600">Kategori: {{ $product->category->name }} · Berat: {{ $product->weight }} g · Stok: {{ $product->stock }}</div>
        <p>{{ $product->description }}</p>

        @auth
            @if(auth()->user()->isBuyer() && $product->stock > 0)
                <form method="POST" action="{{ route('cart.store', $product) }}" class="flex gap-2">
                    @csrf
                    <input type="number" name="qty" value="1" min="1" max="{{ $product->stock }}" class="border rounded px-3 py-2 w-24">
                    <button class="bg-emerald-600 text-white px-4 py-2 rounded">+ Keranjang</button>
                </form>
            @endif
        @else
            <a href="{{ route('login') }}" class="inline-block bg-emerald-600 text-white px-4 py-2 rounded">Masuk untuk membeli</a>
        @endauth
        @if($product->stock < 1)<p class="text-red-600 font-semibold">Stok habis</p>@endif
    </div>
</div>
@endsection
