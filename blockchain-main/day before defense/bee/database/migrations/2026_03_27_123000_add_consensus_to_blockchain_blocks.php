<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('blockchain_blocks', function (Blueprint $table) {
            // Stores validator confirmations as a JSON object: { "node_id": "signature", ... }
            $table->json('validator_signatures')->nullable()->after('payload_encrypted');
            
            // Helpful for querying consensus status
            $table->boolean('has_consensus')->default(false)->after('validator_signatures');
        });
    }

    public function down(): void
    {
        Schema::table('blockchain_blocks', function (Blueprint $table) {
            $table->dropColumn(['validator_signatures', 'has_consensus']);
        });
    }
};
