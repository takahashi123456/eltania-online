<?php

namespace Database\Seeders;

use App\Models\MonsterType;
use Illuminate\Database\Seeder;

class MonsterTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $monsters = [
            [
                'key' => 'slime',
                'name' => 'スライム',
                'description' => '初心者向けの弱いモンスター。ゼリー状の体を持つ。',
                'icon' => '🟢',
                'hp' => 30,
                'attack' => 5,
                'defense' => 2,
                'speed' => 5,
                'gold_min' => 5,
                'gold_max' => 10,
                'experience' => 10,
            ],
            [
                'key' => 'goblin',
                'name' => 'ゴブリン',
                'description' => '小柄だが狡猾な緑色の人型モンスター。',
                'icon' => '👺',
                'hp' => 50,
                'attack' => 12,
                'defense' => 5,
                'speed' => 8,
                'gold_min' => 15,
                'gold_max' => 30,
                'experience' => 30,
            ],
            [
                'key' => 'orc',
                'name' => 'オーク',
                'description' => '力強く獰猛な大型の人型モンスター。',
                'icon' => '👹',
                'hp' => 100,
                'attack' => 20,
                'defense' => 10,
                'speed' => 6,
                'gold_min' => 30,
                'gold_max' => 60,
                'experience' => 60,
            ],
            [
                'key' => 'dragon',
                'name' => 'ドラゴン',
                'description' => '伝説の強大な竜。強力な攻撃力と防御力を持つ。',
                'icon' => '🐉',
                'hp' => 300,
                'attack' => 50,
                'defense' => 25,
                'speed' => 15,
                'gold_min' => 100,
                'gold_max' => 200,
                'experience' => 200,
            ],
        ];

        foreach ($monsters as $monster) {
            MonsterType::create($monster);
        }
    }
}
