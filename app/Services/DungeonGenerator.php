<?php

namespace App\Services;

use App\Models\Dungeon;
use App\Models\DungeonMap;
use App\Models\EquipmentType;
use App\Models\MonsterType;

class DungeonGenerator
{
    private int $width;
    private int $height;
    private array $tiles;
    private array $rooms;

    // タイル種別
    const TILE_WALL = 0;
    const TILE_FLOOR = 1;
    const TILE_STAIRS_UP = 2;
    const TILE_STAIRS_DOWN = 3;

    /**
     * 指定された階層のマップを生成
     */
    public function generateFloor(int $dungeonId, int $floor): DungeonMap
    {
        $dungeon = Dungeon::findOrFail($dungeonId);
        $this->width = $dungeon->width;
        $this->height = $dungeon->height;

        // シード値を生成（再現性のため）
        $seed = md5("{$dungeonId}-{$floor}-" . time());
        mt_srand(crc32($seed));

        // マップを初期化（全て壁）
        $this->tiles = array_fill(0, $this->height, array_fill(0, $this->width, self::TILE_WALL));
        $this->rooms = [];

        // ステップ1: ランダムに部屋を配置
        $this->generateRooms();

        // ステップ2: 部屋同士を通路で接続
        $this->connectRooms();

        // ステップ3: 階段を配置
        $this->placeStairs($floor, $dungeon->max_floor);

        // ステップ4: 敵を配置
        $enemies = $this->placeEnemies($floor);

        // ステップ5: トレジャーを配置
        $treasures = $this->placeTreasures($floor);

        // マップデータを作成
        $mapData = [
            'tiles' => $this->tiles,
            'enemies' => $enemies,
            'treasures' => $treasures,
        ];

        // 既存のマップがあれば更新、なければ作成
        $map = DungeonMap::updateOrCreate(
            [
                'dungeon_id' => $dungeonId,
                'floor' => $floor,
            ],
            [
                'map_data' => $mapData,
                'seed' => $seed,
            ]
        );

        return $map;
    }

    /**
     * ランダムに部屋を生成
     */
    private function generateRooms(): void
    {
        $roomCount = mt_rand(4, 8);

        for ($i = 0; $i < $roomCount; $i++) {
            $attempts = 0;
            $maxAttempts = 50;

            while ($attempts < $maxAttempts) {
                // 部屋のサイズ（最小4x4、最大10x10）
                $roomWidth = mt_rand(4, 10);
                $roomHeight = mt_rand(4, 10);

                // 部屋の位置（壁から1マス離す）
                $x = mt_rand(1, $this->width - $roomWidth - 1);
                $y = mt_rand(1, $this->height - $roomHeight - 1);

                $room = [
                    'x' => $x,
                    'y' => $y,
                    'width' => $roomWidth,
                    'height' => $roomHeight,
                ];

                // 他の部屋と重ならないか確認
                if ($this->canPlaceRoom($room)) {
                    $this->placeRoom($room);
                    $this->rooms[] = $room;
                    break;
                }

                $attempts++;
            }
        }
    }

    /**
     * 部屋を配置できるか確認
     */
    private function canPlaceRoom(array $room): bool
    {
        foreach ($this->rooms as $existingRoom) {
            // 部屋同士が重ならないか確認（マージン2マス）
            if (
                $room['x'] < $existingRoom['x'] + $existingRoom['width'] + 2 &&
                $room['x'] + $room['width'] + 2 > $existingRoom['x'] &&
                $room['y'] < $existingRoom['y'] + $existingRoom['height'] + 2 &&
                $room['y'] + $room['height'] + 2 > $existingRoom['y']
            ) {
                return false;
            }
        }
        return true;
    }

    /**
     * 部屋を配置（床タイルで埋める）
     */
    private function placeRoom(array $room): void
    {
        for ($y = $room['y']; $y < $room['y'] + $room['height']; $y++) {
            for ($x = $room['x']; $x < $room['x'] + $room['width']; $x++) {
                $this->tiles[$y][$x] = self::TILE_FLOOR;
            }
        }
    }

    /**
     * 部屋同士を通路で接続
     */
    private function connectRooms(): void
    {
        for ($i = 0; $i < count($this->rooms) - 1; $i++) {
            $room1 = $this->rooms[$i];
            $room2 = $this->rooms[$i + 1];

            // 部屋の中心を取得
            $x1 = (int)($room1['x'] + $room1['width'] / 2);
            $y1 = (int)($room1['y'] + $room1['height'] / 2);
            $x2 = (int)($room2['x'] + $room2['width'] / 2);
            $y2 = (int)($room2['y'] + $room2['height'] / 2);

            // L字型の通路を作成
            if (mt_rand(0, 1) === 0) {
                // 横 → 縦
                $this->createHorizontalCorridor($x1, $x2, $y1);
                $this->createVerticalCorridor($y1, $y2, $x2);
            } else {
                // 縦 → 横
                $this->createVerticalCorridor($y1, $y2, $x1);
                $this->createHorizontalCorridor($x1, $x2, $y2);
            }
        }
    }

    /**
     * 横方向の通路を作成
     */
    private function createHorizontalCorridor(int $x1, int $x2, int $y): void
    {
        $start = min($x1, $x2);
        $end = max($x1, $x2);

        for ($x = $start; $x <= $end; $x++) {
            if ($y >= 0 && $y < $this->height && $x >= 0 && $x < $this->width) {
                $this->tiles[$y][$x] = self::TILE_FLOOR;
            }
        }
    }

    /**
     * 縦方向の通路を作成
     */
    private function createVerticalCorridor(int $y1, int $y2, int $x): void
    {
        $start = min($y1, $y2);
        $end = max($y1, $y2);

        for ($y = $start; $y <= $end; $y++) {
            if ($y >= 0 && $y < $this->height && $x >= 0 && $x < $this->width) {
                $this->tiles[$y][$x] = self::TILE_FLOOR;
            }
        }
    }

    /**
     * 階段を配置
     */
    private function placeStairs(int $floor, int $maxFloor): void
    {
        if (empty($this->rooms)) {
            return;
        }

        // 下り階段（最上階以外）
        if ($floor < $maxFloor) {
            $room = $this->rooms[count($this->rooms) - 1];
            $x = $room['x'] + (int)($room['width'] / 2);
            $y = $room['y'] + (int)($room['height'] / 2);
            $this->tiles[$y][$x] = self::TILE_STAIRS_DOWN;
        }

        // 上り階段（1階以外）
        if ($floor > 1) {
            $room = $this->rooms[0];
            $x = $room['x'] + (int)($room['width'] / 2);
            $y = $room['y'] + (int)($room['height'] / 2);
            $this->tiles[$y][$x] = self::TILE_STAIRS_UP;
        }
    }

    /**
     * 敵を配置
     */
    private function placeEnemies(int $floor): array
    {
        $enemies = [];
        $enemyCount = mt_rand(3, 8) + $floor; // 階層が深いほど敵が増える

        // 配置可能なモンスタータイプを取得
        $monsterTypes = MonsterType::all();
        if ($monsterTypes->isEmpty()) {
            return $enemies;
        }

        for ($i = 0; $i < $enemyCount; $i++) {
            $position = $this->getRandomFloorPosition();
            if ($position) {
                // 階層に応じたモンスターを選択（ランダム + 階層補正）
                $monsterType = $monsterTypes->random();
                $enemies[] = [$position['x'], $position['y'], $monsterType->id];
            }
        }

        return $enemies;
    }

    /**
     * トレジャーを配置
     */
    private function placeTreasures(int $floor): array
    {
        $treasures = [];
        $treasureCount = mt_rand(1, 3);

        for ($i = 0; $i < $treasureCount; $i++) {
            $position = $this->getRandomFloorPosition();
            if ($position) {
                // 70%の確率で装備品、30%の確率でゴールド
                $roll = mt_rand(1, 100);

                if ($roll <= 70) {
                    // 装備品をドロップ
                    $equipment = $this->getRandomEquipment($floor);
                    if ($equipment) {
                        $treasures[] = [
                            $position['x'],
                            $position['y'],
                            'equipment',
                            $equipment->id,
                        ];
                    } else {
                        // 装備品が見つからない場合はゴールドにフォールバック
                        $goldAmount = mt_rand(50, 150) * $floor;
                        $treasures[] = [
                            $position['x'],
                            $position['y'],
                            'gold',
                            $goldAmount,
                        ];
                    }
                } else {
                    // ゴールド（階層に応じて増加）
                    $goldAmount = mt_rand(50, 150) * $floor;
                    $treasures[] = [
                        $position['x'],
                        $position['y'],
                        'gold',
                        $goldAmount,
                    ];
                }
            }
        }

        return $treasures;
    }

    /**
     * レア度に応じた装備品をランダムに取得
     * 階層が深いほど高レアリティが出やすい
     */
    private function getRandomEquipment(int $floor): ?EquipmentType
    {
        // レア度ごとの出現確率（階層による補正あり）
        $rarityWeights = $this->getRarityWeights($floor);

        // 最大5回試行（抽選されたレア度で装備品が見つからない場合は再抽選）
        for ($attempt = 0; $attempt < 5; $attempt++) {
            // レア度を抽選
            $rarity = $this->weightedRandom($rarityWeights);

            // 該当レア度の装備品を取得
            $equipments = EquipmentType::where('rarity', $rarity)
                ->where('level_requirement', '<=', $floor * 3) // 階層に応じたレベル制限
                ->get();

            if ($equipments->isNotEmpty()) {
                return $equipments->random();
            }
        }

        // 5回試行しても見つからない場合は、レベル制限内のすべての装備品からランダムに選択
        $allEquipments = EquipmentType::where('level_requirement', '<=', $floor * 3)->get();
        return $allEquipments->isNotEmpty() ? $allEquipments->random() : null;
    }

    /**
     * 階層に応じたレア度の重み付けを取得
     */
    private function getRarityWeights(int $floor): array
    {
        $weights = [
            EquipmentType::RARITY_COMMON => 50,
            EquipmentType::RARITY_UNCOMMON => 30,
            EquipmentType::RARITY_RARE => 15,
            EquipmentType::RARITY_EPIC => 4,
            EquipmentType::RARITY_LEGENDARY => 1,
        ];

        // 階層が深いほど高レアリティの確率を上げる
        if ($floor >= 3) {
            $weights[EquipmentType::RARITY_UNCOMMON] += 10;
            $weights[EquipmentType::RARITY_COMMON] -= 10;
        }

        if ($floor >= 5) {
            $weights[EquipmentType::RARITY_RARE] += 10;
            $weights[EquipmentType::RARITY_UNCOMMON] -= 5;
            $weights[EquipmentType::RARITY_COMMON] -= 5;
        }

        if ($floor >= 8) {
            $weights[EquipmentType::RARITY_EPIC] += 6;
            $weights[EquipmentType::RARITY_RARE] += 4;
            $weights[EquipmentType::RARITY_UNCOMMON] -= 5;
            $weights[EquipmentType::RARITY_COMMON] -= 5;
        }

        if ($floor >= 10) {
            $weights[EquipmentType::RARITY_LEGENDARY] += 4;
            $weights[EquipmentType::RARITY_EPIC] += 6;
            $weights[EquipmentType::RARITY_COMMON] -= 10;
        }

        // 負の値にならないよう調整
        foreach ($weights as $key => $value) {
            if ($value < 0) {
                $weights[$key] = 0;
            }
        }

        return $weights;
    }

    /**
     * 重み付きランダム選択
     */
    private function weightedRandom(array $weights): string
    {
        $total = array_sum($weights);
        $random = mt_rand(1, $total);

        $current = 0;
        foreach ($weights as $key => $weight) {
            $current += $weight;
            if ($random <= $current) {
                return $key;
            }
        }

        return array_key_first($weights);
    }

    /**
     * ランダムな床タイルの位置を取得
     */
    private function getRandomFloorPosition(): ?array
    {
        $attempts = 0;
        $maxAttempts = 100;

        while ($attempts < $maxAttempts) {
            $x = mt_rand(0, $this->width - 1);
            $y = mt_rand(0, $this->height - 1);

            // 床タイルか確認
            if ($this->tiles[$y][$x] === self::TILE_FLOOR) {
                return ['x' => $x, 'y' => $y];
            }

            $attempts++;
        }

        return null;
    }
}
