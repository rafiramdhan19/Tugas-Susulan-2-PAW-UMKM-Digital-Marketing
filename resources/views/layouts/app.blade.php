<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'UMKM Digital Marketplace')</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 text-gray-800">
<nav class="bg-white shadow">
    <div class="max-w-6xl mx-auto px-4 py-3 flex flex-wrap items-center gap-4">
        <a href="{{ route('shop.index') }}" class="font-bold text-emerald-700 text-lg">UMKM Digital Marketplace</a>
        <div class="flex-1"></div>
        @auth
            @if(auth()->user()->isBuyer())
                <a href="{{ route('cart.index') }}" class="hover:text-emerald-700">Keranjang</a>
                <a href="{{ route('orders.index') }}" class="hover:text-emerald-700">Pesanan</a>
            @elseif(auth()->user()->isSeller())
                <a href="{{ route('seller.dashboard') }}" class="hover:text-emerald-700">Dashboard</a>
                <a href="{{ route('seller.products.index') }}" class="hover:text-emerald-700">Produk</a>
                <a href="{{ route('seller.orders.index') }}" class="hover:text-emerald-700">Pesanan Masuk</a>
            @else
                <a href="{{ route('admin.dashboard') }}" class="hover:text-emerald-700">Dashboard</a>
                <a href="{{ route('admin.users.index') }}" class="hover:text-emerald-700">Pengguna</a>
                <a href="{{ route('admin.categories.index') }}" class="hover:text-emerald-700">Kategori</a>
            @endif
            <a href="{{ route('profile.edit') }}" class="hover:text-emerald-700">Profil ({{ auth()->user()->name }})</a>
            <form method="POST" action="{{ route('logout') }}">@csrf
                <button class="text-red-600 hover:underline">Keluar</button>
            </form>
        @else
            <a href="{{ route('login') }}" class="hover:text-emerald-700">Masuk</a>
            <a href="{{ route('register') }}" class="bg-emerald-600 text-white px-3 py-1 rounded">Daftar</a>
        @endauth
    </div>
</nav>

<main class="max-w-6xl mx-auto px-4 py-6">
    @if(session('success')) <div class="mb-4 p-3 rounded bg-emerald-100 text-emerald-800">{{ session('success') }}</div> @endif
    @if(session('error'))   <div class="mb-4 p-3 rounded bg-red-100 text-red-800">{{ session('error') }}</div> @endif
    @if($errors->any())
        <div class="mb-4 p-3 rounded bg-red-100 text-red-800">
            <ul class="list-disc ml-5">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
        </div>
    @endif

    @yield('content')
</main>
@stack('scripts')
</body>
</html>
