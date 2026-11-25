<?php

use Illuminate\Database\Migrations\Migration;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

return new class extends Migration
{
    public function up(): void
    {
        $role = Role::firstOrCreate(['name' => 'committee', 'guard_name' => 'web']);
        $permissionNames = [
            'backend.transactions.index',
            'backend.transactions.requests',
            'backend.transactions.show',
            'backend.transactions.receipt',
            'backend.transactions.approve',
            'backend.transactions.reject',
            'backend.loans.index',
            'backend.loans.show',
            'backend.loans.collect',
            'backend.loans.pay',
            'backend.loans.approve',
            'backend.loans.reject',
        ];

        $permissions = collect($permissionNames)->map(fn ($name) => Permission::firstOrCreate([
            'name' => $name,
            'guard_name' => 'web',
        ]));

        $role->givePermissionTo($permissions);
    }

    public function down(): void
    {
        $role = Role::where(['name' => 'committee', 'guard_name' => 'web'])->first();
        if (! $role) return;

        $assigned = \Illuminate\Support\Facades\DB::table('model_has_roles')
            ->where('role_id', $role->id)
            ->exists();
        if (! $assigned) {
            $role->delete();
        }
    }
};
