<?php

namespace App\Http\Controllers;

use App\Models\Role;
use App\Models\Permission;
use Illuminate\Http\Request;

class RoleManagementController extends Controller
{
    public function index()
    {
        $roles = Role::orderBy('nama_role')->get();
        return view('roles.index', compact('roles'));
    }

    public function create()
    {
        return view('roles.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_role' => 'required|unique:roles,nama_role',
            'deskripsi' => 'nullable|string',
        ]);

        Role::create([
            'nama_role' => $request->nama_role,
            'deskripsi' => $request->deskripsi,
        ]);

        return redirect()->route('roles.index')
            ->with('success','Role berhasil dibuat');
    }

    public function edit(Role $role)
    {
        return view('roles.edit', compact('role'));
    }

    public function update(Request $request, Role $role)
    {
        if (in_array($role->nama_role, ['Owner'])) {
            return back()->with('error','Role ini tidak boleh diubah');
        }

        $request->validate([
            'nama_role' => 'required',
            'deskripsi' => 'nullable',
            'status' => 'required|in:aktif,nonaktif',
        ]);

        $role->update([
            'nama_role' => $request->nama_role,
            'deskripsi' => $request->deskripsi,
            'status' => $request->status,
        ]);

        return redirect()
            ->route('roles.index')
            ->with('success','Role berhasil diperbarui');
    }

    public function permissions(Role $role)
    {
        $permissions = Permission::orderBy('kode_permission')->get();

        $rolePermissions = $role->permissions
            ->pluck('id')
            ->toArray();

        return view('roles.permissions', compact(
            'role',
            'permissions',
            'rolePermissions'
        ));
    }

    public function permissionsUpdate(Request $request, Role $role)
    {
        // Super admin role tidak boleh disentuh (AMAN)
        if ($role->nama_role === 'Owner') {
            return back()->with('error', 'Role Owner tidak boleh diubah');
        }

        $permissionIds = $request->permission_ids ?? [];

        $role->permissions()->sync($permissionIds);

        return redirect()
            ->route('roles.index')
            ->with('success', 'Hak akses role berhasil diperbarui');
    }

}
