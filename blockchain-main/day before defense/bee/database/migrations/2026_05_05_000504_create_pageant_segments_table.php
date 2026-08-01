<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pageant_segments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('election_id')->constrained()->onDelete('cascade');
            $table->string('name');          // e.g. "Pre-Pageant", "Talent Segment", "Final Night"
            $table->decimal('weight', 5, 2); // Segment weight as % of overall score (all segments total 100)
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });

        // Add segment_id FK to pageant_criteria (nullable so existing rows don't break)
        Schema::table('pageant_criteria', function (Blueprint $table) {
            $table->foreignId('segment_id')->nullable()->after('election_id')
                  ->constrained('pageant_segments')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::table('pageant_criteria', function (Blueprint $table) {
            $table->dropConstrainedForeignId('segment_id');
        });
        Schema::dropIfExists('pageant_segments');
    }
};
