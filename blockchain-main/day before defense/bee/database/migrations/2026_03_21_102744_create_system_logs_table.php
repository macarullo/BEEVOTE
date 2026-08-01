<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('system_logs', function (Blueprint $table) {
            $table->id();

            // Who performed the action (nullable — captures failed login attempts too)
            $table->foreignId('user_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            // Action category — for filtering in admin panel
            $table->enum('action', [
                'login_success',
                'login_failed',
                'login_locked',
                'logout',
                'register',
                'google_auth',
                'vote_cast',
                'vote_verify',
                'election_created',
                'election_started',
                'election_ended',
                'candidate_added',
                'candidate_edited',
                'role_assigned',
                'user_suspended',
                'user_activated',
                'chain_verified',
                'chain_tampered',    // critical — triggers alert
                'settings_changed',
                'password_reset',
            ]);

            // Human-readable detail about what happened
            $table->text('details')->nullable();

            // Request metadata
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();

            // Related model references (optional — for deep audit trails)
            $table->string('loggable_type')->nullable(); // e.g. "App\Models\Election"
            $table->unsignedBigInteger('loggable_id')->nullable(); // e.g. election id

            // Severity level — for filtering critical events
            $table->enum('severity', ['info', 'warning', 'critical'])->default('info');

            // System logs are NEVER updated or deleted — append only
            $table->timestamp('created_at'); // only created_at, no updated_at

            // Indexes for admin panel filtering
            $table->index('action');
            $table->index('user_id');
            $table->index('severity');
            $table->index('created_at');
            $table->index(['loggable_type', 'loggable_id'], 'idx_loggable');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('system_logs');
    }
};