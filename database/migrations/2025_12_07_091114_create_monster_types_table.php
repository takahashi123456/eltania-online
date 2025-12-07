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
        Schema::create('monster_types', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique(); // 'goblin', 'orc', etc.
            $table->string('name'); // 'ゴブリン', 'オーク', etc.
            $table->text('description');
            $table->string('icon')->default('👹'); // 絵文字アイコン

            // ステータス
            $table->integer('level')->default(1);
            $table->integer('hp');
            $table->integer('attack');
            $table->integer('defense');
            $table->integer('speed');

            // 報酬
            $table->integer('experience'); // 獲得経験値
            $table->integer('gold_min'); // 最小ゴールド
            $table->integer('gold_max'); // 最大ゴールド

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('monster_types');
    }
};
