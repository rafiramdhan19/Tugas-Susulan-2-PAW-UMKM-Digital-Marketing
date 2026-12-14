<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLogin() { return view('auth.login'); }

    public function login(Request $request)
    {
        $cred = $request->validate(['email' => 'required|email', 'password' => 'required']);

        if (! Auth::attempt($cred + ['is_active' => true], $request->boolean('remember'))) {
            return back()->withErrors(['email' => 'Email/password salah atau akun dinonaktifkan.'])->onlyInput('email');
        }

        $request->session()->regenerate();

        return redirect()->intended($this->home(Auth::user()));
    }

    public function showRegister() { return view('auth.register'); }

    public function register(Request $request)
    {
        $data = $request->validate([
            'name'       => 'required|string|max:100',
            'email'      => 'required|email|unique:users',
            'password'   => 'required|string|min:8|confirmed',
            'role'       => 'required|in:buyer,seller',   // admin hanya lewat seeder
            'store_name' => 'required_if:role,seller|nullable|string|max:100',
        ]);

        $user = User::create($data);
        Auth::login($user);

        return redirect($this->home($user))->with('success', 'Registrasi berhasil. Lengkapi alamat Anda di menu Profil.');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('shop.index');
    }

    private function home(User $user): string
    {
        return match ($user->role) {
            'admin'  => route('admin.dashboard'),
            'seller' => route('seller.dashboard'),
            default  => route('shop.index'),
        };
    }
}
