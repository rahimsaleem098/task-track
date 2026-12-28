<?php

namespace App\Policies;

use App\Models\Role;
use App\Models\User;

class RolePolicy
{
    public function manage(User $user): bool
    {
        return $user->hasPermission('users.manage_roles')
            || $user->hasPermission('roles.manage_permissions');
    }

    public function updatePermissions(User $user, Role $role): bool
    {
        return $this->manage($user);
    }
}
