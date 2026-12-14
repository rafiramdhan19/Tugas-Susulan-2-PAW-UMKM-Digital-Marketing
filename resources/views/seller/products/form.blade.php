@extends('layouts.app')
@section('title', $product->exists ? 'Ubah Produk' : 'Tambah Produk')
@section('content')
<form method="POST" enctype="multipart/form-data"
      action="{{ $product->exists ? route('seller.products.update', $product) : route('seller.products.store') }}"
      class="max-w-xl mx-auto bg-white p-6 rounded shadow space-y-3">
    @csrf
    @if($product->exists) @method('PUT') @endif
    <h1 class="text-xl font-bold">{{ $product->exists ? 'Ubah' : 'Tambah' }} Produk</h1>

    <input name="name" value="{{ old('name', $product->name) }}" placeholder="Nama produk" class="border rounded px-3 py-2 w-full" required>
    <select name="category_id" class="border rounded px-3 py-2 w-full" required>
        <option value="">-- kategori --</option>
        @foreach($categories as $c)<option value="{{ $c->id }}" @selected(old('category_id', $product->category_id) == $c->id)>{{ $c->name }}</option>@endforeach
    </select>
    <textarea name="description" rows="4" placeholder="Deskripsi" class="border rounded px-3 py-2 w-full">{{ old('description', $product->description) }}</textarea>
    <div class="grid grid-cols-3 gap-2">
        <input type="number" name="price" value="{{ old('price', $product->price) }}" placeholder="Harga (Rp)" class="border rounded px-3 py-2" required>
        <input type="number" name="stock" value="{{ old('stock', $product->stock ?? 0) }}" placeholder="Stok" class="border rounded px-3 py-2" required>
        <input type="number" name="weight" value="{{ old('weight', $product->weight ?? 500) }}" placeholder="Berat (gram)" class="border rounded px-3 py-2" required>
    </div>
    <div>
        <label class="text-sm">Foto produk (maks. 2 MB)</label>
        <input type="file" name="photo" accept="image/*" class="block w-full text-sm">
        @if($product->photo)<img src="{{ $product->photo_url }}" class="w-24 mt-2 rounded">@endif
    </div>
    <label class="flex items-center gap-2"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $product->exists ? $product->is_active : true))> Tampilkan di etalase</label>
    <div class="flex gap-2">
        <button class="bg-emerald-600 text-white px-4 py-2 rounded">Simpan</button>
        <a href="{{ route('seller.products.index') }}" class="px-4 py-2">Batal</a>
    </div>
</form>
@endsection
