<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        DB::statement("ALTER TABLE system_logs MODIFY COLUMN action ENUM('login_success', 'login_failed', 'login_locked', 'logout', 'register', 'google_auth', 'vote_cast', 'vote_verify', 'election_created', 'election_started', 'election_ended', 'candidate_added', 'candidate_edited', 'role_assigned', 'user_suspended', 'user_activated', 'chain_verified', 'chain_tampered', 'settings_changed', 'password_reset', 'system_error', 'college_selected')");
        DB::statement("ALTER TABLE system_logs MODIFY COLUMN severity ENUM('info', 'warning', 'error', 'critical') DEFAULT 'info'");
    }

    public function down(): void
    {
        // No easy way to down-migrate enums safely without losing data if new values were used
    }
};
