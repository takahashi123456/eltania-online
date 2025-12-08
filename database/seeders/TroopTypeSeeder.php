<?php

namespace Database\Seeders;

use App\Models\TroopType;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TroopTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $troopTypes = [
            [
                'key' => 'infantry',
                'name' => '歩兵',
                'description' => 'バランスの取れた基本兵種。コストが低く、攻守のバランスに優れている。',
                'food_cost' => 50,
                'wood_cost' => 20,
                'gold_cost' => 10,
                'stone_cost' => 0,
                'training_turns' => 1,
                'attack' => 10,
                'defense' => 10,
                'speed' => 5,
            ],
            [
                'key' => 'archer',
                'name' => '弓兵',
                'description' => '遠距離攻撃が得意な兵種。攻撃力は高いが防御力が低い。',
                'food_cost' => 30,
                'wood_cost' => 50,
                'gold_cost' => 15,
                'stone_cost' => 0,
                'training_turns' => 1,
                'attack' => 15,
                'defense' => 5,
                'speed' => 6,
            ],
            [
                'key' => 'cavalry',
                'name' => '騎兵',
                'description' => '機動力に優れた高速兵種。コストは高いが速度が圧倒的に速い。',
                'food_cost' => 100,
                'wood_cost' => 30,
                'gold_cost' => 50,
                'stone_cost' => 0,
                'training_turns' => 2,
                'attack' => 20,
                'defense' => 15,
                'speed' => 15,
            ],
            [
                'key' => 'siege',
                'name' => '攻城兵器',
                'description' => '建物破壊に特化した兵器。攻撃力は非常に高いが、防御力と速度が低い。',
                'food_cost' => 50,
                'wood_cost' => 100,
                'gold_cost' => 100,
                'stone_cost' => 0,
                'training_turns' => 3,
                'attack' => 30,
                'defense' => 5,
                'speed' => 2,
            ],
        ];

        foreach ($troopTypes as $troopType) {
            TroopType::create($troopType);
        }
    }
}
