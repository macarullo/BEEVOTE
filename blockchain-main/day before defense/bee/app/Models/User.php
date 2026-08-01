<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable implements MustVerifyEmail
{
    use HasFactory, Notifiable, SoftDeletes;

    protected $fillable = [
        'name',
        'email',
        'avatar_url',
        'password',
        'role',
        'college',
        'status',
        'auth_method',
        'google_id',
        'voter_hash',
        'login_attempts',
        'locked_until',
        'last_login_at',
        'last_login_ip',
        'email_verified_at',
    ];

    protected $hidden = [
        'password',
        'remember_token',
        'voter_hash',   // never expose voter hash in API responses or logs
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'last_login_at' => 'datetime',
        'locked_until' => 'datetime',
        'password' => 'hashed',
    ];

    // ── Role helpers ──────────────────────────────────────────────

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isComelec(): bool
    {
        return $this->role === 'comelec';
    }

    public function isVoter(): bool
    {
        return $this->role === 'voter';
    }

    public function isJudge(): bool
    {
        return $this->role === 'judge';
    }

    public function isActive(): bool
    {
        return $this->status === 'active';
    }

    public function isSuspended(): bool
    {
        return $this->status === 'suspended';
    }

    public function isLocked(): bool
    {
        return $this->locked_until !== null && $this->locked_until->isFuture();
    }

    public function usesGoogleAuth(): bool
    {
        return in_array($this->auth_method, ['google', 'both']);
    }

    public function usesEmailAuth(): bool
    {
        return in_array($this->auth_method, ['email', 'both']);
    }

    // ── Relationships ─────────────────────────────────────────────

    public function votes(): HasMany
    {
        return $this->hasMany(Vote::class, 'voter_hash', 'voter_hash');
    }

    public function systemLogs(): HasMany
    {
        return $this->hasMany(SystemLog::class);
    }

    public function electionsCreated(): HasMany
    {
        return $this->hasMany(Election::class, 'created_by');
    }
}