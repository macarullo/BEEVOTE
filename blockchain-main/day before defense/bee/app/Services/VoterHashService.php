<?php

namespace App\Services;

use Illuminate\Support\Facades\Log;
use RuntimeException;

class VoterHashService
{
    // ─────────────────────────────────────────────────────────────
    // Generate a permanent voter identity hash.
    //
    // Formula: SHA256(lowercase_email + VOTER_SECRET)
    //
    // Why this design:
    //  - Same email ALWAYS produces the same hash (deterministic)
    //  - Without VOTER_SECRET, an attacker cannot reverse-engineer
    //    which email maps to which hash (even with the hash in hand)
    //  - Stored once at registration, never recomputed from the key again
    // ─────────────────────────────────────────────────────────────
    public function generate(string $email): string
    {
        $secret = config('voting.voter_secret');

        if (empty($secret)) {
            // Hard fail — running without a secret is a critical misconfiguration
            Log::critical('VOTER_SECRET is not set in .env — voter hash generation blocked');
            throw new RuntimeException('Voter secret is not configured. Contact the system administrator.');
        }

        $email = strtolower(trim($email));

        return hash('sha256', $email . $secret);
    }

    // ─────────────────────────────────────────────────────────────
    // Verify a given email produces the expected hash.
    // Used in the hash lookup / vote verification flow.
    // ─────────────────────────────────────────────────────────────
    public function verify(string $email, string $expectedHash): bool
    {
        return hash_equals(
            $expectedHash,
            $this->generate($email)
        );
        // hash_equals() is timing-safe — prevents timing attacks
        // where an attacker measures response time to guess characters
    }
}