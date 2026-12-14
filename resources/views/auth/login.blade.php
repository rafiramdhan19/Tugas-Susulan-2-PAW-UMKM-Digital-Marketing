@extends('layouts.app')
@section('title', 'Masuk')
@section('content')
<form method="POST" action="{{ route('login') }}" class="max-w-md mx-auto bg-white p-6 rounded shadow space-y-4">
    @csrf
    <h1 class="text-xl font-bold">Masuk</h1>
    <input type="email" name="email" value="{{ old('email') }}" placeholder="Email" class="border rounded px-3 py-2 w-full" required>
    <input type="password" name="password" placeholder="Password" class="border rounded px-3 py-2 w-full" required>
    <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="remember"> Ingat saya</label>
    <button class="bg-emerald-600 text-white px-4 py-2 rounded w-full">Masuk</button>
</form>
@endsection
