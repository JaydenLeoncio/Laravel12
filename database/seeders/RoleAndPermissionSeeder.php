<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RoleAndPermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        Permission::create(['name' => 'index project']);
        Permission::create(['name' => 'create project']);
        Permission::create(['name' => 'show project']);
        Permission::create(['name' => 'edit project']);
        Permission::create(['name' => 'delete project']);

        Permission::create(['name' => 'index task']);
        Permission::create(['name' => 'create task']);
        Permission::create(['name' => 'show task']);
        Permission::create(['name' => 'edit task']);
        Permission::create(['name' => 'delete task']);

        $student = Role::create(['name' => 'student']);
        $student->givePermissionTo(['index project', 'create project', 'show project', 'edit project',
            'index task', 'create task', 'show task', 'edit task', 'delete task']);

        $teacher = Role::create(['name' => 'teacher']);
        $teacher->givePermissionTo(['index project', 'create project', 'show project', 'edit project', 'delete project',
            'index task', 'create task', 'show task', 'edit task', 'delete task']);

        $admin = Role::create(['name' => 'admin']);
        $admin->givePermissionTo(Permission::all());
    }
}
