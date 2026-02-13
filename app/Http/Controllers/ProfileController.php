<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{
    public function update(Request $request)
    {
        $user = auth()->user();

        // 🔥 Validasi
        $request->validate([
            'username' => [
                'required',
                Rule::unique('users', 'username')
                    ->ignore($user->id_user, 'id_user'),
            ],
            'name' => 'required|string|max:100',  // ← tambahkan ini
            'password' => 'nullable|confirmed|min:6',
            'photo' => 'nullable|image|max:2048',
        ]);

        // 🔹 Update foto jika ada
        if ($request->hasFile('photo')) {
            // hapus foto lama jika ada
            if ($user->photo && Storage::disk('public')->exists($user->photo)) {
                Storage::disk('public')->delete($user->photo);
            }

            $user->photo = $request->file('photo')->store('profiles', 'public');
        }

        // 🔹 Update password jika diisi
        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        // 🔹 Update username & name
        $user->username = $request->username;
        $user->name = $request->name; // ← tambahkan ini

        $user->save();

        return back()->with('success', 'Profil berhasil diperbarui');
    }
}
