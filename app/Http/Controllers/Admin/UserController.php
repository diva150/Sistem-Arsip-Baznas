<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Role;
use App\Models\ActivityLog;
use App\Models\TrustedDeviceToken;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $query = User::with('role');

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function($q) use ($s) {
                $q->where('name', 'like', "%{$s}%")
                  ->orWhere('username', 'like', "%{$s}%")
                  ->orWhere('email', 'like', "%{$s}%")
                  ->orWhere('nip', 'like', "%{$s}%");
            });
        }

        if ($request->filled('role_id')) {
            $query->where('role_id', $request->role_id);
        }

        $users = $query->latest()->paginate(15)->withQueryString();
        $roles = Role::all();

        return view('admin.users.index', compact('users', 'roles'));
    }

    public function create()
    {
        $roles = Role::all();
        return view('admin.users.create', compact('roles'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:50|unique:users,username',
            'email' => 'required|email|max:255|unique:users,email',
            'password' => 'required|string|min:6',
            'role_id' => 'required|exists:roles,id',
            'nip' => 'nullable|string|max:50',
            'phone' => 'nullable|string|max:30',
            'is_active' => 'boolean',
        ]);

        $data['password'] = Hash::make($data['password']);
        $data['is_active'] = $request->has('is_active');

        $user = User::create($data);

        ActivityLog::record(
            'create',
            'pengaturan',
            (string) $user->id,
            "Menambahkan pengguna baru: {$user->name} ({$user->username}) dengan jabatan {$user->role?->display_name}."
        );

        return redirect()->route('admin.users.index')->with('success', 'Pengguna berhasil ditambahkan.');
    }

    public function edit(User $user)
    {
        $roles = Role::all();
        return view('admin.users.edit', compact('user', 'roles'));
    }

    public function update(Request $request, User $user)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:50|unique:users,username,' . $user->id,
            'email' => 'required|email|max:255|unique:users,email,' . $user->id,
            'password' => 'nullable|string|min:6',
            'role_id' => 'required|exists:roles,id',
            'nip' => 'nullable|string|max:50',
            'phone' => 'nullable|string|max:30',
            'is_active' => 'boolean',
        ]);

        $passwordChanged = !empty($data['password']);
        if ($passwordChanged) {
            $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password']);
        }

        $data['is_active'] = $request->has('is_active');
        $user->update($data);

        if ($passwordChanged || !$data['is_active']) {
            TrustedDeviceToken::where('user_id', $user->id)->delete();
        }

        ActivityLog::record(
            'update',
            'pengaturan',
            (string) $user->id,
            "Memperbarui data akun pengguna: {$user->name} ({$user->username})."
        );

        return redirect()->route('admin.users.index')->with('success', 'Data pengguna berhasil diperbarui.');
    }

    public function destroy(User $user)
    {
        if ($user->id === auth()->id()) {
            return back()->with('error', 'Anda tidak dapat menghapus akun Anda sendiri.');
        }

        $nama = $user->name;
        $uname = $user->username;
        $userId = (string) $user->id;
        TrustedDeviceToken::where('user_id', $user->id)->delete();
        $user->delete();

        ActivityLog::record(
            'delete',
            'pengaturan',
            $userId,
            "Menghapus akun pengguna: {$nama} ({$uname})."
        );

        return redirect()->route('admin.users.index')->with('success', "Pengguna {$nama} berhasil dihapus.");
    }
}
