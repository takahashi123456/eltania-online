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
        Schema::create('dungeon_explorations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('character_id')->constrained()->onDelete('cascade');
            $table->foreignId('dungeon_id')->constrained()->onDelete('cascade');
            $table->integer('current_floor')->default(1);
            $table->integer('position_x')->default(0);
            $table->integer('position_y')->default(0);
            $table->json('explored_tiles')->nullable();
            $table->timestamps();

            $table->unique(['character_id', 'dungeon_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('dungeon_explorations');
    }
};
