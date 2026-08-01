<?php

namespace App\Policies;

use App\Models\Election;
use App\Models\User;
use App\Models\Vote;

class VotePolicy
{
    // ── Can a voter cast a vote ────────────────────────────────────
    public function create(User $user, Election $election): bool
    {
        // Must be an active voter
        if (!$user->isVoter() || !$user->isActive()) {
            return false;
        }

        // Election must be active
        if (!$election->isActive()) {
            return false;
        }

        // Must not have already voted
        return !Vote::hasVoted($user->voter_hash, $election->id);
    }

    // ── Nobody can update or delete votes — ever ───────────────────
    public function update(User $user, Vote $vote): bool
    {
        return false;
    }

    public function delete(User $user, Vote $vote): bool
    {
        return false;
    }

    // ── Voter can only view their own vote receipt ─────────────────
    public function view(User $user, Vote $vote): bool
    {
        // Match by voter_hash not user_id — preserves anonymity
        return $user->voter_hash === $vote->voter_hash;
    }
}