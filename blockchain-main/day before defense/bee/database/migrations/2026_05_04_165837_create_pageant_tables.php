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
        Schema::create('pageant_criteria', function (Blueprint $table) {
            $table->id();
            $table->foreignId('election_id')->constrained()->onDelete('cascade');
            $table->string('name');
            $table->integer('weight'); // Percentage weight (e.g., 20 for 20%)
            $table->timestamps();
        });

        Schema::create('pageant_scores', function (Blueprint $table) {
            $table->id();
            $table->foreignId('election_id')->constrained()->onDelete('cascade');
            $table->foreignId('candidate_id')->constrained()->onDelete('cascade');
            $table->foreignId('judge_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('criteria_id')->constrained('pageant_criteria')->onDelete('cascade');
            $table->decimal('score', 5, 2); // Score out of 100 or 10
            $table->timestamps();

            $table->unique(['candidate_id', 'judge_id', 'criteria_id'], 'unique_score');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pageant_scores');
        Schema::dropIfExists('pageant_criteria');
    }
};
