@extends('layouts.app')
@section('title', 'Produk Saya')
@section('content')
<div class="flex justify-between mb-4">
    <h1 class="text-xl font-bold">Produk Saya</h1>
    <a href="{{ route('seller.products.create') }}" class="bg-emerald-600 text-white px-4 py-2 rounded">+ Tambah Produk</a>
</div>
<div class="bg-white rounded shadow overflow-x-auto">
<table class="w-full text-sm">
    <thead class="bg-gray-100 text-left"><tr><th class="p-3">Foto</th><th>Nama</th><th>Kategori</th><th>Harga</th><th>Stok</th><th>Status</th><th></th></tr></thead>
    <tbody>
    @forelse($products as $p)
        <tr class="border-t">
            <td class="p-3"><img src="{{ $p->photo_url }}" class="w-14 h-14 object-cover rounded"></td>
            <td>{{ $p->name }}</td><td>{{ $p->category->name }}</td>
            <td>Rp {{ number_format($p->price, 0, ',', '.') }}</td><td>{{ $p->stock }}</td>
            <td>{{ $p->is_active ? 'Aktif' : 'Nonaktif' }}</td>
            <td class="flex gap-3 p-3">
                <a href="{{ route('seller.products.edit', $p) }}" class="text-emerald-700">Ubah</a>
                <form method="POST" action="{{ route('seller.products.destroy', $p) }}" onsubmit="return confirm('Hapus produk?')">@csrf @method('DELETE')
                    <button class="text-red-600">Hapus</button></form>
            </td>
        </tr>
    @empty <tr><td colspan="7" class="p-4 text-gray-500">Belum ada produk.</td></tr> @endforelse
    </tbody>
</table>
</div>
<div class="mt-4">{{ $products->links() }}</div>
@endsection
