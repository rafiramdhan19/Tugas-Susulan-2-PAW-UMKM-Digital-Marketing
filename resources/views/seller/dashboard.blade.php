@extends('layouts.app')
@section('title', 'Dashboard Penjual')
@section('content')
<h1 class="text-xl font-bold mb-4">Dashboard Penjual</h1>
@unless(auth()->user()->destination_id)
    <div class="mb-4 p-3 bg-amber-100 text-amber-800 rounded">Atur lokasi asal pengiriman di <a class="underline" href="{{ route('profile.edit') }}">Profil</a> agar pembeli dapat menghitung ongkir.</div>
@endunless

<div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
    @foreach([['Pendapatan', 'Rp '.number_format($stats['revenue'], 0, ',', '.')], ['Pesanan Terbayar', $stats['orders']], ['Perlu Diproses', $stats['pending']], ['Total Produk', $stats['products']]] as [$label, $val])
        <div class="bg-white p-4 rounded shadow"><div class="text-sm text-gray-500">{{ $label }}</div><div class="text-xl font-bold">{{ $val }}</div></div>
    @endforeach
</div>

<div class="grid md:grid-cols-2 gap-6">
    <div class="bg-white p-4 rounded shadow">
        <h2 class="font-semibold mb-2">Produk Terlaris</h2>
        <table class="w-full text-sm">
            @forelse($topProducts as $t)
                <tr class="border-t"><td class="py-1">{{ $t->product_name }}</td><td>{{ $t->total_qty }} terjual</td><td class="text-right">Rp {{ number_format($t->total_sales, 0, ',', '.') }}</td></tr>
            @empty <tr><td class="text-gray-500">Belum ada data.</td></tr> @endforelse
        </table>
    </div>
    <div class="bg-white p-4 rounded shadow">
        <h2 class="font-semibold mb-2">Penjualan 6 Bulan Terakhir</h2>
        <table class="w-full text-sm">
            @forelse($monthly as $ym => $m)
                <tr class="border-t"><td class="py-1">{{ \Carbon\Carbon::createFromFormat('Y-m', $ym)->translatedFormat('F Y') }}</td><td>{{ $m['orders'] }} pesanan</td><td class="text-right">Rp {{ number_format($m['revenue'], 0, ',', '.') }}</td></tr>
            @empty <tr><td class="text-gray-500">Belum ada data.</td></tr> @endforelse
        </table>
    </div>
    <div class="bg-white p-4 rounded shadow md:col-span-2">
        <h2 class="font-semibold mb-2">Stok Menipis (≤ 5)</h2>
        @forelse($lowStock as $p)<div class="text-sm">{{ $p->name }} — sisa <b>{{ $p->stock }}</b></div>@empty <p class="text-sm text-gray-500">Semua stok aman.</p> @endforelse
    </div>
</div>
@endsection
