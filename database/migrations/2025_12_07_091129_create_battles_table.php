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
        Schema::create('battles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('character_id')->constrained()->onDelete('cascade');
            $table->foreignId('monster_type_id')->constrained()->onDelete('cascade');

            // 戦闘状態
            $table->enum('status', ['in_progress', 'player_win', 'monster_win', 'fled'])->default('in_progress');

            // ターン数
            $table->integer('turn')->default(1);

            // モンスターの現在HP
            $table->integer('monster_current_hp');
            $table->integer('monster_max_hp');

            // キャラクターの現在HP
            $table->integer('character_current_hp');
            $table->integer('character_max_hp');

            // 戦闘ログ
            $table->json('log')->nullable();

            // 報酬
            $table->integer('experience_earned')->default(0);
            $table->integer('gold_earned')->default(0);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('battles');
    }
};
