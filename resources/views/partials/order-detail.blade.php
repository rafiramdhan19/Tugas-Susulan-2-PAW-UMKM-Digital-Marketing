@php
    $badge = ['pending' => 'bg-yellow-100 text-yellow-800', 'paid' => 'bg-blue-100 text-blue-800', 'shipped' => 'bg-indigo-100 text-indigo-800',
              'completed' => 'bg-emerald-100 text-emerald-800', 'cancelled' => 'bg-red-100 text-red-800'];
@endphp
<div class="bg-white rounded shadow p-6 space-y-4">
    <div class="flex justify-between flex-wrap gap-2">
        <h1 class="text-xl font-bold">{{ $order->invoice }}</h1>
        <span class="px-3 py-1 rounded text-sm {{ $badge[$order->status] }}">{{ $order->status_label }}</span>
    </div>
    <div class="text-sm text-gray-600">Tanggal: {{ $order->created_at->format('d M Y H:i') }}</div>

    <table class="w-full text-sm">
        <thead class="bg-gray-100 text-left"><tr><th class="p-2">Produk</th><th>Harga</th><th>Qty</th><th class="text-right p-2">Subtotal</th></tr></thead>
        <tbody>
        @foreach($order->items as $it)
            <tr class="border-t"><td class="p-2">{{ $it->product_name }}</td><td>Rp {{ number_format($it->price, 0, ',', '.') }}</td><td>{{ $it->qty }}</td>
                <td class="text-right p-2">Rp {{ number_format($it->subtotal, 0, ',', '.') }}</td></tr>
        @endforeach
        </tbody>
        <tfoot class="border-t">
            <tr><td colspan="3" class="p-2 text-right">Subtotal</td><td class="text-right p-2">Rp {{ number_format($order->subtotal, 0, ',', '.') }}</td></tr>
            <tr><td colspan="3" class="p-2 text-right">Ongkir ({{ strtoupper($order->courier) }} {{ $order->courier_service }}, {{ $order->total_weight }} g)</td>
                <td class="text-right p-2">Rp {{ number_format($order->shipping_cost, 0, ',', '.') }}</td></tr>
            <tr class="font-bold"><td colspan="3" class="p-2 text-right">Total</td><td class="text-right p-2">Rp {{ number_format($order->total, 0, ',', '.') }}</td></tr>
        </tfoot>
    </table>

    <div class="text-sm">
        <b>Dikirim ke:</b> {{ $order->recipient_name }} ({{ $order->recipient_phone }})<br>
        {{ $order->shipping_address }}<br>{{ $order->destination_label }}<br>
        <b>Estimasi:</b> {{ $order->etd }}
    </div>

    @if($order->tracking_number)
        <div class="border-t pt-3">
            <h2 class="font-semibold">Pelacakan Resi: {{ $order->tracking_number }}</h2>
            @if($track)
                <p class="text-sm mb-2">Status: <b>{{ $track['status'] }}</b></p>
                <ol class="border-l-2 border-emerald-500 pl-4 space-y-2 text-sm">
                    @foreach($track['history'] as $h)
                        <li><div class="text-xs text-gray-500">{{ $h['date'] }} · {{ $h['location'] }}</div>{{ $h['desc'] }}</li>
                    @endforeach
                </ol>
            @else
                <p class="text-sm text-gray-500">Data pelacakan belum tersedia / gagal dimuat.</p>
            @endif
        </div>
    @endif
</div>
