<?php

namespace Database\Seeders;

use App\Models\MasterForm;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class KomplainVendorSeeder extends Seeder
{
    public function run(): void
    {
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        // Form baru agar Kepala Divisi dan Group Head dapat diatur lewat menu Master Approval
        MasterForm::firstOrCreate(
            ['Nama' => 'Komplain Vendor'],
            ['UserCreate' => 'Administrator']
        );

        // Role GH CCP (Group Head Corporate Procurement)
        Role::firstOrCreate(['name' => 'GH CCP', 'guard_name' => 'web']);

        // Permission menu Komplain Vendor
        $permission = Permission::firstOrCreate([
            'name' => 'komplain-vendor-list',
            'guard_name' => 'web',
        ]);

        if ($adminRole = Role::where('name', 'Admin')->first()) {
            $adminRole->givePermissionTo($permission);
        }
    }
}
