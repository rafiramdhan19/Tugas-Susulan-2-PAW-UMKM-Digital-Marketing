{{-- Pencarian lokasi via RajaOngkir. Variabel: $id (ID id unik), $selectedId, $selectedLabel --}}
<div id="dp-{{ $id }}" class="space-y-2">
    <label class="block text-sm font-medium">Kecamatan / Kota Tujuan</label>
    <div class="flex gap-2">
        <input type="text" class="dp-q border rounded px-3 py-2 flex-1" placeholder="Ketik min. 3 huruf, mis. Sidoarjo">
        <button type="button" class="dp-btn bg-gray-700 text-white px-3 rounded">Cari</button>
    </div>
    <select class="dp-result border rounded px-3 py-2 w-full hidden"></select>
    <input type="hidden" name="destination_id" class="dp-id" value="{{ old('destination_id', $selectedId) }}">
    <input type="hidden" name="destination_label" class="dp-label" value="{{ old('destination_label', $selectedLabel) }}">
    <p class="dp-current text-sm text-gray-600">Terpilih: <b>{{ old('destination_label', $selectedLabel) ?: '-' }}</b></p>
</div>
@push('scripts')
<script>
(function () {
    const root = document.getElementById('dp-{{ $id }}');
    const q = root.querySelector('.dp-q'), btn = root.querySelector('.dp-btn'), sel = root.querySelector('.dp-result');
    const idEl = root.querySelector('.dp-id'), labelEl = root.querySelector('.dp-label'), cur = root.querySelector('.dp-current b');

    btn.addEventListener('click', async () => {
        if (q.value.length < 3) return alert('Ketik minimal 3 huruf.');
        const res = await fetch(`{{ route('shipping.destinations') }}?q=` + encodeURIComponent(q.value), {headers: {'Accept': 'application/json'}});
        const list = await res.json();
        sel.innerHTML = '';
        sel.add(new Option('-- pilih lokasi --', ''));
        list.forEach(d => sel.add(new Option(d.label, d.id)));
        sel.classList.remove('hidden');
        if (!list.length) alert('Lokasi tidak ditemukan.');
    });

    sel.addEventListener('change', () => {
        if (!sel.value) return;
        idEl.value = sel.value;
        labelEl.value = sel.options[sel.selectedIndex].text;
        cur.textContent = labelEl.value;
        root.dispatchEvent(new CustomEvent('destination-changed', {bubbles: true, detail: {id: idEl.value}}));
    });
})();
</script>
@endpush
