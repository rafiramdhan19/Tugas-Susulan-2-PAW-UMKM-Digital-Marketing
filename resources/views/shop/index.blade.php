@extends('layouts.app')
@section('content')
<form method="GET" class="flex flex-wrap gap-2 mb-6">
    <input name="q" value="{{ request('q') }}" placeholder="Cari produk UMKM..." class="border rounded px-3 py-2 flex-1 min-w-[200px]">
    <select name="category" class="border rounded px-3 py-2">
        <option value="">Semua kategori</option>
        @foreach($categories as $c)<option value="{{ $c->id }}" @selected(request('category') == $c->id)>{{ $c->name }}</option>@endforeach
    </select>
    <button class="bg-emerald-600 text-white px-4 rounded">Cari</button>
</form>

<div class="grid grid-cols-2 md:grid-cols-4 gap-4">
    @forelse($products as $p)
        <a href="{{ route('shop.show', $p) }}" class="bg-white rounded shadow hover:shadow-lg overflow-hidden">
            <img src="{{ $p->photo_url }}" alt="{{ $p->name }}" class="w-full h-36 object-cover">
            <div class="p-3">
                <div class="font-semibold line-clamp-2">{{ $p->name }}</div>
                <div class="text-emerald-700 font-bold">Rp {{ number_format($p->price, 0, ',', '.') }}</div>
                <div class="text-xs text-gray-500">{{ $p->seller->store_name ?? $p->seller->name }} · {{ $p->category->name }}</div>
            </div>
        </a>
    @empty
        <p class="col-span-full text-gray-500">Belum ada produk.</p>
    @endforelse
</div>
<div class="mt-6">{{ $products->links() }}</div>
@endsection
