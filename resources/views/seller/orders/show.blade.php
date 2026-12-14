@extends('layouts.app')
@section('title', $order->invoice)
@section('content')
@include('partials.order-detail')

<div class="mt-4 bg-white p-4 rounded shadow flex flex-wrap gap-3 items-end">
    @if($order->status === 'pending')
        <form method="POST" action="{{ route('seller.orders.update', $order) }}">@csrf @method('PUT')
            <input type="hidden" name="action" value="confirm_payment">
            <button class="bg-blue-600 text-white px-4 py-2 rounded">Konfirmasi Pembayaran</button></form>
    @endif
    @if($order->status === 'paid')
        <form method="POST" action="{{ route('seller.orders.update', $order) }}" class="flex gap-2">@csrf @method('PUT')
            <input type="hidden" name="action" value="ship">
            <input name="tracking_number" placeholder="Nomor resi" class="border rounded px-3 py-2" required>
            <button class="bg-indigo-600 text-white px-4 py-2 rounded">Kirim Pesanan</button></form>
    @endif
    @if(in_array($order->status, ['pending', 'paid']))
        <form method="POST" action="{{ route('seller.orders.update', $order) }}" onsubmit="return confirm('Batalkan pesanan?')">@csrf @method('PUT')
            <input type="hidden" name="action" value="cancel">
            <button class="bg-red-600 text-white px-4 py-2 rounded">Batalkan</button></form>
    @endif
</div>
@endsection
