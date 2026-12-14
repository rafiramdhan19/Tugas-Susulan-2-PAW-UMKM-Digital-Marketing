<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProfileController extends Controller
{
    public function edit() { return view('profile.edit', ['user' => auth()->user()]); }

    public function update(Request $request)
    {
        $data = $request->validate([
            'name'              => 'required|string|max:100',
            'store_name'        => 'nullable|string|max:100',
            'phone'             => 'required|string|max:20',
            'address'           => 'required|string|max:500',
            'destination_id'    => 'required|integer',
            'destination_label' => 'required|string|max:255',
        ]);

        $request->user()->update($data);

        return back()->with('success', 'Profil berhasil disimpan.');
    }
}
