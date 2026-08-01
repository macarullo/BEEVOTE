<?php

namespace App\Policies;

use App\Models\Election;
use App\Models\User;

class ElectionPolicy
{
    // ── Who can view elections ─────────────────────────────────────
    public function viewAny(User $user): bool
    {
        // Everyone logged in can see elections
        return true;
    }

    public function view(User $user, Election $election): bool
    {
        return true;
    }

    // ── Who can CREATE elections ───────────────────────────────────
    // Admin explicitly CANNOT — only Comelec
    public function create(User $user): bool
    {
        return $user->isComelec() || $user->isAdmin();
    }

    // ── Who can UPDATE elections ───────────────────────────────────
    // Only Comelec, and only while the election is still a draft
    public function update(User $user, Election $election): bool
    {
        if (!$user->isComelec() && !$user->isAdmin()) {
            return false;
        }

        // Cannot edit an election that has already started
        return $election->isDraft();
    }

    // ── Who can DELETE elections ───────────────────────────────────
    public function delete(User $user, Election $election): bool
    {
        return $user->isComelec() || $user->isAdmin();
    }

    // ── Who can START an election ──────────────────────────────────
    public function start(User $user, Election $election): bool
    {
        if (!$user->isComelec() && !$user->isAdmin()) {
            return false;
        }

        // Can only start a draft election that has candidates
        return $election->isDraft() && $election->candidates()->exists();
    }

    // ── Who can END an election ────────────────────────────────────
    public function end(User $user, Election $election): bool
    {
        if (!$user->isComelec() && !$user->isAdmin()) {
            return false;
        }

        return $election->isActive();
    }

    // ── Who can view results ───────────────────────────────────────
    public function viewResults(User $user, Election $election): bool
    {
        // Comelec can always see results
        if ($user->isComelec()) {
            return true;
        }

        // Voters can only see results after election has ended
        if ($user->isVoter()) {
            return $election->isEnded();
        }

        return false;
    }

    // ── Who can view the monitor (live vote count) ─────────────────
    public function monitor(User $user, Election $election): bool
    {
        // Only Comelec and Admin can see the live monitor
        return $user->isComelec() || $user->isAdmin();
    }
}