<?php

namespace Database\Seeders;

use App\Models\Skill;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SkillSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $skills = [
            [
                'name' => 'ファイア',
                'description' => '火属性の攻撃魔法。敵に炎のダメージを与える。',
                'type' => 'attack',
                'element' => 'fire',
                'mp_cost' => 10,
                'power_multiplier' => 1.5,
                'heal_percentage' => null,
            ],
            [
                'name' => 'ヒール',
                'description' => '回復魔法。HPを回復する。',
                'type' => 'heal',
                'element' => null,
                'mp_cost' => 15,
                'power_multiplier' => null,
                'heal_percentage' => 30,
            ],
            [
                'name' => 'サンダー',
                'description' => '雷属性の攻撃魔法。敵に雷のダメージを与える。',
                'type' => 'attack',
                'element' => 'thunder',
                'mp_cost' => 20,
                'power_multiplier' => 2.0,
                'heal_percentage' => null,
            ],
            [
                'name' => 'ブリザード',
                'description' => '氷属性の攻撃魔法。敵に氷のダメージを与える。',
                'type' => 'attack',
                'element' => 'ice',
                'mp_cost' => 25,
                'power_multiplier' => 2.5,
                'heal_percentage' => null,
            ],
        ];

        foreach ($skills as $skill) {
            Skill::create($skill);
        }
    }
}
