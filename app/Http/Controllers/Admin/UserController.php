<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $users = User::when($request->role, fn ($q, $r) => $q->where('role', $r))
            ->when($request->q, fn ($q, $s) => $q->where(fn ($w) => $w->where('name', 'like', "%$s%")->orWhere('email', 'like', "%$s%")))
            ->latest()->paginate(15)->withQueryString();

        return view('admin.users', compact('users'));
    }

    public function update(Request $request, User $user)
    {
        $data = $request->validate(['role' => 'required|in:admin,seller,buyer']);

        abort_if($user->id === auth()->id(), 422, 'Tidak dapat mengubah akun sendiri.');

        $user->update($data);

        return back()->with('success', 'Peran pengguna diubah.');
    }

    public function toggle(User $user)
    {
        abort_if($user->id === auth()->id(), 422, 'Tidak dapat menonaktifkan akun sendiri.');
        $user->update(['is_active' => ! $user->is_active]);

        return back()->with('success', 'Status akun diperbarui.');
    }
}
