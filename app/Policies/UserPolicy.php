<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Role;
class UserPolicy
{
    public function assignRole(User $actor, User $target , ?Role $newRole = null,): bool
    {
        $actorIsSuperAdmin = $actor->role?->slug === 'superadmin';

    $isProtectedSuperAdminChange =
        $target->role?->slug === 'superadmin'
        || $newRole?->slug === 'superadmin';

    return $actor->id !== $target->id
        && $actor->hasPermission('users.manage_roles')
        && (! $isProtectedSuperAdminChange || $actorIsSuperAdmin);
    }
}
