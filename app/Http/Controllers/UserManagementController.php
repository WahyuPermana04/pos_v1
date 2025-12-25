<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;

class UserManagementController extends Controller
{
    public function index()
    {
        $users = User::with('roles')->orderBy('id')->get();
        return view('users.index', compact('users'));
    }

    public function create()
    {
        $roles = Role::where('status','aktif')->orderBy('nama_role')->get();
        return view('users.create', compact('roles'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'username' => 'required|unique:users',
            'password' => 'required|min:6',
            'role_id' => 'required|exists:roles,id',
        ]);

        $user = User::create([
            'nama' => $request->nama,
            'username' => $request->username,
            'password' => Hash::make($request->password),
            'status' => 'aktif',
        ]);

        $user->roles()->sync([$request->role_id]);

        return redirect()->route('users.index')->with('success','User berhasil ditambahkan');
    }

    public function edit(User $user)
    {
        $roles = Role::where('status','aktif')->orderBy('nama_role')->get();
        $currentRole = $user->roles->first()?->id;
        return view('users.edit', compact('user','roles','currentRole'));
    }

    public function update(Request $request, User $user)
    {
        // 1️⃣ VALIDASI (role wajib hanya jika bukan super admin)
        $rules = [
            'nama' => 'required',
            'username' => ['required', Rule::unique('users')->ignore($user->id)],
            'password' => 'nullable|min:6',
        ];

        if ($user->id !== 1) {
            $rules['role_id'] = 'required|exists:roles,id';
        }

        $request->validate($rules);

        // 2️⃣ UPDATE DATA USER
        $user->nama = $request->nama;
        $user->username = $request->username;

        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        $user->save();

        // 3️⃣ UPDATE ROLE (KECUALI SUPER ADMIN)
        if ($user->id !== 1) {
            $user->roles()->sync([$request->role_id]);
        }

        return redirect()
            ->route('users.index')
            ->with('success','User berhasil diupdate');
    }


    public function toggle(User $user)
    {
        if ($user->is_super_admin) {
            abort(403, 'Super Admin tidak boleh dinonaktifkan');
        }

        $user->status = $user->status === 'aktif' ? 'nonaktif' : 'aktif';
        $user->save();

        return back();
    }
}
