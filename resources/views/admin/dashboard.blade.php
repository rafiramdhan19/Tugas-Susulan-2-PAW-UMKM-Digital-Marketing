@extends('layouts.app')
@section('title', 'Dashboard Admin')
@section('content')
<h1 class="text-xl font-bold mb-4">Dashboard Admin</h1>
<div class="grid grid-cols-2 md:grid-cols-5 gap-4 mb-6">
    @foreach([['UMKM', $stats['sellers']], ['Pembeli', $stats['buyers']], ['Produk', $stats['products']], ['Transaksi', $stats['orders']], ['Nilai Transaksi', 'Rp '.number_format($stats['gmv'], 0, ',', '.')]] as [$l, $v])
        <div class="bg-white p-4 rounded shadow"><div class="text-sm text-gray-500">{{ $l }}</div><div class="text-lg font-bold">{{ $v }}</div></div>
    @endforeach
</div>
<div class="bg-white rounded shadow p-4">
    <h2 class="font-semibold mb-2">Transaksi Terbaru</h2>
    <table class="w-full text-sm">
        @foreach($latestOrders as $o)
            <tr class="border-t"><td class="py-1">{{ $o->invoice }}</td><td>{{ $o->buyer->name }} → {{ $o->seller->store_name ?? $o->seller->name }}</td>
                <td>Rp {{ number_format($o->total, 0, ',', '.') }}</td><td>{{ $o->status_label }}</td></tr>
        @endforeach
    </table>
</div>
@endsection
