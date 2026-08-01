<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('candidates', function (Blueprint $table) {
            $table->id();

            $table->foreignId('election_id')
                ->constrained('elections')
                ->cascadeOnDelete(); // if election deleted, remove its candidates too

            $table->string('name');
            $table->string('position'); // e.g. "President", "Vice President"
            $table->text('bio')->nullable();
            $table->string('photo_path')->nullable(); // stored in storage/app/public/candidates/

            // Display order on ballot
            $table->integer('display_order')->default(0);

            // Lock candidates once election goes active
            // comelec cannot edit after this flag is set
            $table->boolean('is_locked')->default(false);

            // Who added this candidate
            $table->foreignId('created_by')
                ->constrained('users')
                ->restrictOnDelete();

            $table->timestamps();
            $table->softDeletes();

            // Ensure same person isn't added twice to same election + position
            $table->unique(['election_id', 'name', 'position']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('candidates');
    }
};