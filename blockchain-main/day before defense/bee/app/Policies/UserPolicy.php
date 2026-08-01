<?php

namespace App\Policies;

use App\Models\User;

class UserPolicy
{
    // ── Only admin can view user list ──────────────────────────────
    public function viewAny(User $user): bool
    {
        return $user->isAdmin();
    }

    public function view(User $user, User $target): bool
    {
        // Admin can view anyone
        // Users can view themselves
        return $user->isAdmin() || $user->id === $target->id;
    }

    // ── Only admin can assign roles ────────────────────────────────
    public function assignRole(User $user, User $target): bool
    {
        if (!$user->isAdmin()) {
            return false;
        }

        // Admin cannot change their own role
        // Prevents locking yourself out or escalating yourself
        if ($user->id === $target->id) {
            return false;
        }

        return true;
    }

    // ── Only admin can suspend/activate users ──────────────────────
    public function suspend(User $user, User $target): bool
    {
        if (!$user->isAdmin()) {
            return false;
        }

        // Cannot suspend yourself
        if ($user->id === $target->id) {
            return false;
        }

        // Cannot suspend another admin
        return !$target->isAdmin();
    }

    public function activate(User $user, User $target): bool
    {
        if (!$user->isAdmin()) {
            return false;
        }

        return $user->id !== $target->id;
    }

    // ── Nobody can delete users — only suspend ─────────────────────
    public function delete(User $user, User $target): bool
    {
        return false;
    }
}