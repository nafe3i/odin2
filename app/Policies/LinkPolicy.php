<?php

namespace App\Policies;

use App\Models\Link;
use App\Models\User;

class LinkPolicy
{
    public function view(User $user, Link $link): bool
    {
        return $user->id === $link->user_id || 
               $link->sharedWith()->where('user_id', $user->id)->exists() ||
               $user->isAdmin();
    }

    public function create(User $user): bool
    {
        return $user->isAdmin() || $user->isEditor();
    }

    public function update(User $user, Link $link): bool
    {
        return $user->id === $link->user_id || 
               ($link->sharedWith()->where('user_id', $user->id)->where('permission', 'editer')->exists()) ||
               $user->isAdmin();
    }

    public function delete(User $user, Link $link): bool
    {
        return $user->id === $link->user_id || $user->isAdmin();
    }

    public function restore(User $user, Link $link): bool
    {
        return $user->isAdmin();
    }

    public function forceDelete(User $user, Link $link): bool
    {
        return $user->isAdmin();
    }

    public function viewAny(User $user): bool
    {
        return true;
    }
}
