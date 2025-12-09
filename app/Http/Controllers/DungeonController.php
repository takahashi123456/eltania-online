<?php

namespace App\Http\Controllers;

use App\Models\Dungeon;
use App\Models\DungeonExploration;
use App\Models\DungeonMap;
use App\Models\EquipmentType;
use App\Models\Inventory;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class DungeonController extends Controller
{
    /**
     * ダンジョン一覧
     */
    public function index(): Response
    {
        $character = auth()->user()->characters()->first();
        $dungeons = Dungeon::all();

        // 各ダンジョンの探索状態を取得
        $explorations = $character->dungeonExplorations()
            ->with('dungeon')
            ->get()
            ->keyBy('dungeon_id');

        return Inertia::render('Game/Dungeon/Index', [
            'character' => $character,
            'dungeons' => $dungeons,
            'explorations' => $explorations,
        ]);
    }

    /**
     * ダンジョン探索開始
     */
    public function enter(Request $request, int $dungeonId)
    {
        $character = auth()->user()->characters()->first();
        $dungeon = Dungeon::findOrFail($dungeonId);

        // 既存の探索状態があれば取得、なければ作成
        $exploration = DungeonExploration::where('character_id', $character->id)
            ->where('dungeon_id', $dungeon->id)
            ->first();

        $isNewExploration = !$exploration;

        if ($isNewExploration) {
            // 1階層目のマップを取得
            $map = $dungeon->getMap(1);
            if (!$map) {
                return back()->with('error', 'マップが生成されていません');
            }

            // スタート地点を最初の部屋の中央に設定
            $startPosition = $this->findStartPosition($map->map_data);

            $exploration = DungeonExploration::create([
                'character_id' => $character->id,
                'dungeon_id' => $dungeon->id,
                'current_floor' => 1,
                'position_x' => $startPosition['x'],
                'position_y' => $startPosition['y'],
                'direction' => 'north',
                'explored_tiles' => [],
            ]);
        }

        return redirect()->route('dungeon.explore');
    }

    /**
     * 探索画面
     */
    public function explore(): Response
    {
        $character = auth()->user()->characters()->first();

        // 最後に探索していたダンジョンを取得
        $exploration = $character->dungeonExplorations()
            ->with('dungeon')
            ->latest('updated_at')
            ->first();

        if (!$exploration) {
            return redirect()->route('dungeon.index')
                ->with('error', 'ダンジョンを選択してください');
        }

        // 現在の階層のマップを取得
        $map = $exploration->dungeon->getMap($exploration->current_floor);

        // プレイヤーの周囲を探索済みにする
        $this->revealSurroundings($exploration);

        return Inertia::render('Game/Dungeon/Explore', [
            'character' => $character,
            'exploration' => $exploration,
            'dungeon' => $exploration->dungeon,
            'map' => $map,
        ]);
    }

    /**
     * キャラクター移動
     */
    public function move(Request $request)
    {
        $validated = $request->validate([
            'action' => 'required|in:forward,backward',
        ]);

        $character = auth()->user()->characters()->first();
        $exploration = $character->dungeonExplorations()
            ->latest('updated_at')
            ->first();

        if (!$exploration) {
            return back()->with('error', 'ダンジョンを探索していません');
        }

        $map = $exploration->dungeon->getMap($exploration->current_floor);
        $mapData = $map->map_data;

        // 新しい位置を計算
        $newX = $exploration->position_x;
        $newY = $exploration->position_y;

        // 向きに基づいて移動方向を決定
        $direction = $exploration->direction;
        $isForward = $validated['action'] === 'forward';

        switch ($direction) {
            case 'north':
                $newY += $isForward ? -1 : 1;
                break;
            case 'south':
                $newY += $isForward ? 1 : -1;
                break;
            case 'east':
                $newX += $isForward ? 1 : -1;
                break;
            case 'west':
                $newX += $isForward ? -1 : 1;
                break;
        }

        // マップの範囲内か確認
        if ($newX < 0 || $newX >= $exploration->dungeon->width ||
            $newY < 0 || $newY >= $exploration->dungeon->height) {
            return back()->with('error', 'マップの外には移動できません');
        }

        // 移動先が床または階段か確認
        $tile = $mapData['tiles'][$newY][$newX];
        if ($tile === 0) { // 壁
            return back()->with('error', '壁には移動できません');
        }

        // 位置を更新
        $exploration->position_x = $newX;
        $exploration->position_y = $newY;
        $exploration->save();

        // 周囲を探索
        $this->revealSurroundings($exploration);

        // 移動先に敵がいるか確認
        foreach ($mapData['enemies'] as $index => $enemy) {
            if ($enemy[0] === $newX && $enemy[1] === $newY) {
                // 敵を削除
                $mapData['enemies'] = array_values(array_filter($mapData['enemies'], function($e, $i) use ($index) {
                    return $i !== $index;
                }, ARRAY_FILTER_USE_BOTH));

                $map->map_data = $mapData;
                $map->save();

                // バトルレコードを作成
                $character = auth()->user()->characters()->first();
                $monsterTypeId = $enemy[2];
                $monsterType = \App\Models\MonsterType::findOrFail($monsterTypeId);

                $battle = \App\Models\Battle::create([
                    'character_id' => $character->id,
                    'monster_type_id' => $monsterType->id,
                    'character_current_hp' => $character->hp,
                    'character_max_hp' => $character->max_hp,
                    'character_current_mp' => $character->mp,
                    'character_max_mp' => $character->max_mp,
                    'monster_current_hp' => $monsterType->hp,
                    'monster_max_hp' => $monsterType->hp,
                    'turn' => 1,
                    'status' => 'in_progress',
                    'source' => 'dungeon',
                    'log' => [],
                ]);

                // バトル画面に遷移
                return redirect()->route('game.battle.show', $battle);
            }
        }

        return redirect()->route('dungeon.explore');
    }

    /**
     * キャラクター回転
     */
    public function rotate(Request $request)
    {
        $validated = $request->validate([
            'rotation' => 'required|in:left,right',
        ]);

        $character = auth()->user()->characters()->first();
        $exploration = $character->dungeonExplorations()
            ->latest('updated_at')
            ->first();

        if (!$exploration) {
            return back()->with('error', 'ダンジョンを探索していません');
        }

        // 回転方向に基づいて新しい向きを計算
        $directions = ['north', 'east', 'south', 'west'];
        $currentIndex = array_search($exploration->direction, $directions);

        if ($validated['rotation'] === 'right') {
            $newIndex = ($currentIndex + 1) % 4;
        } else {
            $newIndex = ($currentIndex - 1 + 4) % 4;
        }

        $exploration->direction = $directions[$newIndex];
        $exploration->save();

        return redirect()->route('dungeon.explore');
    }

    /**
     * 階段を使って階層移動
     */
    public function stair(Request $request)
    {
        $validated = $request->validate([
            'direction' => 'required|in:up,down',
        ]);

        $character = auth()->user()->characters()->first();
        $exploration = $character->dungeonExplorations()
            ->latest('updated_at')
            ->first();

        if (!$exploration) {
            return back()->with('error', 'ダンジョンを探索していません');
        }

        $map = $exploration->dungeon->getMap($exploration->current_floor);
        $mapData = $map->map_data;

        // 現在位置が階段か確認
        $currentTile = $mapData['tiles'][$exploration->position_y][$exploration->position_x];

        if ($validated['direction'] === 'up' && $currentTile !== 2) {
            return back()->with('error', '上り階段がありません');
        }

        if ($validated['direction'] === 'down' && $currentTile !== 3) {
            return back()->with('error', '下り階段がありません');
        }

        // 階層移動
        $newFloor = $validated['direction'] === 'up'
            ? $exploration->current_floor - 1
            : $exploration->current_floor + 1;

        // 階層範囲チェック
        if ($newFloor < 1 || $newFloor > $exploration->dungeon->max_floor) {
            return back()->with('error', '移動できません');
        }

        $exploration->current_floor = $newFloor;

        // 新しい階層のマップを取得
        $newMap = $exploration->dungeon->getMap($newFloor);

        // 階段の位置を探す
        $stairType = $validated['direction'] === 'up' ? 3 : 2; // 上りなら下り階段、下りなら上り階段
        for ($y = 0; $y < $exploration->dungeon->height; $y++) {
            for ($x = 0; $x < $exploration->dungeon->width; $x++) {
                if ($newMap->map_data['tiles'][$y][$x] === $stairType) {
                    $exploration->position_x = $x;
                    $exploration->position_y = $y;
                    break 2;
                }
            }
        }

        $exploration->save();

        return redirect()->route('dungeon.explore')
            ->with('success', "第{$newFloor}層に移動しました");
    }

    /**
     * 宝箱を開ける
     */
    public function treasure(Request $request)
    {
        $character = auth()->user()->characters()->first();
        $exploration = $character->dungeonExplorations()
            ->latest('updated_at')
            ->first();

        if (!$exploration) {
            return back()->with('error', 'ダンジョンを探索していません');
        }

        $map = $exploration->dungeon->getMap($exploration->current_floor);
        $mapData = $map->map_data;

        // 現在位置に宝箱があるか確認
        $foundTreasure = null;
        $foundIndex = null;

        foreach ($mapData['treasures'] as $index => $treasure) {
            if ($treasure[0] === $exploration->position_x &&
                $treasure[1] === $exploration->position_y) {
                $foundTreasure = $treasure;
                $foundIndex = $index;
                break;
            }
        }

        if (!$foundTreasure) {
            return back()->with('error', 'ここには宝箱がありません');
        }

        // 宝箱を削除
        $mapData['treasures'] = array_values(array_filter($mapData['treasures'], function($t, $i) use ($foundIndex) {
            return $i !== $foundIndex;
        }, ARRAY_FILTER_USE_BOTH));

        $map->map_data = $mapData;
        $map->save();

        // 宝箱の種類を取得
        $treasureType = $foundTreasure[2];
        $message = "宝箱を開けた！";
        $items = [];

        // 装備品の場合
        if ($treasureType === 'equipment' && isset($foundTreasure[3])) {
            $equipmentId = $foundTreasure[3];
            $equipment = EquipmentType::find($equipmentId);

            if ($equipment) {
                // インベントリに追加
                Inventory::addItem($character->id, $equipmentId, 1);

                // レア度に応じた表示色を取得
                $rarityText = match($equipment->rarity) {
                    'common' => 'コモン',
                    'uncommon' => 'アンコモン',
                    'rare' => 'レア',
                    'epic' => 'エピック',
                    'legendary' => 'レジェンダリー',
                    default => '',
                };

                $items[] = "{$equipment->name}({$rarityText})";
            }
        }
        // ゴールドの場合
        elseif ($treasureType === 'gold' && isset($foundTreasure[3])) {
            $goldAmount = $foundTreasure[3];
            $territory = $character->territories()->where('is_capital', true)->first();

            if ($territory && $territory->resource) {
                $territory->resource->gold += $goldAmount;
                $territory->resource->save();
            }

            $items[] = "金{$goldAmount}";
        }
        // 旧形式の宝箱（互換性のため残す）
        else {
            $reward = $this->generateReward($treasureType, $exploration->current_floor);
            $territory = $character->territories()->where('is_capital', true)->first();

            if ($territory && $territory->resource) {
                $territory->resource->food += $reward['food'];
                $territory->resource->wood += $reward['wood'];
                $territory->resource->gold += $reward['gold'];
                $territory->resource->stone += $reward['stone'];
                $territory->resource->save();
            }

            if ($reward['food'] > 0) $items[] = "食糧{$reward['food']}";
            if ($reward['wood'] > 0) $items[] = "木材{$reward['wood']}";
            if ($reward['gold'] > 0) $items[] = "金{$reward['gold']}";
            if ($reward['stone'] > 0) $items[] = "石材{$reward['stone']}";
        }

        if (!empty($items)) {
            $message .= " " . implode('、', $items) . "を手に入れた！";
        }

        return redirect()->route('dungeon.explore')
            ->with('success', $message);
    }

    /**
     * スタート位置を見つける（最初の床タイル）
     */
    private function findStartPosition(array $mapData): array
    {
        for ($y = 0; $y < count($mapData['tiles']); $y++) {
            for ($x = 0; $x < count($mapData['tiles'][$y]); $x++) {
                if ($mapData['tiles'][$y][$x] === 1) { // 床
                    return ['x' => $x, 'y' => $y];
                }
            }
        }

        return ['x' => 1, 'y' => 1];
    }

    /**
     * プレイヤーの周囲を探索済みにする
     */
    private function revealSurroundings(DungeonExploration $exploration): void
    {
        $radius = 2; // 視界範囲

        for ($dy = -$radius; $dy <= $radius; $dy++) {
            for ($dx = -$radius; $dx <= $radius; $dx++) {
                $x = $exploration->position_x + $dx;
                $y = $exploration->position_y + $dy;

                if ($x >= 0 && $x < $exploration->dungeon->width &&
                    $y >= 0 && $y < $exploration->dungeon->height) {
                    $exploration->exploreTile($x, $y);
                }
            }
        }
    }

    /**
     * 報酬を生成
     */
    private function generateReward(string $treasureType, int $floor): array
    {
        $multiplier = $floor; // 階層によるボーナス

        return match($treasureType) {
            'gold' => [
                'food' => rand(50, 150) * $multiplier,
                'wood' => rand(30, 100) * $multiplier,
                'gold' => rand(100, 300) * $multiplier,
                'stone' => rand(20, 80) * $multiplier,
            ],
            'potion' => [
                'food' => rand(100, 200) * $multiplier,
                'wood' => rand(20, 60) * $multiplier,
                'gold' => rand(50, 150) * $multiplier,
                'stone' => rand(10, 40) * $multiplier,
            ],
            'equipment' => [
                'food' => rand(30, 100) * $multiplier,
                'wood' => rand(50, 150) * $multiplier,
                'gold' => rand(150, 400) * $multiplier,
                'stone' => rand(30, 100) * $multiplier,
            ],
            default => [
                'food' => rand(50, 150) * $multiplier,
                'wood' => rand(50, 150) * $multiplier,
                'gold' => rand(100, 300) * $multiplier,
                'stone' => rand(50, 150) * $multiplier,
            ],
        };
    }
}
