@extends('layouts.app')
@section('title', 'Checkout')
@section('content')
<h1 class="text-xl font-bold mb-4">Checkout</h1>

<form method="POST" action="{{ route('checkout.store') }}" id="checkout-form" class="grid md:grid-cols-2 gap-6">
    @csrf
    <div class="bg-white p-6 rounded shadow space-y-3">
        <h2 class="font-semibold">Alamat Pengiriman</h2>
        <input name="recipient_name" value="{{ old('recipient_name', $user->name) }}" placeholder="Nama penerima" class="border rounded px-3 py-2 w-full" required>
        <input name="recipient_phone" value="{{ old('recipient_phone', $user->phone) }}" placeholder="No. HP penerima" class="border rounded px-3 py-2 w-full" required>
        <textarea name="shipping_address" rows="3" placeholder="Alamat lengkap" class="border rounded px-3 py-2 w-full" required>{{ old('shipping_address', $user->address) }}</textarea>
        @include('partials.destination-picker', ['id' => 'checkout', 'selectedId' => $user->destination_id, 'selectedLabel' => $user->destination_label])
    </div>

    <div class="space-y-4">
        @foreach($groups as $sellerId => $items)
            @php $seller = $items->first()->product->seller; @endphp
            <div class="bg-white p-4 rounded shadow seller-group" data-seller="{{ $sellerId }}">
                <h3 class="font-semibold">{{ $seller->store_name ?? $seller->name }}</h3>
                <ul class="text-sm my-2">
                    @foreach($items as $i)
                        <li>{{ $i->qty }}× {{ $i->product->name }} — Rp {{ number_format($i->qty * $i->product->price, 0, ',', '.') }}</li>
                    @endforeach
                </ul>
                <div class="subtotal hidden">{{ $items->sum(fn($i) => $i->qty * $i->product->price) }}</div>
                <select class="courier border rounded px-3 py-2 w-full">
                    <option value="">-- pilih kurir --</option>
                    @foreach($couriers as $code => $name)<option value="{{ $code }}">{{ $name }}</option>@endforeach
                </select>
                <div class="services mt-2 space-y-1 text-sm"></div>
            </div>
        @endforeach
        <div class="bg-white p-4 rounded shadow">
            <div>Subtotal: <b id="sum-sub">-</b></div>
            <div>Ongkir: <b id="sum-ship">-</b></div>
            <div class="text-lg">Total: <b id="sum-total" class="text-emerald-700">-</b></div>
            <button class="mt-3 bg-emerald-600 text-white px-5 py-2 rounded w-full">Buat Pesanan</button>
        </div>
    </div>
</form>

@push('scripts')
<script>
const fmt = n => 'Rp ' + Number(n).toLocaleString('id-ID');
const groups = [...document.querySelectorAll('.seller-group')];
const shipCost = {};            // seller_id -> ongkir terpilih

function recompute() {
    const sub = groups.reduce((a, g) => a + Number(g.querySelector('.subtotal').textContent), 0);
    const ship = Object.values(shipCost).reduce((a, b) => a + b, 0);
    document.getElementById('sum-sub').textContent = fmt(sub);
    document.getElementById('sum-ship').textContent = Object.keys(shipCost).length === groups.length ? fmt(ship) : '-';
    document.getElementById('sum-total').textContent = Object.keys(shipCost).length === groups.length ? fmt(sub + ship) : '-';
}

async function loadServices(g) {
    const courier = g.querySelector('.courier').value;
    const dest = document.querySelector('.dp-id').value;
    const box = g.querySelector('.services');
    delete shipCost[g.dataset.seller]; box.innerHTML = ''; recompute();
    if (!courier) return;
    if (!dest) return alert('Pilih lokasi tujuan terlebih dahulu.');

    box.textContent = 'Menghitung ongkir...';
    const url = `{{ route('shipping.cost') }}?seller_id=${g.dataset.seller}&destination_id=${dest}&courier=${courier}`;
    const res = await fetch(url, {headers: {'Accept': 'application/json'}});
    const data = await res.json();
    if (!res.ok) { box.textContent = data.message || 'Gagal menghitung ongkir.'; return; }
    if (!data.services.length) { box.textContent = 'Layanan tidak tersedia untuk rute ini.'; return; }

    box.innerHTML = '';
    data.services.forEach(s => {
        const label = document.createElement('label');
        label.className = 'flex items-center gap-2';
        const radio = document.createElement('input');
        radio.type = 'radio'; radio.required = true;
        radio.name = `shipping[${g.dataset.seller}]`;
        radio.value = `${s.courier}|${s.service}`;
        radio.addEventListener('change', () => { shipCost[g.dataset.seller] = s.cost; recompute(); });
        label.append(radio, ` ${String(s.courier).toUpperCase()} ${s.service} — ${fmt(s.cost)} (est. ${s.etd})`);
        box.appendChild(label);
    });
}

groups.forEach(g => g.querySelector('.courier').addEventListener('change', () => loadServices(g)));
document.getElementById('dp-checkout').addEventListener('destination-changed', () => groups.forEach(loadServices));
recompute();
</script>
@endpush
@endsection
