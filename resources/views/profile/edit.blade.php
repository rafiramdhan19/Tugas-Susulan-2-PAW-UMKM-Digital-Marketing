@extends('layouts.app')
@section('title', 'Profil')
@section('content')
<form method="POST" action="{{ route('profile.update') }}" class="max-w-xl mx-auto bg-white p-6 rounded shadow space-y-4">
    @csrf @method('PUT')
    <h1 class="text-xl font-bold">Profil & Alamat</h1>
    @if($user->isSeller())
        <p class="text-sm text-amber-700 bg-amber-50 p-2 rounded">Lokasi ini dipakai sebagai <b>asal pengiriman</b> untuk menghitung ongkir.</p>
        <input name="store_name" value="{{ old('store_name', $user->store_name) }}" placeholder="Nama toko" class="border rounded px-3 py-2 w-full">
    @endif
    <input name="name" value="{{ old('name', $user->name) }}" placeholder="Nama" class="border rounded px-3 py-2 w-full" required>
    <input name="phone" value="{{ old('phone', $user->phone) }}" placeholder="No. HP" class="border rounded px-3 py-2 w-full" required>
    <textarea name="address" rows="3" placeholder="Alamat lengkap" class="border rounded px-3 py-2 w-full" required>{{ old('address', $user->address) }}</textarea>
    @include('partials.destination-picker', ['id' => 'profile', 'selectedId' => $user->destination_id, 'selectedLabel' => $user->destination_label])
    <button class="bg-emerald-600 text-white px-4 py-2 rounded">Simpan</button>
</form>
@endsection
