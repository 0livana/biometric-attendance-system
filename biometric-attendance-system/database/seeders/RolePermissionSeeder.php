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

            // ICT Administrator
            'ict-admin' => [
                'users.view',

                'student-profiles.view',
                'student-profiles.manage',
                'lecturer-profiles.view',
                'lecturer-profiles.manage',
                'registrations.view',
                'registrations.manage',
                'lecturer-assignments.view',
                'lecturer-assignments.manage',

                'faculties.view',
                'departments.view',
                'programmes.view',
                'levels.view',

                'sessions.view',
                'semesters.view',
                'courses.view',
                'offerings.view',

                'attendance-sessions.view',

                'devices.view',
                'devices.manage',
                'devices.credentials',

                'biometrics.manage',
                'audit.view',

                'attendance-devices.view',
                'attendance-devices.manage',
            ],

            // Head of Department
            'hod' => [
                'sessions.view',
                'semesters.view',

                'courses.view',
                'courses.create',
                'courses.edit',

                'offerings.view',
                'offerings.manage',

                'attendance.view',
                'attendance.corrections.approve',

                'reports.view',
                'reports.export',
            ],

            // Lecturer
            'lecturer' => [
                'attendance.view',
                'attendance.sessions.manage',
                'reports.view',
                'attendance-sessions.view',
                'attendance-sessions.manage',
            ],

            // Student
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
                ->map(function ($slug) use ($permissions) {
                    return $permissions->get($slug)?->id;
                })
                ->filter()
                ->values()
                ->all();

            $role->permissions()->sync($permissionIds);
        }
    }
}