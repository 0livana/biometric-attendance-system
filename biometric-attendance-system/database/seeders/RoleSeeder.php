<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Role;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        $roles = [
            [
                'name' => 'Super Administrator',
                'slug' => 'super-admin',
                'description' => 'Full system administration.',
            ],
            [
                'name' => 'ICT Administrator',
                'slug' => 'ict-admin',
                'description' => 'Technical and device administration.',
            ],
            [
                'name' => 'Head of Department',
                'slug' => 'hod',
                'description' => 'Departmental academic oversight.',
            ],
            [
                'name' => 'Lecturer',
                'slug' => 'lecturer',
                'description' => 'Course and attendance management.',
            ],
            [
                'name' => 'Student',
                'slug' => 'student',
                'description' => 'Personal attendance information.',
            ],
        ];

        foreach ($roles as $role) {
            Role::updateOrCreate(
                ['slug' => $role['slug']],
                $role
            );
        }
    }
}