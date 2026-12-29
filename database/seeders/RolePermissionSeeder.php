<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\Role;
use Illuminate\Database\Seeder;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        $superAdmin = Role::updateOrCreate(
            ['slug' => 'superadmin'],
            ['name' => 'SuperAdmin'],
        );
        $manager = Role::updateOrCreate(
            ['slug' => 'manager'],
            ['name' => 'Manager'],
        );
        $developer = Role::updateOrCreate(
            ['slug' => 'developer'],
            ['name' => 'Developer'],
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
            'tasks.update_assigned' => 'Update details of assigned tasks',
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

     $superAdmin->permissions()->sync($permissions->pluck('id'));

            $managerPermissionSlugs = [
                'projects.view_all',
                'projects.create',
                'projects.update',
                'projects.delete',
                'tasks.view_all',
                'tasks.create',
                'tasks.update',
                'tasks.update_status',
                'tasks.delete',
                'tasks.assign',
            ];

            $manager->permissions()->sync(
                $permissions
                    ->whereIn('slug', $managerPermissionSlugs)
                    ->pluck('id'),
            );

        $employeePermissionSlugs = ['tasks.view_assigned', 'tasks.update_status'];
        $employee->permissions()->sync(
            $permissions
                ->whereIn('slug', $employeePermissionSlugs)
                ->pluck('id'),
        );
        $developerPermissionSlugs = ['tasks.view_assigned', 'tasks.create', 'tasks.update_status', 'tasks.update_assigned'];
        $developer->permissions()->sync(
            $permissions
                ->whereIn('slug', $developerPermissionSlugs)
                ->pluck('id'),
        );
    }
}
