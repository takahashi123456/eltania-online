import AuthenticatedLayout from "@/Layouts/AuthenticatedLayout";
import { Head, router, usePage } from "@inertiajs/react";
import { useEffect, useState } from "react";

interface MapData {
    tiles: number[][];
    enemies: [number, number, number][];
    treasures: [number, number, string][];
}

interface DungeonMap {
    id: number;
    dungeon_id: number;
    floor: number;
    map_data: MapData;
    seed: string;
}

interface Exploration {
    id: number;
    character_id: number;
    dungeon_id: number;
    current_floor: number;
    position_x: number;
    position_y: number;
    direction: "north" | "south" | "east" | "west";
    explored_tiles: string[];
}

interface Dungeon {
    id: number;
    name: string;
    max_floor: number;
    width: number;
    height: number;
}

interface Props {
    character: any;
    exploration: Exploration;
    dungeon: Dungeon;
    map: DungeonMap;
}

type Direction = "north" | "south" | "east" | "west";

export default function Explore({
    character,
    exploration,
    dungeon,
    map,
}: Props) {
    const { flash } = usePage().props as any;
    const [showTreasureModal, setShowTreasureModal] = useState(false);
    const [treasureMessage, setTreasureMessage] = useState("");

    const currentTile =
        map.map_data.tiles[exploration.position_y][exploration.position_x];

    // 宝箱取得のフラッシュメッセージを検知してモーダル表示
    useEffect(() => {
        if (flash?.success && flash.success.includes("宝箱")) {
            setTreasureMessage(flash.success);
            setShowTreasureModal(true);
        }
    }, [flash?.success, flash?.error]);

    const handleMove = (action: "forward" | "backward") => {
        router.post(
            route("dungeon.move"),
            { action },
            { preserveScroll: true, preserveState: true },
        );
    };

    const handleRotate = (rotation: "left" | "right") => {
        router.post(
            route("dungeon.rotate"),
            { rotation },
            { preserveScroll: true, preserveState: true },
        );
    };

    const handleStair = (direction: string) => {
        router.post(
            route("dungeon.stair"),
            { direction },
            { preserveScroll: true, preserveState: true },
        );
    };

    const handleTreasure = () => {
        router.post(
            route("dungeon.treasure"),
            {},
            {
                preserveScroll: true,
                preserveState: false,
                onSuccess: (page) => {
                    const props = page.props as any;
                    if (props.flash?.success && props.flash.success.includes("宝箱")) {
                        setTreasureMessage(props.flash.success);
                        setShowTreasureModal(true);
                    }
                },
            },
        );
    };

    // キーボード操作
    useEffect(() => {
        const handleKeyPress = (e: KeyboardEvent) => {
            // モーダルが開いている時はキー操作を無効化
            if (showTreasureModal) return;

            switch (e.key) {
                case "ArrowUp":
                case "w":
                case "W":
                    e.preventDefault();
                    handleMove("forward");
                    break;
                case "ArrowDown":
                case "s":
                case "S":
                    e.preventDefault();
                    handleMove("backward");
                    break;
                case "ArrowLeft":
                case "a":
                case "A":
                    e.preventDefault();
                    handleRotate("left");
                    break;
                case "ArrowRight":
                case "d":
                case "D":
                    e.preventDefault();
                    handleRotate("right");
                    break;
            }
        };

        window.addEventListener("keydown", handleKeyPress);
        return () => window.removeEventListener("keydown", handleKeyPress);
    }, [showTreasureModal]);

    // 向きから座標オフセットを取得
    const getDirectionOffset = (
        dir: Direction,
    ): { dx: number; dy: number } => {
        switch (dir) {
            case "north":
                return { dx: 0, dy: -1 };
            case "south":
                return { dx: 0, dy: 1 };
            case "east":
                return { dx: 1, dy: 0 };
            case "west":
                return { dx: -1, dy: 0 };
        }
    };

    // 向きから左右のオフセットを取得
    const getLeftRightOffset = (
        dir: Direction,
    ): { left: { dx: number; dy: number }; right: { dx: number; dy: number } } => {
        switch (dir) {
            case "north":
                return {
                    left: { dx: -1, dy: 0 },
                    right: { dx: 1, dy: 0 },
                };
            case "south":
                return {
                    left: { dx: 1, dy: 0 },
                    right: { dx: -1, dy: 0 },
                };
            case "east":
                return {
                    left: { dx: 0, dy: -1 },
                    right: { dx: 0, dy: 1 },
                };
            case "west":
                return {
                    left: { dx: 0, dy: 1 },
                    right: { dx: 0, dy: -1 },
                };
        }
    };

    // タイルが壁かどうかチェック
    const isWall = (x: number, y: number): boolean => {
        if (x < 0 || x >= dungeon.width || y < 0 || y >= dungeon.height) {
            return true;
        }
        return map.map_data.tiles[y][x] === 0;
    };

    // タイルが探索済みか確認
    const isExplored = (x: number, y: number): boolean => {
        return exploration.explored_tiles?.includes(`${x},${y}`) || false;
    };

    // 特定位置に敵がいるかチェック
    const hasEnemy = (x: number, y: number): boolean => {
        return map.map_data.enemies.some(
            (enemy) => enemy[0] === x && enemy[1] === y,
        );
    };

    // 特定位置に宝箱があるかチェック
    const hasTreasure = (x: number, y: number): boolean => {
        return map.map_data.treasures.some(
            (treasure) => treasure[0] === x && treasure[1] === y,
        );
    };

    // 2点間の距離を計算
    const getDistance = (
        x1: number,
        y1: number,
        x2: number,
        y2: number,
    ): number => {
        return Math.abs(x1 - x2) + Math.abs(y1 - y2);
    };

    // 一人称視点のビューを描画
    const FirstPersonView = () => {
        const { position_x, position_y, direction } = exploration;
        const forward = getDirectionOffset(direction);
        const { left, right } = getLeftRightOffset(direction);

        // 前方3マスの情報を取得
        const depth1 = {
            x: position_x + forward.dx,
            y: position_y + forward.dy,
        };
        const depth2 = {
            x: position_x + forward.dx * 2,
            y: position_y + forward.dy * 2,
        };
        const depth3 = {
            x: position_x + forward.dx * 3,
            y: position_y + forward.dy * 3,
        };

        // 各深度での左右の壁をチェック
        const d1_wall = isWall(depth1.x, depth1.y);
        const d1_left = isWall(depth1.x + left.dx, depth1.y + left.dy);
        const d1_right = isWall(depth1.x + right.dx, depth1.y + right.dy);
        const d1_enemy = !d1_wall && hasEnemy(depth1.x, depth1.y);
        const d1_treasure = !d1_wall && hasTreasure(depth1.x, depth1.y);
        const d1_tile = !d1_wall
            ? map.map_data.tiles[depth1.y][depth1.x]
            : 0;

        const d2_wall = isWall(depth2.x, depth2.y);
        const d2_left = isWall(depth2.x + left.dx, depth2.y + left.dy);
        const d2_right = isWall(depth2.x + right.dx, depth2.y + right.dy);
        const d2_enemy = !d2_wall && hasEnemy(depth2.x, depth2.y);
        const d2_treasure = !d2_wall && hasTreasure(depth2.x, depth2.y);

        const d3_wall = isWall(depth3.x, depth3.y);
        const d3_left = isWall(depth3.x + left.dx, depth3.y + left.dy);
        const d3_right = isWall(depth3.x + right.dx, depth3.y + right.dy);

        return (
            <div className="relative w-full h-full bg-black flex items-center justify-center overflow-hidden">
                {/* 背景（遠景） */}
                <div className="absolute inset-0 bg-gradient-to-b from-gray-900 via-gray-800 to-gray-900" />

                {/* 深度3（最も遠い） */}
                {!d3_wall && (
                    <div
                        className="absolute bg-gray-700 border border-gray-600"
                        style={{
                            width: "15%",
                            height: "20%",
                            top: "40%",
                            left: "42.5%",
                        }}
                    />
                )}
                {d3_left && (
                    <div
                        className="absolute bg-gray-800 border-r border-gray-700"
                        style={{
                            width: "12.5%",
                            height: "20%",
                            top: "40%",
                            left: "30%",
                        }}
                    >
                        <div className="absolute inset-0 opacity-30 bg-gradient-to-r from-gray-900 to-transparent" />
                    </div>
                )}
                {d3_right && (
                    <div
                        className="absolute bg-gray-800 border-l border-gray-700"
                        style={{
                            width: "12.5%",
                            height: "20%",
                            top: "40%",
                            right: "30%",
                        }}
                    >
                        <div className="absolute inset-0 opacity-30 bg-gradient-to-l from-gray-900 to-transparent" />
                    </div>
                )}

                {/* 深度2（中間） */}
                {!d2_wall && (
                    <div
                        className="absolute bg-gray-600 border border-gray-500"
                        style={{
                            width: "30%",
                            height: "40%",
                            top: "30%",
                            left: "35%",
                        }}
                    >
                        {d2_enemy && (
                            <div className="absolute inset-0 flex items-center justify-center">
                                <div className="text-red-500 text-4xl animate-pulse">
                                    👾
                                </div>
                            </div>
                        )}
                        {d2_treasure && (
                            <div className="absolute inset-0 flex items-center justify-center">
                                <div className="text-yellow-400 text-3xl animate-bounce">
                                    📦
                                </div>
                            </div>
                        )}
                    </div>
                )}
                {d2_left && (
                    <div
                        className="absolute bg-gray-700 border-r border-gray-600"
                        style={{
                            width: "17.5%",
                            height: "40%",
                            top: "30%",
                            left: "17.5%",
                        }}
                    >
                        <div className="absolute inset-0 opacity-40 bg-gradient-to-r from-gray-900 to-transparent" />
                    </div>
                )}
                {d2_right && (
                    <div
                        className="absolute bg-gray-700 border-l border-gray-600"
                        style={{
                            width: "17.5%",
                            height: "40%",
                            top: "30%",
                            right: "17.5%",
                        }}
                    >
                        <div className="absolute inset-0 opacity-40 bg-gradient-to-l from-gray-900 to-transparent" />
                    </div>
                )}

                {/* 深度1（最も近い） */}
                {!d1_wall && (
                    <div
                        className="absolute bg-gray-500 border border-gray-400"
                        style={{
                            width: "50%",
                            height: "65%",
                            top: "17.5%",
                            left: "25%",
                        }}
                    >
                        {/* 階段の表示 */}
                        {d1_tile === 2 && (
                            <div className="absolute bottom-0 left-0 right-0 h-1/4 bg-gradient-to-t from-green-600 to-transparent flex items-end justify-center pb-2">
                                <div className="text-green-300 text-2xl font-bold">
                                    ▲ 上り階段
                                </div>
                            </div>
                        )}
                        {d1_tile === 3 && (
                            <div className="absolute bottom-0 left-0 right-0 h-1/4 bg-gradient-to-t from-blue-600 to-transparent flex items-end justify-center pb-2">
                                <div className="text-blue-300 text-2xl font-bold">
                                    ▼ 下り階段
                                </div>
                            </div>
                        )}
                        {d1_enemy && (
                            <div className="absolute inset-0 flex items-center justify-center">
                                <div className="text-red-600 text-6xl animate-pulse">
                                    👾
                                </div>
                            </div>
                        )}
                        {d1_treasure && (
                            <div className="absolute inset-0 flex items-center justify-center">
                                <div className="text-yellow-400 text-5xl animate-bounce">
                                    📦
                                </div>
                            </div>
                        )}
                    </div>
                )}
                {d1_left && (
                    <div
                        className="absolute bg-gray-600 border-r border-gray-500"
                        style={{
                            width: "25%",
                            height: "65%",
                            top: "17.5%",
                            left: "0%",
                        }}
                    >
                        <div className="absolute inset-0 opacity-50 bg-gradient-to-r from-gray-900 to-transparent" />
                        {/* 壁のテクスチャ */}
                        <div className="absolute inset-0 grid grid-cols-3 grid-rows-5 gap-1 p-2 opacity-30">
                            {Array.from({ length: 15 }).map((_, i) => (
                                <div
                                    key={i}
                                    className="bg-gray-800 border border-gray-700 rounded-sm"
                                />
                            ))}
                        </div>
                    </div>
                )}
                {d1_right && (
                    <div
                        className="absolute bg-gray-600 border-l border-gray-500"
                        style={{
                            width: "25%",
                            height: "65%",
                            top: "17.5%",
                            right: "0%",
                        }}
                    >
                        <div className="absolute inset-0 opacity-50 bg-gradient-to-l from-gray-900 to-transparent" />
                        {/* 壁のテクスチャ */}
                        <div className="absolute inset-0 grid grid-cols-3 grid-rows-5 gap-1 p-2 opacity-30">
                            {Array.from({ length: 15 }).map((_, i) => (
                                <div
                                    key={i}
                                    className="bg-gray-800 border border-gray-700 rounded-sm"
                                />
                            ))}
                        </div>
                    </div>
                )}

                {/* 前面の壁（目の前） - 色を濃く、テクスチャを明確に */}
                {d1_wall && (
                    <div
                        className="absolute bg-gray-800"
                        style={{
                            width: "50%",
                            height: "65%",
                            top: "17.5%",
                            left: "25%",
                        }}
                    >
                        {/* 壁のテクスチャを強化 */}
                        <div className="absolute inset-0 grid grid-cols-5 grid-rows-5 gap-2 p-4">
                            {Array.from({ length: 25 }).map((_, i) => (
                                <div
                                    key={i}
                                    className="bg-gray-900 border-2 border-gray-700 rounded shadow-inner"
                                />
                            ))}
                        </div>
                        {/* 壁の影 */}
                        <div className="absolute inset-0 bg-gradient-to-b from-transparent via-transparent to-black opacity-30" />
                    </div>
                )}

                {/* 床と天井のグリッドライン */}
                <svg
                    className="absolute inset-0 w-full h-full pointer-events-none"
                    style={{ opacity: 0.3 }}
                >
                    {/* 床のグリッド */}
                    <line
                        x1="25%"
                        y1="82.5%"
                        x2="50%"
                        y2="100%"
                        stroke="#555"
                        strokeWidth="1"
                    />
                    <line
                        x1="75%"
                        y1="82.5%"
                        x2="50%"
                        y2="100%"
                        stroke="#555"
                        strokeWidth="1"
                    />
                    {/* 天井のグリッド */}
                    <line
                        x1="25%"
                        y1="17.5%"
                        x2="50%"
                        y2="0%"
                        stroke="#555"
                        strokeWidth="1"
                    />
                    <line
                        x1="75%"
                        y1="17.5%"
                        x2="50%"
                        y2="0%"
                        stroke="#555"
                        strokeWidth="1"
                    />
                </svg>

                {/* 足元の階段表示 */}
                {currentTile === 2 && (
                    <div className="absolute bottom-4 left-1/2 transform -translate-x-1/2 text-green-400 text-xs font-bold bg-black bg-opacity-50 px-3 py-1 rounded animate-pulse">
                        足元に上り階段があります
                    </div>
                )}
                {currentTile === 3 && (
                    <div className="absolute bottom-4 left-1/2 transform -translate-x-1/2 text-blue-400 text-xs font-bold bg-black bg-opacity-50 px-3 py-1 rounded animate-pulse">
                        足元に下り階段があります
                    </div>
                )}

                {/* 壁の警告テキスト */}
                {d1_wall && (
                    <div className="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 text-red-400 text-xl font-bold bg-black bg-opacity-70 px-6 py-3 rounded-lg border-2 border-red-500">
                        前方は壁です
                    </div>
                )}

                {/* 向き表示 */}
                <div className="absolute top-4 left-1/2 transform -translate-x-1/2 text-white text-sm font-bold bg-black bg-opacity-50 px-3 py-1 rounded">
                    {direction === "north" && "北"}
                    {direction === "south" && "南"}
                    {direction === "east" && "東"}
                    {direction === "west" && "西"}
                </div>
            </div>
        );
    };

    // ミニマップ（fog of war対応）
    const MiniMap = () => {
        const { position_x, position_y } = exploration;
        const viewRadius = 3; // 全体表示範囲
        const visibilityRadius = 2; // 視界範囲（fog of war）

        return (
            <div className="bg-gray-900 p-2 rounded border border-gray-700">
                <div className="text-xs text-gray-400 mb-1 text-center">
                    ミニマップ
                </div>
                <div
                    className="grid gap-0.5 bg-gray-800 p-1"
                    style={{
                        gridTemplateColumns: `repeat(${viewRadius * 2 + 1}, minmax(0, 1fr))`,
                    }}
                >
                    {Array.from({ length: viewRadius * 2 + 1 }).map((_, dy) =>
                        Array.from({ length: viewRadius * 2 + 1 }).map(
                            (_, dx) => {
                                const x = position_x + dx - viewRadius;
                                const y = position_y + dy - viewRadius;

                                const distance = getDistance(
                                    position_x,
                                    position_y,
                                    x,
                                    y,
                                );
                                const isInVisibility =
                                    distance <= visibilityRadius;

                                let color = "bg-gray-900";
                                let opacity = "opacity-100";

                                if (x === position_x && y === position_y) {
                                    color = "bg-red-500";
                                } else if (
                                    x >= 0 &&
                                    x < dungeon.width &&
                                    y >= 0 &&
                                    y < dungeon.height &&
                                    isExplored(x, y)
                                ) {
                                    const tile = map.map_data.tiles[y][x];

                                    // 視界外は薄く表示
                                    if (!isInVisibility) {
                                        opacity = "opacity-30";
                                    }

                                    // 階段を特別な色で表示
                                    if (tile === 2) {
                                        color = "bg-green-500"; // 上り階段
                                    } else if (tile === 3) {
                                        color = "bg-blue-500"; // 下り階段
                                    } else if (tile === 0) {
                                        color = "bg-gray-700"; // 壁
                                    } else {
                                        color = "bg-gray-300"; // 床
                                    }

                                    // 敵は隣接マスのみ表示
                                    if (
                                        isInVisibility &&
                                        distance <= 1 &&
                                        hasEnemy(x, y)
                                    ) {
                                        color = "bg-red-700";
                                        opacity = "opacity-100";
                                    }

                                    // 宝箱は視界内のみ表示
                                    if (
                                        isInVisibility &&
                                        hasTreasure(x, y)
                                    ) {
                                        color = "bg-yellow-500";
                                        opacity = "opacity-100";
                                    }
                                }

                                return (
                                    <div
                                        key={`${dx}-${dy}`}
                                        className={`${color} ${opacity} aspect-square border border-gray-800 transition-opacity`}
                                        style={{
                                            width: "100%",
                                            minWidth: "12px",
                                            minHeight: "12px",
                                        }}
                                    />
                                );
                            },
                        ),
                    )}
                </div>
                <div className="text-xs text-gray-500 mt-1 text-center">
                    視界: {visibilityRadius}マス
                </div>
            </div>
        );
    };

    // 宝箱モーダル
    const TreasureModal = () => {
        if (!showTreasureModal) return null;

        return (
            <div className="fixed inset-0 bg-black bg-opacity-75 flex items-center justify-center z-50">
                <div className="bg-gray-800 rounded-lg p-8 max-w-md w-full mx-4 border-4 border-yellow-500 shadow-2xl">
                    <div className="text-center">
                        {/* 宝箱アイコン */}
                        <div className="text-8xl mb-4 animate-bounce">📦</div>

                        {/* タイトル */}
                        <h2 className="text-2xl font-bold text-yellow-400 mb-4">
                            宝箱を開けた！
                        </h2>

                        {/* メッセージ */}
                        <div className="text-white text-lg mb-6 bg-gray-900 p-4 rounded">
                            {treasureMessage
                                .replace("宝箱を開けた！ ", "")
                                .replace("を手に入れた！", "")}
                            <div className="mt-2 text-green-400 font-bold">
                                を手に入れた！
                            </div>
                        </div>

                        {/* OKボタン */}
                        <button
                            onClick={() => setShowTreasureModal(false)}
                            className="bg-yellow-600 hover:bg-yellow-700 text-white font-bold py-3 px-8 rounded-lg text-xl transition transform hover:scale-105"
                        >
                            OK
                        </button>
                    </div>
                </div>
            </div>
        );
    };

    // 現在位置に宝箱があるか
    const hasTreasureHere = map.map_data.treasures.some(
        (treasure) =>
            treasure[0] === exploration.position_x &&
            treasure[1] === exploration.position_y,
    );

    return (
        <AuthenticatedLayout
            header={
                <div className="flex justify-between items-center">
                    <h2 className="text-xl font-semibold leading-tight text-gray-800 dark:text-gray-200">
                        {dungeon.name} - 第{exploration.current_floor}層
                    </h2>
                    <div className="text-sm text-gray-600 dark:text-gray-400">
                        HP: {character.hp}/{character.max_hp} | MP:{" "}
                        {character.mp}/{character.max_mp}
                    </div>
                </div>
            }
        >
            <Head title={`${dungeon.name} - 探索中`} />

            {/* 宝箱モーダル */}
            <TreasureModal />

            <div className="h-[calc(100vh-64px)] flex flex-col overflow-hidden">
                {/* エラーメッセージのみ表示（成功メッセージはモーダルで表示） */}
                {flash?.error && (
                    <div className="flex-shrink-0 px-4 pt-4">
                        <div className="bg-red-100 border border-red-400 text-red-700 px-4 py-2 rounded dark:bg-red-900 dark:border-red-700 dark:text-red-200">
                            {flash.error}
                        </div>
                    </div>
                )}

                {/* メインコンテンツ */}
                <div className="flex-1 grid grid-cols-1 lg:grid-cols-4 gap-4 p-4 overflow-hidden">
                    {/* 一人称視点ビュー（メイン） */}
                    <div className="lg:col-span-3 bg-gray-800 rounded-lg overflow-hidden shadow-lg border border-gray-700">
                        <FirstPersonView />
                    </div>

                    {/* サイドパネル */}
                    <div className="space-y-4 flex flex-col overflow-y-auto">
                        {/* ステータス */}
                        <div className="bg-gray-800 rounded-lg p-4 shadow-lg border border-gray-700 flex-shrink-0">
                            <h3 className="text-sm font-bold mb-2 text-gray-100">
                                ステータス
                            </h3>
                            <div className="space-y-1 text-xs text-gray-300">
                                <div>階層: 第{exploration.current_floor}層</div>
                                <div>
                                    座標: ({exploration.position_x},{" "}
                                    {exploration.position_y})
                                </div>
                                <div>
                                    向き:{" "}
                                    {exploration.direction === "north" && "北"}
                                    {exploration.direction === "south" && "南"}
                                    {exploration.direction === "east" && "東"}
                                    {exploration.direction === "west" && "西"}
                                </div>
                                <div className="pt-2 border-t border-gray-700">
                                    敵: {map.map_data.enemies.length}
                                </div>
                                <div>宝箱: {map.map_data.treasures.length}</div>
                            </div>
                        </div>

                        {/* 移動コントロール */}
                        <div className="bg-gray-800 rounded-lg p-4 shadow-lg border border-gray-700 flex-shrink-0">
                            <h3 className="text-sm font-bold mb-3 text-gray-100">
                                移動
                            </h3>
                            <div className="space-y-2">
                                <button
                                    onClick={() => handleMove("forward")}
                                    className="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 rounded transition"
                                >
                                    ⬆ 前進 (W/↑)
                                </button>
                                <div className="grid grid-cols-2 gap-2">
                                    <button
                                        onClick={() => handleRotate("left")}
                                        className="bg-green-600 hover:bg-green-700 text-white font-bold py-2 rounded transition"
                                    >
                                        ↶ 左 (A/←)
                                    </button>
                                    <button
                                        onClick={() => handleRotate("right")}
                                        className="bg-green-600 hover:bg-green-700 text-white font-bold py-2 rounded transition"
                                    >
                                        ↷ 右 (D/→)
                                    </button>
                                </div>
                                <button
                                    onClick={() => handleMove("backward")}
                                    className="w-full bg-purple-600 hover:bg-purple-700 text-white font-bold py-2 rounded transition"
                                >
                                    ⬇ 後退 (S/↓)
                                </button>
                            </div>
                        </div>

                        {/* アクション */}
                        <div className="bg-gray-800 rounded-lg p-4 shadow-lg border border-gray-700 flex-shrink-0">
                            <h3 className="text-sm font-bold mb-3 text-gray-100">
                                アクション
                            </h3>
                            <div className="space-y-2">
                                {currentTile === 2 && (
                                    <button
                                        onClick={() => handleStair("up")}
                                        className="w-full bg-green-600 hover:bg-green-700 text-white font-bold py-3 rounded transition border-2 border-green-400 animate-pulse"
                                    >
                                        ▲ 上の階へ
                                    </button>
                                )}
                                {currentTile === 3 && (
                                    <button
                                        onClick={() => handleStair("down")}
                                        className="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 rounded transition border-2 border-blue-400 animate-pulse"
                                    >
                                        ▼ 下の階へ
                                    </button>
                                )}
                                {hasTreasureHere && (
                                    <button
                                        onClick={handleTreasure}
                                        className="w-full bg-yellow-600 hover:bg-yellow-700 text-white font-bold py-3 rounded transition border-2 border-yellow-400 animate-bounce"
                                    >
                                        📦 宝箱を開ける
                                    </button>
                                )}
                            </div>
                        </div>

                        {/* ミニマップ */}
                        <div className="flex-shrink-0">
                            <MiniMap />
                        </div>

                        {/* 戻るボタン */}
                        <a
                            href={route("dungeon.index")}
                            className="block w-full text-center bg-gray-600 hover:bg-gray-700 text-white font-bold py-2 rounded transition flex-shrink-0"
                        >
                            ダンジョン一覧に戻る
                        </a>
                    </div>
                </div>
            </div>
        </AuthenticatedLayout>
    );
}
