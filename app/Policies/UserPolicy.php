<?php

namespace App\Policies;

use App\Models\User;

class UserPolicy
{
    public function assignRole(User $actor, User $target): bool
    {
        return $actor->id !== $target->id
            && $actor->hasPermission('users.manage_roles');
    }
}
