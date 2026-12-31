<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Role;
use App\Models\Permission;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        $permissions = Permission::all()->keyBy('slug');

        $rolePermissions = [

            'ict-admin' => [
                'users.view',
                'faculties.view',
                'departments.view',
                'programmes.view',
                'levels.view',
                'devices.view',
                'devices.manage',
                'devices.credentials',
                'biometrics.manage',
                'audit.view',
            ],

            'hod' => [
                'attendance.view',
                'attendance.corrections.approve',
                'reports.view',
                'reports.export',
            ],

            'lecturer' => [
                'attendance.view',
                'attendance.sessions.manage',
                'reports.view',
            ],

            'student' => [
                'attendance.view',
            ],
        ];

        foreach ($rolePermissions as $roleSlug => $permissionSlugs) {

            $role = Role::where('slug', $roleSlug)->first();

            if (! $role) {
                continue;
            }

            $permissionIds = collect($permissionSlugs)
                ->map(fn ($slug) => $permissions->get($slug)?->id)
                ->filter()
                ->values()
                ->all();

            $role->permissions()->sync($permissionIds);
        }
    }
}