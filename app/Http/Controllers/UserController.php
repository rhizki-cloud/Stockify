<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use App\Services\ActivityLogService;

class UserController extends Controller
{
    public function index()
    {
        $users = User::orderBy('id')->get();
        return view('users.index', compact('users'));
    }

    public function create()
    {
        return view('users.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|max:255',
            'email' => 'required|email|max:255|unique:users,email',
            'password' => 'required|min:6|confirmed',
            'role' => 'required|in:admin,manager,staff',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
        ]);

        ActivityLogService::log(
            'Tambah User',
            'Menambahkan user: ' . $user->name . ' (' . $user->role . ')'
        );

        return redirect()->route('users.index')
            ->with('success', 'User berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $user = User::findOrFail($id);
        return view('users.edit', compact('user'));
    }

    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $request->validate([
            'name' => 'required|max:255',
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($user->id),
            ],
            'password' => 'nullable|min:6|confirmed',
            'role' => 'required|in:admin,manager,staff',
        ]);

        $oldName = $user->name;
        $oldRole = $user->role;

        $data = [
            'name' => $request->name,
            'email' => $request->email,
            'role' => $request->role,
        ];

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $user->update($data);

        ActivityLogService::log(
            'Update User',
            'Mengubah user dari "' . $oldName . ' (' . $oldRole . ')" menjadi "' . $user->name . ' (' . $user->role . ')"'
        );

        return redirect()->route('users.index')
            ->with('success', 'User berhasil diupdate.');
    }

    public function destroy($id)
    {
        $user = User::findOrFail($id);

        if (auth()->id() == $user->id) {
            return redirect()->route('users.index')
                ->with('error', 'Akun yang sedang login tidak bisa dihapus.');
        }

        if ($user->stockTransactions()->exists()) {
            return redirect()->route('users.index')
                ->with('error', 'User tidak bisa dihapus karena sudah memiliki transaksi stok.');
        }

        $userName = $user->name;
        $userRole = $user->role;

        $user->delete();

        ActivityLogService::log(
            'Hapus User',
            'Menghapus user: ' . $userName . ' (' . $userRole . ')'
        );

        return redirect()->route('users.index')
            ->with('success', 'User berhasil dihapus.');
    }
}