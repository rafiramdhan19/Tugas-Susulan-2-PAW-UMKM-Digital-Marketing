@extends('layouts.app')
@section('title', 'Pesanan Masuk')
@section('content')
<div class="flex justify-between mb-4 flex-wrap gap-2">
    <h1 class="text-xl font-bold">Pesanan Masuk</h1>
    <form method="GET">
        <select name="status" onchange="this.form.submit()" class="border rounded px-3 py-2">
            <option value="">Semua status</option>
            @foreach(\App\Models\Order::STATUS_LABELS as $k => $v)<option value="{{ $k }}" @selected(request('status') === $k)>{{ $v }}</option>@endforeach
        </select>
    </form>
</div>
<div class="bg-white rounded shadow overflow-x-auto">
<table class="w-full text-sm">
    <thead class="bg-gray-100 text-left"><tr><th class="p-3">Invoice</th><th>Pembeli</th><th>Total</th><th>Status</th><th></th></tr></thead>
    <tbody>
    @forelse($orders as $o)
        <tr class="border-t">
            <td class="p-3">{{ $o->invoice }}<div class="text-xs text-gray-500">{{ $o->created_at->format('d M Y H:i') }}</div></td>
            <td>{{ $o->buyer->name }}</td>
            <td>Rp {{ number_format($o->total, 0, ',', '.') }}</td>
            <td>{{ $o->status_label }}</td>
            <td><a href="{{ route('seller.orders.show', $o) }}" class="text-emerald-700 underline">Kelola</a></td>
        </tr>
    @empty <tr><td colspan="5" class="p-4 text-gray-500">Belum ada pesanan.</td></tr> @endforelse
    </tbody>
</table>
</div>
<div class="mt-4">{{ $orders->links() }}</div>
@endsection
