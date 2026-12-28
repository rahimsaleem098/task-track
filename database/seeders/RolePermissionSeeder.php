<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\Role;
use Illuminate\Database\Seeder;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        $manager = Role::updateOrCreate(
            ['slug' => 'manager'],
            ['name' => 'Manager'],
        );

        $employee = Role::updateOrCreate(
            ['slug' => 'employee'],
            ['name' => 'Employee'],
        );

        $permissionNames = [
            'projects.view_all' => 'View all projects',
            'projects.create' => 'Create projects',
            'projects.update' => 'Update projects',
            'projects.delete' => 'Delete projects',
            'tasks.view_all' => 'View all tasks',
            'tasks.view_assigned' => 'View assigned tasks',
            'tasks.create' => 'Create tasks',
            'tasks.update' => 'Update task details',
            'tasks.update_status' => 'Update task status',
            'tasks.delete' => 'Delete tasks',
            'tasks.assign' => 'Assign tasks to employees',
            'users.manage_roles' => 'Change user roles',
            'roles.manage_permissions' => 'Manage role permissions',
        ];

        $permissions = collect($permissionNames)
            ->map(fn (string $name, string $slug): Permission => Permission::updateOrCreate(
                ['slug' => $slug],
                ['name' => $name],
            ));

        $manager->permissions()->sync($permissions->pluck('id'));

        $employeePermissionSlugs = ['tasks.view_assigned', 'tasks.update_status'];
        $employee->permissions()->sync(
            $permissions
                ->whereIn('slug', $employeePermissionSlugs)
                ->pluck('id'),
        );
    }
}
