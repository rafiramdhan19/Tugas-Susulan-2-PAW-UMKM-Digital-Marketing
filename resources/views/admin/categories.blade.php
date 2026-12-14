@extends('layouts.app')
@section('title', 'Kategori')
@section('content')
<h1 class="text-xl font-bold mb-4">Kategori Produk</h1>
<form method="POST" action="{{ route('admin.categories.store') }}" class="flex gap-2 mb-4">@csrf
    <input name="name" placeholder="Nama kategori baru" class="border rounded px-3 py-2" required>
    <button class="bg-emerald-600 text-white px-4 rounded">Tambah</button>
</form>
<div class="bg-white rounded shadow">
@foreach($categories as $c)
    <div class="flex items-center gap-3 p-3 border-t first:border-t-0">
        <form method="POST" action="{{ route('admin.categories.update', $c) }}" class="flex gap-2 flex-1">@csrf @method('PUT')
            <input name="name" value="{{ $c->name }}" class="border rounded px-3 py-1 flex-1">
            <button class="text-emerald-700">Simpan</button>
        </form>
        <span class="text-xs text-gray-500">{{ $c->products_count }} produk</span>
        <form method="POST" action="{{ route('admin.categories.destroy', $c) }}" onsubmit="return confirm('Hapus kategori?')">@csrf @method('DELETE')
            <button class="text-red-600">Hapus</button></form>
    </div>
@endforeach
</div>
@endsection
