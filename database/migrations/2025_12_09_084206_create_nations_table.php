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
        Schema::create('nations', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->text('description')->nullable();
            $table->string('color', 20)->default('blue'); // UI表示用のテーマカラー
            $table->string('flag_icon', 10)->default('🏳️'); // 国旗アイコン（絵文字）

            // 初期ステータスボーナス
            $table->integer('hp_bonus')->default(0);
            $table->integer('mp_bonus')->default(0);
            $table->integer('attack_bonus')->default(0);
            $table->integer('magic_attack_bonus')->default(0);
            $table->integer('defense_bonus')->default(0);
            $table->integer('speed_bonus')->default(0);

            // 初期資源ボーナス（パーセント）
            $table->integer('resource_bonus_percent')->default(0);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('nations');
    }
};
