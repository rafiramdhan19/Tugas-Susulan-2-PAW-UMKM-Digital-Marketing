@extends('layouts.app')
@section('title', $order->invoice)
@section('content')
@include('partials.order-detail')
<div class="mt-4 flex gap-2">
    @if($order->status === 'pending')
        <form method="POST" action="{{ route('orders.cancel', $order) }}" onsubmit="return confirm('Batalkan pesanan?')">@csrf
            <button class="bg-red-600 text-white px-4 py-2 rounded">Batalkan Pesanan</button></form>

        <button id="pay-button" type="button" class="bg-emerald-600 text-white px-4 py-2 rounded">
            Bayar Sekarang
        </button>
        <p class="text-sm text-gray-600 self-center">Total tagihan Rp {{ number_format($order->total, 0, ',', '.') }}.</p>
    @endif
    @if($order->status === 'paid')
        <p class="text-sm text-emerald-700 self-center">✅ Pembayaran diterima. Pesanan sedang diproses penjual.</p>
    @endif
    @if($order->status === 'shipped')
        <form method="POST" action="{{ route('orders.complete', $order) }}">@csrf
            <button class="bg-emerald-600 text-white px-4 py-2 rounded">Pesanan Diterima</button></form>
    @endif
</div>

@if($order->status === 'pending')
    <script src="{{ config('services.midtrans.is_production') ? 'https://app.midtrans.com' : 'https://app.sandbox.midtrans.com' }}/snap/snap.js"
            data-client-key="{{ config('services.midtrans.client_key') }}"></script>

    <script>
        const csrf = "{{ csrf_token() }}";

        async function post(url) {
            const res = await fetch(url, {
                method: 'POST',
                headers: { 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json' },
            });
            const data = await res.json();
            if (!res.ok) throw new Error(data.message || 'Terjadi kesalahan');
            return data;
        }

        async function syncAndReload() {
            try { await post("{{ route('orders.sync-payment', $order) }}"); } catch (e) {}
            window.location.reload();
        }

        document.getElementById('pay-button').addEventListener('click', async () => {
            try {
                const { snap_token } = await post("{{ route('orders.pay', $order) }}");
                window.snap.pay(snap_token, {
                    onSuccess: syncAndReload,
                    onPending: syncAndReload,
                    onError:   () => alert('Pembayaran gagal, coba lagi.'),
                    onClose:   () => {},
                });
            } catch (e) {
                alert(e.message);
            }
        });
    </script>
@endif
@endsection