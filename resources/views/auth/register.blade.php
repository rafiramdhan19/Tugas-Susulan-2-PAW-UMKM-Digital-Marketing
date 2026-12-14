@extends('layouts.app')
@section('title', 'Daftar')
@section('content')
<form method="POST" action="{{ route('register') }}" class="max-w-md mx-auto bg-white p-6 rounded shadow space-y-4" x-data>
    @csrf
    <h1 class="text-xl font-bold">Daftar Akun</h1>
    <select name="role" id="role" class="border rounded px-3 py-2 w-full">
        <option value="buyer" @selected(old('role') === 'buyer')>Pembeli</option>
        <option value="seller" @selected(old('role') === 'seller')>Penjual (UMKM)</option>
    </select>
    <input name="name" value="{{ old('name') }}" placeholder="Nama lengkap" class="border rounded px-3 py-2 w-full" required>
    <input name="store_name" id="store_name" value="{{ old('store_name') }}" placeholder="Nama usaha / toko" class="border rounded px-3 py-2 w-full hidden">
    <input type="email" name="email" value="{{ old('email') }}" placeholder="Email" class="border rounded px-3 py-2 w-full" required>
    <input type="password" name="password" placeholder="Password (min. 8 karakter)" class="border rounded px-3 py-2 w-full" required>
    <input type="password" name="password_confirmation" placeholder="Ulangi password" class="border rounded px-3 py-2 w-full" required>
    <button class="bg-emerald-600 text-white px-4 py-2 rounded w-full">Daftar</button>
</form>
@push('scripts')
<script>
    const role = document.getElementById('role'), store = document.getElementById('store_name');
    const toggle = () => store.classList.toggle('hidden', role.value !== 'seller');
    role.addEventListener('change', toggle); toggle();
</script>
@endpush
@endsection
