<?php

namespace Database\Seeders;

use App\Models\FacilityType;
use Illuminate\Database\Seeder;

class FacilityTypeSeeder extends Seeder
{
    public function run(): void
    {
        $facilities = [
            [
                'key' => 'farm',
                'name' => '農場',
                'description' => '食糧の生産量を増やします',
                'icon' => '🌾',
                'base_cost_food' => 100,
                'base_cost_wood' => 50,
                'base_cost_gold' => 0,
                'base_cost_stone' => 0,
                'base_construction_turns' => 2,
                'food_production' => 5,
                'wood_production' => 0,
                'gold_production' => 0,
                'stone_production' => 0,
            ],
            [
                'key' => 'lumber_mill',
                'name' => '伐採所',
                'description' => '木材の生産量を増やします',
                'icon' => '🪵',
                'base_cost_food' => 50,
                'base_cost_wood' => 100,
                'base_cost_gold' => 0,
                'base_cost_stone' => 0,
                'base_construction_turns' => 2,
                'food_production' => 0,
                'wood_production' => 3,
                'gold_production' => 0,
                'stone_production' => 0,
            ],
            [
                'key' => 'mine',
                'name' => '鉱山',
                'description' => '石材の生産量を増やします',
                'icon' => '⛏️',
                'base_cost_food' => 50,
                'base_cost_wood' => 100,
                'base_cost_gold' => 50,
                'base_cost_stone' => 0,
                'base_construction_turns' => 3,
                'food_production' => 0,
                'wood_production' => 0,
                'gold_production' => 0,
                'stone_production' => 2,
            ],
            [
                'key' => 'market',
                'name' => '市場',
                'description' => '金の生産量を増やします',
                'icon' => '💰',
                'base_cost_food' => 100,
                'base_cost_wood' => 150,
                'base_cost_gold' => 0,
                'base_cost_stone' => 50,
                'base_construction_turns' => 3,
                'food_production' => 0,
                'wood_production' => 0,
                'gold_production' => 2,
                'stone_production' => 0,
            ],
            [
                'key' => 'barracks',
                'name' => '兵舎',
                'description' => '兵士を訓練できる施設',
                'icon' => '🏰',
                'base_cost_food' => 200,
                'base_cost_wood' => 150,
                'base_cost_gold' => 0,
                'base_cost_stone' => 100,
                'base_construction_turns' => 3,
                'food_production' => 0,
                'wood_production' => 0,
                'gold_production' => 0,
                'stone_production' => 0,
            ],
        ];

        foreach ($facilities as $facility) {
            FacilityType::create($facility);
        }
    }
}
