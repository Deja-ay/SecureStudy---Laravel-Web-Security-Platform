<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Role;
use App\Models\Permission;

class RolesAndPermissionsSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Permissions
        $upload    = Permission::firstOrCreate(['name' => 'upload_content']);
        $enroll    = Permission::firstOrCreate(['name' => 'enroll_course']);
        $submit    = Permission::firstOrCreate(['name' => 'submit_assignment']);

        // 2. Roles
        $admin        = Role::firstOrCreate(['name' => 'admin']);
        $courseAdmin  = Role::firstOrCreate(['name' => 'course_admin']);
        $instructor   = Role::firstOrCreate(['name' => 'instructor']);
        $student      = Role::firstOrCreate(['name' => 'student']);

        // 3. Assign permissions to roles
        $instructor->permissions()->syncWithoutDetaching([$upload->id]);
        $student->permissions()->syncWithoutDetaching([$enroll->id, $submit->id]);
    }
}