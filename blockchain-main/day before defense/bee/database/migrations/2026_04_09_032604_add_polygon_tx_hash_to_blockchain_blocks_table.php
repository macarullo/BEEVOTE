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
        Schema::table('blockchain_blocks', function (Blueprint $table) {
            $table->string('polygon_tx_hash', 66)->nullable()->after('has_consensus');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('blockchain_blocks', function (Blueprint $table) {
            $table->dropColumn('polygon_tx_hash');
        });
    }
};
