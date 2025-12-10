<?php

namespace Database\Seeders;

use App\Models\Nation;
use Illuminate\Database\Seeder;

class NationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // エルタニア王国が既に存在する場合はスキップ（マイグレーションで作成済み）
        if (!Nation::where('name', 'エルタニア王国')->exists()) {
            Nation::create([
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
            ]);
        }

        $nations = [
            [
                'name' => '魔法帝国アルカナ',
                'description' => '魔法の研究に特化した帝国。MPと魔法攻撃力に優れる。',
                'color' => 'purple',
                'flag_icon' => '🔮',
                'hp_bonus' => 0,
                'mp_bonus' => 20,
                'attack_bonus' => 0,
                'magic_attack_bonus' => 3,
                'defense_bonus' => 0,
                'speed_bonus' => 0,
                'resource_bonus_percent' => 0,
            ],
            [
                'name' => '商業連合ヴェネツィア',
                'description' => '交易で栄える商業国家。初期資源ボーナスが非常に高い。',
                'color' => 'gold',
                'flag_icon' => '💰',
                'hp_bonus' => 0,
                'mp_bonus' => 0,
                'attack_bonus' => 0,
                'magic_attack_bonus' => 0,
                'defense_bonus' => 0,
                'speed_bonus' => 0,
                'resource_bonus_percent' => 50,
            ],
            [
                'name' => 'ヤマト',
                'description' => '強大な軍事力を誇る国。攻撃力と素早さに優れる。',
                'color' => 'red',
                'flag_icon' => '🎌',
                'hp_bonus' => 0,
                'mp_bonus' => 0,
                'attack_bonus' => 3,
                'magic_attack_bonus' => 0,
                'defense_bonus' => 0,
                'speed_bonus' => 2,
                'resource_bonus_percent' => 0,
            ],
            [
                'name' => '森の王国シルヴァ',
                'description' => '自然と共生する王国。素早さに特化している。',
                'color' => 'green',
                'flag_icon' => '🌲',
                'hp_bonus' => 0,
                'mp_bonus' => 0,
                'attack_bonus' => 0,
                'magic_attack_bonus' => 0,
                'defense_bonus' => 0,
                'speed_bonus' => 3,
                'resource_bonus_percent' => 0,
            ],
        ];

        foreach ($nations as $nation) {
            Nation::create($nation);
        }
    }
}
