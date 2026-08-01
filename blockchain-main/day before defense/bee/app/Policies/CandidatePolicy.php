<?php

namespace App\Policies;

use App\Models\Candidate;
use App\Models\Election;
use App\Models\User;

class CandidatePolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Candidate $candidate): bool
    {
        return true;
    }

    // ── Only Comelec can add candidates ───────────────────────────
    // And only while the election is still a draft
    public function create(User $user, Election $election): bool
    {
        if (!$user->isComelec() && !$user->isAdmin()) {
            return false;
        }

        return $election->isDraft();
    }

    // ── Only Comelec can edit — and only unlocked candidates ───────
    public function update(User $user, Candidate $candidate): bool
    {
        if (!$user->isComelec() && !$user->isAdmin()) {
            return false;
        }

        // Once a candidate is locked (election started), no edits
        return !$candidate->is_locked;
    }

    // ── Nobody can delete candidates with votes ────────────────────
    public function delete(User $user, Candidate $candidate): bool
    {
        if (!$user->isComelec() && !$user->isAdmin()) {
            return false;
        }

        // Cannot delete if election has already started
        return $candidate->election->isDraft();
    }
}