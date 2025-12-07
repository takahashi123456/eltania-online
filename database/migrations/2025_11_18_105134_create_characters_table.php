<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('characters', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('name')->unique();
            $table->enum('class', ['warrior', 'mage', 'merchant', 'thief'])->default('warrior');

            // 基本ステータス
            $table->integer('level')->default(1);
            $table->integer('experience')->default(0);
            $table->integer('hp')->default(100);
            $table->integer('max_hp')->default(100);
            $table->integer('mp')->default(50);
            $table->integer('max_mp')->default(50);

            // 戦闘ステータス
            $table->integer('attack')->default(10);
            $table->integer('magic_attack')->default(10);
            $table->integer('defense')->default(5);
            $table->integer('speed')->default(10);

            // 成長率(後で実装)
            $table->decimal('hp_growth', 3, 2)->default(1.20);
            $table->decimal('mp_growth', 3, 2)->default(1.10);
            $table->decimal('attack_growth', 3, 2)->default(1.15);
            $table->decimal('magic_attack_growth', 3, 2)->default(1.15);
            $table->decimal('defense_growth', 3, 2)->default(1.10);
            $table->decimal('speed_growth', 3, 2)->default(1.10);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('characters');
    }
};
