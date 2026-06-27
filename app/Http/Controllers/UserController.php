<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    /**
     * Tampilkan daftar user
     */
    public function index()
    {
        $users = User::latest()->paginate(15);
        return view('users.index', compact('users'));
    }

    /**
     * Tampilkan form untuk membuat user baru
     * Catatan: Register ditangani oleh RegisterController
     */
    public function create()
    {
        return redirect()->route('users.register');
    }

    /**
     * Tampilkan form untuk edit user
     */
    public function edit(User $user)
    {
        return view('users.edit', compact('user'));
    }

    /**
     * Update informasi user
     */
    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'role' => 'required|in:owner,staff',
            'is_active' => 'required|boolean',
        ]);

        // Update password jika diisi
        if ($request->filled('password')) {
            $request->validate([
                'password' => 'min:6|confirmed',
            ]);
            $validated['password'] = Hash::make($request->password);
        }

        $user->update($validated);

        return redirect()->route('users.index')->with('success', 'User berhasil diupdate.');
    }

    /**
     * Hapus user (operasi soft - set is_active ke false)
     */
    public function destroy(User $user)
    {
        // Mencegah menghapus diri sendiri
        if ($user->id === Auth::id()) {
            return back()->with('error', 'Anda tidak bisa menghapus akun sendiri.');
        }

        // Set ke inactive alih-alih menghapus
        $user->update(['is_active' => false]);

        return redirect()->route('users.index')->with('success', 'User berhasil dinonaktifkan.');
    }
}
