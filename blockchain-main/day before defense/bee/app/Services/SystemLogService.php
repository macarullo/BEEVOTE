<?php

namespace App\Services;

use App\Models\SystemLog;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class SystemLogService
{
    // ─────────────────────────────────────────────────────────────
    // Core record method — everything routes through here.
    // All other methods are named shortcuts for this one.
    // ─────────────────────────────────────────────────────────────
    public function record(
        string $action,
        string $details = '',
        string $severity = 'info',
        ?int $userId = null,
        ?Request $request = null,
        ?string $loggableType = null,
        ?int $loggableId = null,
    ): SystemLog {

        // Auto-resolve user from auth if not explicitly passed
        $resolvedUserId = $userId
            ?? (auth()->check() ? auth()->id() : null);

        $log = SystemLog::create([
            'user_id' => $resolvedUserId,
            'action' => $action,
            'details' => $details,
            'severity' => $severity,
            'ip_address' => $request?->ip(),
            'user_agent' => $request?->userAgent(),
            'loggable_type' => $loggableType,
            'loggable_id' => $loggableId,
        ]);

        // Mirror critical events to Laravel's log file as well
        // so they show up in storage/logs/laravel.log
        if ($severity === 'critical') {
            Log::critical("[SYSTEM LOG] {$action}: {$details}");
        }

        return $log;
    }

    // ─────────────────────────────────────────────────────────────
    // AUTH EVENTS
    // ─────────────────────────────────────────────────────────────

    public function loginSuccess(User $user, Request $request): void
    {
        $this->record(
            action: 'login_success',
            details: "Successful login for {$user->email} via {$user->auth_method}.",
            severity: 'info',
            userId: $user->id,
            request: $request
        );
    }

    public function loginFailed(string $email, Request $request): void
    {
        $this->record(
            action: 'login_failed',
            details: "Failed login attempt for email: {$email}.",
            severity: 'warning',
            request: $request
        );
    }

    public function loginLocked(string $email, Request $request): void
    {
        $this->record(
            action: 'login_locked',
            details: "Account locked after too many failed attempts: {$email}.",
            severity: 'warning',
            request: $request
        );
    }

    public function logout(User $user, Request $request): void
    {
        $this->record(
            action: 'logout',
            details: "User logged out: {$user->email}.",
            severity: 'info',
            userId: $user->id,
            request: $request
        );
    }

    public function googleAuth(User $user, string $action, Request $request): void
    {
        $this->record(
            action: 'google_auth',
            details: "Google OAuth {$action} for {$user->email}.",
            severity: 'info',
            userId: $user->id,
            request: $request
        );
    }

    public function registered(User $user, Request $request): void
    {
        $this->record(
            action: 'register',
            details: "New voter registered: {$user->email}.",
            severity: 'info',
            userId: $user->id,
            request: $request
        );
    }

    // ─────────────────────────────────────────────────────────────
    // VOTE EVENTS
    // ─────────────────────────────────────────────────────────────

    public function voteCast(
        User $user,
        int $electionId,
        int $blockIndex,
        Request $request
    ): void {
        $this->record(
            action: 'vote_cast',
            details: "Vote cast in election #{$electionId}. Block #{$blockIndex}.",
            severity: 'info',
            userId: $user->id,
            request: $request,
            loggableType: 'App\Models\Election',
            loggableId: $electionId
        );
    }

    public function doubleVoteAttempt(
        User $user,
        int $electionId,
        Request $request
    ): void {
        $this->record(
            action: 'vote_cast',
            details: "Double-vote attempt blocked for user #{$user->id} in election #{$electionId}.",
            severity: 'warning',
            userId: $user->id,
            request: $request,
            loggableType: 'App\Models\Election',
            loggableId: $electionId
        );
    }

    public function voteVerified(
        ?User $user,
        string $voteHash,
        bool $found,
        Request $request
    ): void {
        $status = $found ? 'found' : 'not found';
        $this->record(
            action: 'vote_verify',
            details: "Hash verification — {$status}. Hash: " . substr($voteHash, 0, 16) . '...',
            severity: 'info',
            userId: $user?->id,
            request: $request
        );
    }

    // ─────────────────────────────────────────────────────────────
    // ELECTION EVENTS
    // ─────────────────────────────────────────────────────────────

    public function electionCreated(
        User $user,
        int $electionId,
        string $title,
        Request $request
    ): void {
        $this->record(
            action: 'election_created',
            details: "Election created: \"{$title}\" (#{$electionId}).",
            severity: 'info',
            userId: $user->id,
            request: $request,
            loggableType: 'App\Models\Election',
            loggableId: $electionId
        );
    }

    public function electionStarted(
        User $user,
        int $electionId,
        string $title,
        Request $request
    ): void {
        $this->record(
            action: 'election_started',
            details: "Election started: \"{$title}\" (#{$electionId}).",
            severity: 'info',
            userId: $user->id,
            request: $request,
            loggableType: 'App\Models\Election',
            loggableId: $electionId
        );
    }

    public function electionEnded(
        User $user,
        int $electionId,
        string $title,
        Request $request
    ): void {
        $this->record(
            action: 'election_ended',
            details: "Election ended: \"{$title}\" (#{$electionId}).",
            severity: 'info',
            userId: $user->id,
            request: $request,
            loggableType: 'App\Models\Election',
            loggableId: $electionId
        );
    }

    // ─────────────────────────────────────────────────────────────
    // CANDIDATE EVENTS
    // ─────────────────────────────────────────────────────────────

    public function candidateAdded(
        User $user,
        int $electionId,
        string $candidateName,
        Request $request
    ): void {
        $this->record(
            action: 'candidate_added',
            details: "Candidate added: \"{$candidateName}\" to election #{$electionId}.",
            severity: 'info',
            userId: $user->id,
            request: $request,
            loggableType: 'App\Models\Election',
            loggableId: $electionId
        );
    }

    public function candidateEdited(
        User $user,
        int $candidateId,
        string $candidateName,
        Request $request
    ): void {
        $this->record(
            action: 'candidate_edited',
            details: "Candidate edited: \"{$candidateName}\" (#{$candidateId}).",
            severity: 'info',
            userId: $user->id,
            request: $request,
            loggableType: 'App\Models\Candidate',
            loggableId: $candidateId
        );
    }

    // ─────────────────────────────────────────────────────────────
    // ADMIN EVENTS
    // ─────────────────────────────────────────────────────────────

    public function roleAssigned(
        User $admin,
        User $target,
        string $oldRole,
        string $newRole,
        Request $request
    ): void {
        $this->record(
            action: 'role_assigned',
            details: "Role changed for {$target->email}: {$oldRole} → {$newRole}. By: {$admin->email}.",
            severity: 'warning', // role changes are sensitive — always warning level
            userId: $admin->id,
            request: $request,
            loggableType: 'App\Models\User',
            loggableId: $target->id
        );
    }

    public function userSuspended(
        User $admin,
        User $target,
        Request $request
    ): void {
        $this->record(
            action: 'user_suspended',
            details: "User suspended: {$target->email}. By: {$admin->email}.",
            severity: 'warning',
            userId: $admin->id,
            request: $request,
            loggableType: 'App\Models\User',
            loggableId: $target->id
        );
    }

    public function userActivated(
        User $admin,
        User $target,
        Request $request
    ): void {
        $this->record(
            action: 'user_activated',
            details: "User activated: {$target->email}. By: {$admin->email}.",
            severity: 'info',
            userId: $admin->id,
            request: $request,
            loggableType: 'App\Models\User',
            loggableId: $target->id
        );
    }

    public function settingsChanged(
        User $admin,
        string $details,
        Request $request
    ): void {
        $this->record(
            action: 'settings_changed',
            details: "Settings changed by {$admin->email}: {$details}.",
            severity: 'warning',
            userId: $admin->id,
            request: $request
        );
    }

    // ─────────────────────────────────────────────────────────────
    // BLOCKCHAIN EVENTS
    // ─────────────────────────────────────────────────────────────

    public function chainVerified(
        User $user,
        int $totalBlocks,
        Request $request
    ): void {
        $this->record(
            action: 'chain_verified',
            details: "Chain verified by {$user->email}. Total blocks: {$totalBlocks}.",
            severity: 'info',
            userId: $user->id,
            request: $request
        );
    }

    public function chainTampered(
        int $blockIndex,
        string $details
    ): void {
        $this->record(
            action: 'chain_tampered',
            details: "TAMPER DETECTED at block #{$blockIndex}: {$details}",
            severity: 'critical'
        );
    }
}