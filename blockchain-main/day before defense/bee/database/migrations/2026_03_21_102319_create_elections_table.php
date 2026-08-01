<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('elections', function (Blueprint $table) {
            $table->id();

            $table->string('title');
            $table->text('description')->nullable();

            // Election lifecycle status
            // draft   → comelec is still setting up
            // active  → voting is open
            // ended   → voting is closed, results visible
            // archived→ moved to long-term storage
            $table->enum('status', ['draft', 'active', 'ended', 'archived'])
                ->default('draft');

            // Scheduled window — optional, comelec can also manually start/end
            $table->timestamp('start_date')->nullable();
            $table->timestamp('end_date')->nullable();

            // Who created this election (must be comelec role)
            $table->foreignId('created_by')
                ->constrained('users')
                ->restrictOnDelete(); // cannot delete user if they created an election

            // Audit: who started and ended the election
            $table->foreignId('started_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('ended_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('started_at')->nullable();
            $table->timestamp('ended_at')->nullable();

            // Prevent accidental deletion of active elections
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('elections');
    }
};