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
        Schema::create('equipped_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('character_id')->constrained()->onDelete('cascade');
            $table->enum('slot', ['weapon', 'head', 'body', 'accessory']);
            $table->foreignId('equipment_type_id')->constrained()->onDelete('cascade');
            $table->timestamps();

            // 同じキャラクターが同じスロットに複数装備することを防ぐユニーク制約
            $table->unique(['character_id', 'slot']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('equipped_items');
    }
};
