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
        Schema::table('users', function (Blueprint $table) {
            $table->string('college')->nullable()->after('role');
        });

        Schema::table('candidates', function (Blueprint $table) {
            $table->string('college')->nullable()->after('position');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('college');
        });

        Schema::table('candidates', function (Blueprint $table) {
            $table->dropColumn('college');
        });
    }
};
