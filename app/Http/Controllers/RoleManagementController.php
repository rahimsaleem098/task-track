<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpdateRolePermissionsRequest;
use App\Http\Requests\UpdateUserRoleRequest;
use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class RoleManagementController extends Controller
{
    public function index(): View
    {
        Gate::authorize('manage', Role::class);

        $users = User::query()->with('role')->orderBy('name')->paginate(15);
        $roles = Role::query()->with('permissions')->orderBy('name')->get();
        $permissions = Permission::query()->orderBy('slug')->get();

        return view('management.index', compact('users', 'roles', 'permissions'));
    }

    public function updateUserRole(UpdateUserRoleRequest $request, User $user): RedirectResponse
    {
         $role = Role::findOrFail($request->validated('role_id'));

    Gate::authorize('assignRole', [$user, $role]);

    $user->role()->associate($role);
    $user->save();

    return back()->with('success', 'User role updated.');
    }

    public function updateRolePermissions(
        UpdateRolePermissionsRequest $request,
        Role $role,
    ): RedirectResponse {
        $permissionIds = $request->validated('permissions', []);
        $role->permissions()->sync($permissionIds);

        return back()->with('success', 'Role permissions updated.');
    }
}
