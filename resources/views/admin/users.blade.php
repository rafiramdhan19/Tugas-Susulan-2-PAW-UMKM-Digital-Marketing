@extends('layouts.app')
@section('title', 'Kelola Pengguna')
@section('content')
<div class="flex justify-between mb-4 flex-wrap gap-2">
    <h1 class="text-xl font-bold">Manajemen Pengguna</h1>
    <form method="GET" class="flex gap-2">
        <input name="q" value="{{ request('q') }}" placeholder="Cari nama/email" class="border rounded px-3 py-2">
        <select name="role" class="border rounded px-3 py-2"><option value="">Semua peran</option>
            @foreach(['admin' => 'Admin', 'seller' => 'UMKM', 'buyer' => 'Pembeli'] as $k => $v)<option value="{{ $k }}" @selected(request('role') === $k)>{{ $v }}</option>@endforeach
        </select>
        <button class="bg-gray-700 text-white px-3 rounded">Filter</button>
    </form>
</div>
<div class="bg-white rounded shadow overflow-x-auto">
<table class="w-full text-sm">
    <thead class="bg-gray-100 text-left"><tr><th class="p-3">Nama</th><th>Email</th><th>Peran</th><th>Status</th><th></th></tr></thead>
    <tbody>
    @foreach($users as $u)
        <tr class="border-t">
            <td class="p-3">{{ $u->name }}@if($u->store_name)<div class="text-xs text-gray-500">{{ $u->store_name }}</div>@endif</td>
            <td>{{ $u->email }}</td>
            <td>
                <form method="POST" action="{{ route('admin.users.update', $u) }}" class="flex gap-1">@csrf @method('PUT')
                    <select name="role" class="border rounded px-2 py-1" @disabled($u->id === auth()->id())>
                        @foreach(['admin' => 'Admin', 'seller' => 'UMKM', 'buyer' => 'Pembeli'] as $k => $v)<option value="{{ $k }}" @selected($u->role === $k)>{{ $v }}</option>@endforeach
                    </select>
                    @if($u->id !== auth()->id())<button class="text-emerald-700">Simpan</button>@endif
                </form>
            </td>
            <td>{{ $u->is_active ? 'Aktif' : 'Nonaktif' }}</td>
            <td>@if($u->id !== auth()->id())
                <form method="POST" action="{{ route('admin.users.toggle', $u) }}">@csrf
                    <button class="{{ $u->is_active ? 'text-red-600' : 'text-emerald-700' }}">{{ $u->is_active ? 'Nonaktifkan' : 'Aktifkan' }}</button></form>
            @endif</td>
        </tr>
    @endforeach
    </tbody>
</table>
</div>
<div class="mt-4">{{ $users->links() }}</div>
@endsection
