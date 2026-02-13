<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class DataUserController extends Controller
{
    public function index(Request $request)
    {
        $query = User::orderBy('created_at', 'desc');

        // Search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('username', 'like', '%' . $search . '%')
                  ->orWhere('name', 'like', '%' . $search . '%')
                  ->orWhere('role', 'like', '%' . $search . '%');
            });
        }

        $users = $query->paginate(5);

        return view('admin.datauser', compact('users'));
    }

    public function store(Request $request)
    {
     $request->validate(
    [
        'username' => 'required|max:255|unique:users,username',
        'password' => 'required|min:6',
        'name'     => 'required|max:255',
        'role'     => 'required|in:admin,kepsek',
    ],
    [
        'username.unique' => 'Username sudah digunakan.',
        'username.required' => 'Username wajib diisi.',
        'password.required' => 'Password wajib diisi.',
        'password.min' => 'Password minimal 6 karakter.',
    ]
);
        // Create user
        User::create([
            'username' => $request->username,
            'password' => bcrypt($request->password),
            'name'     => $request->name,
            'role'     => $request->role,
        ]);

        return redirect()->route('admin.datauser.index')
            ->with('success', 'User berhasil ditambahkan!');
    }

    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

      $request->validate(
    [
        'username' => 'required|max:255|unique:users,username,' . $id . ',id_user',
        'name'     => 'required|max:255',
        'role'     => 'required|in:admin,kepsek,siswa',
        'password' => 'nullable|min:6',
    ],
    [
        'username.unique' => 'Username sudah digunakan oleh user lain.',
        'password.min' => 'Password minimal 6 karakter.',
    ]
);


        $userData = [
            'username' => $request->username,
            'name'     => $request->name,
            'role'     => $request->role,
        ];

        // Update password hanya jika diisi
        if ($request->filled('password')) {
            $userData['password'] = bcrypt($request->password);
        }

        $user->update($userData);

        return redirect()->route('admin.datauser.index')
            ->with('success', 'User berhasil diupdate!');
    }

    public function destroy($id)
    {
        $user = User::findOrFail($id);
        $user->delete();

        return redirect()->route('admin.datauser.index')
            ->with('success', 'User berhasil dihapus!');
    }
}
