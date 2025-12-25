<?php

namespace App\Http\Controllers;

use App\Models\Permission;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PermissionManagementController extends Controller
{
    public function index()
    {
        $permissions = Permission::orderBy('kode_permission')->get();
        return view('permissions.index', compact('permissions'));
    }

    public function create()
    {
        return view('permissions.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'kode_permission' => 'required|unique:permissions,kode_permission',
            'deskripsi' => 'nullable|string',
        ]);

        Permission::create([
            'kode_permission' => $request->kode_permission,
            'deskripsi' => $request->deskripsi,
        ]);

        return redirect()
            ->route('permissions.index')
            ->with('success', 'Permission berhasil ditambahkan');
    }

    public function edit(Permission $permission)
    {
        return view('permissions.edit', compact('permission'));
    }

    public function update(Request $request, Permission $permission)
    {
        $request->validate([
            'kode_permission' => [
                'required',
                Rule::unique('permissions', 'kode_permission')->ignore($permission->id)
            ],
            'deskripsi' => 'nullable|string',
        ]);

        $permission->update([
            'kode_permission' => $request->kode_permission,
            'deskripsi' => $request->deskripsi,
        ]);

        return redirect()
            ->route('permissions.index')
            ->with('success', 'Permission berhasil diupdate');
    }
}
