<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $professionalAccess = Permission::firstOrCreate(['name' => 'access professional portal']);
        $patientAccess = Permission::firstOrCreate(['name' => 'access patient portal']);

        Role::firstOrCreate(['name' => 'professional'])->givePermissionTo($professionalAccess);
        Role::firstOrCreate(['name' => 'patient'])->givePermissionTo($patientAccess);
    }
}
