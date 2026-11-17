<?php

namespace App\Http\Controllers\backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RoleController extends Controller
{
    public function index()
    {
        $roles = Role::withCount('permissions')->latest()->paginate(10);
        return view('backend.role.index', compact('roles'));
    }

    public function create()
    {
        $permissions = $this->groupedPermissions();
        return view('backend.role.create', compact('permissions'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'          => 'required|string|max:255|unique:roles,name',
            'permissions'   => 'array',
            'permissions.*' => 'exists:permissions,name',
        ]);

        $role = Role::create(['name' => $request->name, 'guard_name' => 'web']);
        $role->syncPermissions($request->permissions ?? []);

        return redirect()->route('backend.roles.index')->with('success', 'Role তৈরি হয়েছে।');
    }

    public function edit(Role $role)
    {
        $permissions     = $this->groupedPermissions();
        $rolePermissions = $role->permissions->pluck('name')->toArray();

        return view('backend.role.edit', compact('role', 'permissions', 'rolePermissions'));
    }

    public function update(Request $request, Role $role)
    {
        $request->validate([
            'name'          => 'required|string|max:255|unique:roles,name,' . $role->id,
            'permissions'   => 'array',
            'permissions.*' => 'exists:permissions,name',
        ]);

        $role->update(['name' => $request->name]);
        $role->syncPermissions($request->permissions ?? []);

        return redirect()->route('backend.roles.index')->with('success', 'Role আপডেট হয়েছে।');
    }

    public function destroy(Role $role)
    {
        if ($role->name === 'super-admin') {
            return back()->with('error', 'এই Role ডিলিট করা যাবে না।');
        }

        $role->delete();
        return redirect()->route('backend.roles.index')->with('success', 'Role ডিলিট হয়েছে।');
    }

    // route name jemon backend.members.index theke "members" ber kore module wise group kore
    private function groupedPermissions()
    {
        return Permission::orderBy('name')->get()->groupBy(function ($p) {
            return explode('.', $p->name)[1] ?? 'other';
        });
    }
}
