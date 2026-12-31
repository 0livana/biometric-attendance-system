<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Permission;

class PermissionSeeder extends Seeder
{
    public function run(): void
    {
        $permissions = [

            // User management
            ['name' => 'View Users', 'slug' => 'users.view', 'module' => 'Users'],
            ['name' => 'Create Users', 'slug' => 'users.create', 'module' => 'Users'],
            ['name' => 'Edit Users', 'slug' => 'users.edit', 'module' => 'Users'],
            ['name' => 'Deactivate Users', 'slug' => 'users.deactivate', 'module' => 'Users'],

            // Role and permission management
            ['name' => 'View Roles', 'slug' => 'roles.view', 'module' => 'Access Control'],
            ['name' => 'Manage Roles', 'slug' => 'roles.manage', 'module' => 'Access Control'],
            ['name' => 'Manage Permissions', 'slug' => 'permissions.manage', 'module' => 'Access Control'],

            // Institutional management
            ['name' => 'Manage Faculties', 'slug' => 'faculties.manage', 'module' => 'Institution'],
            ['name' => 'Manage Departments', 'slug' => 'departments.manage', 'module' => 'Institution'],
            ['name' => 'Manage Programmes', 'slug' => 'programmes.manage', 'module' => 'Institution'],
            ['name' => 'Manage Academic Levels', 'slug' => 'levels.manage', 'module' => 'Institution'],

            // Academic management
            ['name' => 'Manage Academic Sessions', 'slug' => 'sessions.manage', 'module' => 'Academics'],
            ['name' => 'Manage Courses', 'slug' => 'courses.manage', 'module' => 'Academics'],
            ['name' => 'Manage Course Offerings', 'slug' => 'offerings.manage', 'module' => 'Academics'],
            ['name' => 'Manage Course Registrations', 'slug' => 'registrations.manage', 'module' => 'Academics'],

            // Biometric management
            ['name' => 'Manage Fingerprint Enrolment', 'slug' => 'biometrics.manage', 'module' => 'Biometrics'],

            // Device management
            ['name' => 'View Devices', 'slug' => 'devices.view', 'module' => 'Devices'],
            ['name' => 'Manage Devices', 'slug' => 'devices.manage', 'module' => 'Devices'],
            ['name' => 'Manage Device Credentials', 'slug' => 'devices.credentials', 'module' => 'Devices'],

            // Attendance management
            ['name' => 'View Attendance', 'slug' => 'attendance.view', 'module' => 'Attendance'],
            ['name' => 'Manage Attendance Sessions', 'slug' => 'attendance.sessions.manage', 'module' => 'Attendance'],
            ['name' => 'Approve Attendance Corrections', 'slug' => 'attendance.corrections.approve', 'module' => 'Attendance'],

            // Reports and auditing
            ['name' => 'View Reports', 'slug' => 'reports.view', 'module' => 'Reports'],
            ['name' => 'Export Reports', 'slug' => 'reports.export', 'module' => 'Reports'],
            ['name' => 'View Audit Logs', 'slug' => 'audit.view', 'module' => 'Security'],

            // Faculties added by me
            [
                'name' => 'View Faculties',
                'slug' => 'faculties.view',
                'module' => 'Institution',
            ],
            [
                'name' => 'Create Faculties',
                'slug' => 'faculties.create',
                'module' => 'Institution',
            ],
            [
                'name' => 'Edit Faculties',
                'slug' => 'faculties.edit',
                'module' => 'Institution',
            ],
            [
                'name' => 'View Departments',
                'slug' => 'departments.view',
                'module' => 'Institution',
            ],
            [
                'name' => 'Create Departments',
                'slug' => 'departments.create',
                'module' => 'Institution',
            ],
            [
                'name' => 'Edit Departments',
                'slug' => 'departments.edit',
                'module' => 'Institution',
            ],
            [
                'name' => 'View Programmes',
                'slug' => 'programmes.view',
                'module' => 'Institution',
            ],
            [
                'name' => 'Create Programmes',
                'slug' => 'programmes.create',
                'module' => 'Institution',
            ],
            [
                'name' => 'Edit Programmes',
                'slug' => 'programmes.edit',
                'module' => 'Institution',
            ],
            [
                'name' => 'View Academic Levels',
                'slug' => 'levels.view',
                'module' => 'Institution',
            ],
            [
                'name' => 'Manage Academic Levels',
                'slug' => 'levels.manage',
                'module' => 'Institution',
            ],
        ];

        foreach ($permissions as $permission) {
            Permission::updateOrCreate(
                ['slug' => $permission['slug']],
                $permission
            );
        }
    }
}