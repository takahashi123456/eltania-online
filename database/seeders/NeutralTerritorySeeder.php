<?php

namespace Database\Seeders;

use App\Models\Resource;
use App\Models\Territory;
use App\Models\Troop;
use App\Models\TroopType;
use Illuminate\Database\Seeder;

class NeutralTerritorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 中立地の数をランダムに決定(10~20個)
        $territoryCount = rand(10, 20);

        // 兵種を取得
        $troopTypes = TroopType::all()->keyBy('key');

        for ($i = 0; $i < $territoryCount; $i++) {
            // レベル1~5の中立地を作成
            $level = rand(1, 5);

            $territory = Territory::create([
                'character_id' => null,  // 中立地
                'name' => '蛮族の野営地 Lv.' . $level,
                'x' => rand(1, 100),
                'y' => rand(1, 100),
                'level' => $level,
                'is_capital' => false,
            ]);

            // 中立地の資源を作成(レベルに応じた資源)
            Resource::create([
                'territory_id' => $territory->id,
                'food' => $level * 100,
                'wood' => $level * 50,
                'gold' => $level * 30,
                'stone' => $level * 20,
                'food_production' => 0,
                'wood_production' => 0,
                'gold_production' => 0,
                'stone_production' => 0,
            ]);

            // レベルに応じた蛮族の兵力を配置
            $this->deployBarbarians($territory, $level, $troopTypes);
        }
    }

    /**
     * レベルに応じた蛮族の兵力を配置
     */
    private function deployBarbarians(Territory $territory, int $level, $troopTypes): void
    {
        switch ($level) {
            case 1:
                // レベル1: 歩兵10
                Troop::create([
                    'territory_id' => $territory->id,
                    'troop_type_id' => $troopTypes['infantry']->id,
                    'quantity' => 10,
                ]);
                break;

            case 2:
                // レベル2: 歩兵20 + 弓兵10
                Troop::create([
                    'territory_id' => $territory->id,
                    'troop_type_id' => $troopTypes['infantry']->id,
                    'quantity' => 20,
                ]);
                Troop::create([
                    'territory_id' => $territory->id,
                    'troop_type_id' => $troopTypes['archer']->id,
                    'quantity' => 10,
                ]);
                break;

            case 3:
                // レベル3: 歩兵30 + 弓兵20 + 騎兵5
                Troop::create([
                    'territory_id' => $territory->id,
                    'troop_type_id' => $troopTypes['infantry']->id,
                    'quantity' => 30,
                ]);
                Troop::create([
                    'territory_id' => $territory->id,
                    'troop_type_id' => $troopTypes['archer']->id,
                    'quantity' => 20,
                ]);
                Troop::create([
                    'territory_id' => $territory->id,
                    'troop_type_id' => $troopTypes['cavalry']->id,
                    'quantity' => 5,
                ]);
                break;

            case 4:
                // レベル4: 歩兵40 + 弓兵30 + 騎兵10
                Troop::create([
                    'territory_id' => $territory->id,
                    'troop_type_id' => $troopTypes['infantry']->id,
                    'quantity' => 40,
                ]);
                Troop::create([
                    'territory_id' => $territory->id,
                    'troop_type_id' => $troopTypes['archer']->id,
                    'quantity' => 30,
                ]);
                Troop::create([
                    'territory_id' => $territory->id,
                    'troop_type_id' => $troopTypes['cavalry']->id,
                    'quantity' => 10,
                ]);
                break;

            case 5:
                // レベル5: 歩兵50 + 弓兵40 + 騎兵15 + 攻城兵器5
                Troop::create([
                    'territory_id' => $territory->id,
                    'troop_type_id' => $troopTypes['infantry']->id,
                    'quantity' => 50,
                ]);
                Troop::create([
                    'territory_id' => $territory->id,
                    'troop_type_id' => $troopTypes['archer']->id,
                    'quantity' => 40,
                ]);
                Troop::create([
                    'territory_id' => $territory->id,
                    'troop_type_id' => $troopTypes['cavalry']->id,
                    'quantity' => 15,
                ]);
                Troop::create([
                    'territory_id' => $territory->id,
                    'troop_type_id' => $troopTypes['siege']->id,
                    'quantity' => 5,
                ]);
                break;
        }
    }
}
