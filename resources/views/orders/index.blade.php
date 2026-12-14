@extends('layouts.app')
@section('title', 'Pesanan Saya')
@section('content')
<h1 class="text-xl font-bold mb-4">Riwayat Pesanan</h1>
<div class="bg-white rounded shadow overflow-x-auto">
<table class="w-full text-sm">
    <thead class="bg-gray-100 text-left"><tr><th class="p-3">Invoice</th><th>Toko</th><th>Total</th><th>Status</th><th></th></tr></thead>
    <tbody>
    @forelse($orders as $o)
        <tr class="border-t">
            <td class="p-3">{{ $o->invoice }}<div class="text-xs text-gray-500">{{ $o->created_at->format('d M Y') }}</div></td>
            <td>{{ $o->seller->store_name ?? $o->seller->name }}</td>
            <td>Rp {{ number_format($o->total, 0, ',', '.') }}</td>
            <td>{{ $o->status_label }}</td>
            <td><a href="{{ route('orders.show', $o) }}" class="text-emerald-700 underline">Detail</a></td>
        </tr>
    @empty
        <tr><td colspan="5" class="p-4 text-gray-500">Belum ada pesanan.</td></tr>
    @endforelse
    </tbody>
</table>
</div>
<div class="mt-4">{{ $orders->links() }}</div>
@endsection
