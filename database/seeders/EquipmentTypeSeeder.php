<?php

namespace Database\Seeders;

use App\Models\EquipmentType;
use Illuminate\Database\Seeder;

class EquipmentTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $equipments = [
            // 武器 - 剣
            [
                'name' => '木の剣',
                'type' => 'weapon',
                'rarity' => 'common',
                'level_requirement' => 1,
                'attack_bonus' => 5,
                'description' => '初心者向けの木製の剣',
            ],
            [
                'name' => '鉄の剣',
                'type' => 'weapon',
                'rarity' => 'uncommon',
                'level_requirement' => 5,
                'attack_bonus' => 15,
                'description' => '鉄で鍛えられた実用的な剣',
            ],
            [
                'name' => '鋼鉄の剣',
                'type' => 'weapon',
                'rarity' => 'rare',
                'level_requirement' => 10,
                'attack_bonus' => 30,
                'hp_bonus' => 10,
                'description' => '鋼鉄製の鋭い剣',
            ],
            [
                'name' => '聖なる剣',
                'type' => 'weapon',
                'rarity' => 'epic',
                'level_requirement' => 20,
                'attack_bonus' => 50,
                'hp_bonus' => 20,
                'magic_attack_bonus' => 10,
                'description' => '聖なる力が宿る伝説の剣',
            ],
            [
                'name' => 'エクスカリバー',
                'type' => 'weapon',
                'rarity' => 'legendary',
                'level_requirement' => 30,
                'attack_bonus' => 100,
                'hp_bonus' => 50,
                'magic_attack_bonus' => 30,
                'description' => '伝説の最強の剣',
            ],

            // 武器 - 杖
            [
                'name' => '木の杖',
                'type' => 'weapon',
                'rarity' => 'common',
                'level_requirement' => 1,
                'magic_attack_bonus' => 8,
                'description' => '初心者向けの木製の杖',
            ],
            [
                'name' => '魔法の杖',
                'type' => 'weapon',
                'rarity' => 'uncommon',
                'level_requirement' => 5,
                'magic_attack_bonus' => 20,
                'mp_bonus' => 10,
                'description' => '魔力が込められた杖',
            ],
            [
                'name' => '賢者の杖',
                'type' => 'weapon',
                'rarity' => 'rare',
                'level_requirement' => 10,
                'magic_attack_bonus' => 40,
                'mp_bonus' => 30,
                'description' => '賢者が使う強力な杖',
            ],
            [
                'name' => '大魔導士の杖',
                'type' => 'weapon',
                'rarity' => 'epic',
                'level_requirement' => 20,
                'magic_attack_bonus' => 70,
                'mp_bonus' => 60,
                'description' => '大魔導士専用の杖',
            ],

            // 武器 - 弓
            [
                'name' => '短弓',
                'type' => 'weapon',
                'rarity' => 'common',
                'level_requirement' => 1,
                'attack_bonus' => 6,
                'speed_bonus' => 2,
                'description' => '軽量で扱いやすい弓',
            ],
            [
                'name' => '長弓',
                'type' => 'weapon',
                'rarity' => 'uncommon',
                'level_requirement' => 5,
                'attack_bonus' => 18,
                'speed_bonus' => 5,
                'description' => '射程が長く威力のある弓',
            ],
            [
                'name' => 'エルフの弓',
                'type' => 'weapon',
                'rarity' => 'rare',
                'level_requirement' => 10,
                'attack_bonus' => 35,
                'speed_bonus' => 10,
                'description' => 'エルフが作った精巧な弓',
            ],

            // 武器 - 短剣
            [
                'name' => '鉄の短剣',
                'type' => 'weapon',
                'rarity' => 'common',
                'level_requirement' => 1,
                'attack_bonus' => 4,
                'speed_bonus' => 3,
                'description' => '素早く攻撃できる短剣',
            ],
            [
                'name' => '暗殺者の短剣',
                'type' => 'weapon',
                'rarity' => 'rare',
                'level_requirement' => 10,
                'attack_bonus' => 32,
                'speed_bonus' => 15,
                'description' => '暗殺に特化した短剣',
            ],

            // 防具 - 兜
            [
                'name' => '革の帽子',
                'type' => 'armor',
                'rarity' => 'common',
                'level_requirement' => 1,
                'defense_bonus' => 3,
                'description' => '革製の簡素な帽子',
            ],
            [
                'name' => '鉄の兜',
                'type' => 'armor',
                'rarity' => 'uncommon',
                'level_requirement' => 5,
                'defense_bonus' => 10,
                'hp_bonus' => 15,
                'description' => '鉄製の頑丈な兜',
            ],
            [
                'name' => '騎士の兜',
                'type' => 'armor',
                'rarity' => 'rare',
                'level_requirement' => 10,
                'defense_bonus' => 20,
                'hp_bonus' => 30,
                'description' => '騎士が着用する高級な兜',
            ],
            [
                'name' => 'ドラゴンの兜',
                'type' => 'armor',
                'rarity' => 'epic',
                'level_requirement' => 20,
                'defense_bonus' => 40,
                'hp_bonus' => 60,
                'description' => 'ドラゴンの鱗で作られた兜',
            ],

            // 防具 - 鎧
            [
                'name' => '革の鎧',
                'type' => 'armor',
                'rarity' => 'common',
                'level_requirement' => 1,
                'defense_bonus' => 5,
                'hp_bonus' => 10,
                'description' => '革製の軽い鎧',
            ],
            [
                'name' => '鉄の鎧',
                'type' => 'armor',
                'rarity' => 'uncommon',
                'level_requirement' => 5,
                'defense_bonus' => 15,
                'hp_bonus' => 25,
                'description' => '鉄製の頑丈な鎧',
            ],
            [
                'name' => '騎士の鎧',
                'type' => 'armor',
                'rarity' => 'rare',
                'level_requirement' => 10,
                'defense_bonus' => 30,
                'hp_bonus' => 50,
                'description' => '騎士専用の高級な鎧',
            ],
            [
                'name' => 'ドラゴンの鎧',
                'type' => 'armor',
                'rarity' => 'epic',
                'level_requirement' => 20,
                'defense_bonus' => 60,
                'hp_bonus' => 100,
                'description' => 'ドラゴンの鱗で作られた最強の鎧',
            ],
            [
                'name' => '神聖なる鎧',
                'type' => 'armor',
                'rarity' => 'legendary',
                'level_requirement' => 30,
                'defense_bonus' => 120,
                'hp_bonus' => 200,
                'magic_attack_bonus' => 20,
                'description' => '神の加護を受けた伝説の鎧',
            ],

            // 防具 - 盾
            [
                'name' => '木の盾',
                'type' => 'armor',
                'rarity' => 'common',
                'level_requirement' => 1,
                'defense_bonus' => 4,
                'description' => '木製の簡素な盾',
            ],
            [
                'name' => '鉄の盾',
                'type' => 'armor',
                'rarity' => 'uncommon',
                'level_requirement' => 5,
                'defense_bonus' => 12,
                'hp_bonus' => 20,
                'description' => '鉄製の盾',
            ],
            [
                'name' => '騎士の盾',
                'type' => 'armor',
                'rarity' => 'rare',
                'level_requirement' => 10,
                'defense_bonus' => 25,
                'hp_bonus' => 40,
                'description' => '騎士の紋章が入った盾',
            ],

            // アクセサリ - 指輪
            [
                'name' => '銅の指輪',
                'type' => 'accessory',
                'rarity' => 'common',
                'level_requirement' => 1,
                'hp_bonus' => 5,
                'description' => '銅製の簡素な指輪',
            ],
            [
                'name' => '銀の指輪',
                'type' => 'accessory',
                'rarity' => 'uncommon',
                'level_requirement' => 5,
                'hp_bonus' => 15,
                'mp_bonus' => 10,
                'description' => '銀製の指輪',
            ],
            [
                'name' => '金の指輪',
                'type' => 'accessory',
                'rarity' => 'rare',
                'level_requirement' => 10,
                'hp_bonus' => 30,
                'mp_bonus' => 25,
                'attack_bonus' => 5,
                'description' => '金製の高級な指輪',
            ],
            [
                'name' => '魔力の指輪',
                'type' => 'accessory',
                'rarity' => 'epic',
                'level_requirement' => 15,
                'mp_bonus' => 50,
                'magic_attack_bonus' => 20,
                'description' => '魔力を高める指輪',
            ],
            [
                'name' => '力の指輪',
                'type' => 'accessory',
                'rarity' => 'epic',
                'level_requirement' => 15,
                'hp_bonus' => 40,
                'attack_bonus' => 25,
                'description' => '力を高める指輪',
            ],

            // アクセサリ - お守り
            [
                'name' => '木のお守り',
                'type' => 'accessory',
                'rarity' => 'common',
                'level_requirement' => 1,
                'defense_bonus' => 2,
                'description' => '木製のお守り',
            ],
            [
                'name' => '銀のお守り',
                'type' => 'accessory',
                'rarity' => 'uncommon',
                'level_requirement' => 5,
                'defense_bonus' => 8,
                'hp_bonus' => 10,
                'description' => '銀製のお守り',
            ],
            [
                'name' => '聖なるお守り',
                'type' => 'accessory',
                'rarity' => 'rare',
                'level_requirement' => 10,
                'defense_bonus' => 15,
                'hp_bonus' => 25,
                'mp_bonus' => 20,
                'description' => '聖なる力が宿るお守り',
            ],
            [
                'name' => '守護のお守り',
                'type' => 'accessory',
                'rarity' => 'epic',
                'level_requirement' => 15,
                'defense_bonus' => 30,
                'hp_bonus' => 50,
                'description' => '強力な守護の力を持つお守り',
            ],
            [
                'name' => '不死のお守り',
                'type' => 'accessory',
                'rarity' => 'legendary',
                'level_requirement' => 25,
                'defense_bonus' => 50,
                'hp_bonus' => 150,
                'mp_bonus' => 100,
                'description' => '不死の力を授けると言われる伝説のお守り',
            ],
        ];

        foreach ($equipments as $equipment) {
            EquipmentType::create($equipment);
        }
    }
}
