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
        Schema::table('system_logs', function (Blueprint $table) {
            // Change action from enum to string to allow more flexible logging
            $table->string('action')->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('system_logs', function (Blueprint $table) {
            // Reverting to enum isn't straightforward without listing all previous values
            // but for safety we'll just keep it as string in down or set a reasonable default.
            $table->enum('action', [
                'login_success', 'login_failed', 'login_locked', 'logout', 'register',
                'google_auth', 'vote_cast', 'vote_verify', 'election_created',
                'election_started', 'election_ended', 'candidate_added',
                'candidate_edited', 'role_assigned', 'user_suspended',
                'user_activated', 'chain_verified', 'chain_tampered',
                'settings_changed', 'password_reset',
            ])->change();
        });
    }
};
