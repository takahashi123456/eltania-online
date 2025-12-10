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
        Schema::table('characters', function (Blueprint $table) {
            // まず nullable で追加
            $table->foreignId('nation_id')->nullable()->after('user_id')->constrained()->onDelete('restrict');
        });

        // デフォルトの国を作成（ID=1）
        $defaultNationId = DB::table('nations')->insertGetId([
            'name' => 'エルタニア王国',
            'description' => 'バランスの取れた王国。HPと防御力にボーナスを持つ。',
            'color' => 'blue',
            'flag_icon' => '⚔️',
            'hp_bonus' => 10,
            'mp_bonus' => 0,
            'attack_bonus' => 0,
            'magic_attack_bonus' => 0,
            'defense_bonus' => 2,
            'speed_bonus' => 0,
            'resource_bonus_percent' => 0,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // 既存のキャラクターにデフォルトの nation_id を設定
        DB::table('characters')->whereNull('nation_id')->update(['nation_id' => $defaultNationId]);

        // nullable を false に変更
        Schema::table('characters', function (Blueprint $table) {
            $table->foreignId('nation_id')->nullable(false)->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('characters', function (Blueprint $table) {
            $table->dropForeign(['nation_id']);
            $table->dropColumn('nation_id');
        });
    }
};
