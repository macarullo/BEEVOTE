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
        Schema::table('pageant_criteria', function (Blueprint $table) {
            $table->string('segment')->default('Final Night')->after('name');
        });

        Schema::table('pageant_scores', function (Blueprint $table) {
            $table->boolean('is_locked')->default(false)->after('score');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pageant_tables', function (Blueprint $table) {
            //
        });
    }
};
