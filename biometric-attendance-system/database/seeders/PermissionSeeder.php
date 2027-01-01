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
            ['name' => 'View Faculties', 'slug' => 'faculties.view', 'module' => 'Institution'],
            ['name' => 'Create Faculties', 'slug' => 'faculties.create', 'module' => 'Institution'],
            ['name' => 'Edit Faculties', 'slug' => 'faculties.edit', 'module' => 'Institution'],
            ['name' => 'Manage Faculties', 'slug' => 'faculties.manage', 'module' => 'Institution'],

            ['name' => 'View Departments', 'slug' => 'departments.view', 'module' => 'Institution'],
            ['name' => 'Create Departments', 'slug' => 'departments.create', 'module' => 'Institution'],
            ['name' => 'Edit Departments', 'slug' => 'departments.edit', 'module' => 'Institution'],
            ['name' => 'Manage Departments', 'slug' => 'departments.manage', 'module' => 'Institution'],

            ['name' => 'View Programmes', 'slug' => 'programmes.view', 'module' => 'Institution'],
            ['name' => 'Create Programmes', 'slug' => 'programmes.create', 'module' => 'Institution'],
            ['name' => 'Edit Programmes', 'slug' => 'programmes.edit', 'module' => 'Institution'],
            ['name' => 'Manage Programmes', 'slug' => 'programmes.manage', 'module' => 'Institution'],

            ['name' => 'View Academic Levels', 'slug' => 'levels.view', 'module' => 'Institution'],
            ['name' => 'Manage Academic Levels', 'slug' => 'levels.manage', 'module' => 'Institution'],

            // Academic sessions
            ['name' => 'View Academic Sessions', 'slug' => 'sessions.view', 'module' => 'Academics'],
            ['name' => 'Manage Academic Sessions', 'slug' => 'sessions.manage', 'module' => 'Academics'],

            // Semesters
            ['name' => 'View Semesters', 'slug' => 'semesters.view', 'module' => 'Academics'],
            ['name' => 'Manage Semesters', 'slug' => 'semesters.manage', 'module' => 'Academics'],

            // Courses
            ['name' => 'View Courses', 'slug' => 'courses.view', 'module' => 'Academics'],
            ['name' => 'Create Courses', 'slug' => 'courses.create', 'module' => 'Academics'],
            ['name' => 'Edit Courses', 'slug' => 'courses.edit', 'module' => 'Academics'],
            ['name' => 'Manage Courses', 'slug' => 'courses.manage', 'module' => 'Academics'],

            // Course offerings
            ['name' => 'View Course Offerings', 'slug' => 'offerings.view', 'module' => 'Academics'],
            ['name' => 'Manage Course Offerings', 'slug' => 'offerings.manage', 'module' => 'Academics'],

            // Course registrations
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


            // Student profiles
            [
                'name' => 'View Student Profiles',
                'slug' => 'student-profiles.view',
                'module' => 'Students',
            ],
            [
                'name' => 'Manage Student Profiles',
                'slug' => 'student-profiles.manage',
                'module' => 'Students',
            ],

            // Lecturer profiles
            [
                'name' => 'View Lecturer Profiles',
                'slug' => 'lecturer-profiles.view',
                'module' => 'Lecturers',
            ],
            [
                'name' => 'Manage Lecturer Profiles',
                'slug' => 'lecturer-profiles.manage',
                'module' => 'Lecturers',
            ],

            // Course registrations
            [
                'name' => 'View Course Registrations',
                'slug' => 'registrations.view',
                'module' => 'Academics',
            ],
            [
                'name' => 'Manage Course Registrations',
                'slug' => 'registrations.manage',
                'module' => 'Academics',
            ],

            // Lecturer assignments
            [
                'name' => 'View Lecturer Assignments',
                'slug' => 'lecturer-assignments.view',
                'module' => 'Academics',
            ],
            [
                'name' => 'Manage Lecturer Assignments',
                'slug' => 'lecturer-assignments.manage',
                'module' => 'Academics',
            ],


            [
                'name' => 'View Scheduled Attendance Sessions',
                'slug' => 'attendance-sessions.view',
                'module' => 'Attendance',
            ],
            [
                'name' => 'Manage Scheduled Attendance Sessions',
                'slug' => 'attendance-sessions.manage',
                'module' => 'Attendance',
            ],

            // Attendance device permissions
            [
                'name' => 'View Attendance Devices',
                'slug' => 'attendance-devices.view',
                'module' => 'Attendance Devices',
            ],

            [
                'name' => 'Manage Attendance Devices',
                'slug' => 'attendance-devices.manage',
                'module' => 'Attendance Devices',
            ],

        ];

        foreach ($permissions as $permission) {
            Permission::updateOrCreate(
                ['slug' => $permission['slug']],
                [
                    'name' => $permission['name'],
                    'module' => $permission['module'],
                ]
            );
        }
    }
}
