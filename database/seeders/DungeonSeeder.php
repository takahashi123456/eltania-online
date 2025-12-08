<?php

namespace Database\Seeders;

use App\Models\Dungeon;
use Illuminate\Database\Seeder;

class DungeonSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Dungeon::create([
            'name' => '忘れられた地下迷宮',
            'description' => '古代の魔法使いによって封印されたと言われる地下迷宮。深層には強力な魔物と貴重な宝が眠っているという。',
            'max_floor' => 10,
            'width' => 20,
            'height' => 20,
        ]);
    }
}
