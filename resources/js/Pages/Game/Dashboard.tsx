import AuthenticatedLayout from "@/Layouts/AuthenticatedLayout";
import { Head, router } from "@inertiajs/react";
import { useState, useEffect } from "react";

interface Resource {
    food: number;
    wood: number;
    gold: number;
    stone: number;
    food_production: number;
    wood_production: number;
    gold_production: number;
    stone_production: number;
}

interface Territory {
    id: number;
    name: string;
    level: number;
    is_capital: boolean;
    resource: Resource;
}

interface Character {
    id: number;
    name: string;
    class: string;
    level: number;
    experience: number;
    hp: number;
    max_hp: number;
    mp: number;
    max_mp: number;
    attack: number;
    magic_attack: number;
    defense: number;
    speed: number;
    territories: Territory[];
}

interface TotalStats {
    hp: number;
    max_hp: number;
    mp: number;
    max_mp: number;
    attack: number;
    magic_attack: number;
    defense: number;
    speed: number;
}

interface Props {
    character: Character;
    currentTerritory: Territory;
    gameTurn: {
        current: number;
        nextTurnAt: string;
    };
    totalProduction: {
        food: number;
        wood: number;
        gold: number;
        stone: number;
    };
    totalStats: TotalStats;
}

const classNames: Record<string, string> = {
    warrior: "戦士",
    mage: "魔法使い",
    merchant: "商人",
    thief: "盗賊",
};

export default function Dashboard({
    character,
    currentTerritory,
    gameTurn,
    totalProduction,
    totalStats,
}: Props) {
    const territory = currentTerritory;
    const resource = territory?.resource;

    // カウントダウンタイマー
    const [timeUntilNextTurn, setTimeUntilNextTurn] = useState("");

    useEffect(() => {
        const updateCountdown = () => {
            const now = new Date().getTime();
            const nextTurn = new Date(gameTurn.nextTurnAt).getTime();
            const distance = nextTurn - now;

            if (distance < 0) {
                setTimeUntilNextTurn("ターン処理中...");
                // 自動リロード
                setTimeout(() => {
                    window.location.reload();
                }, 3000);
                return;
            }

            const minutes = Math.floor(
                (distance % (1000 * 60 * 60)) / (1000 * 60),
            );
            const seconds = Math.floor((distance % (1000 * 60)) / 1000);

            setTimeUntilNextTurn(`${minutes}分 ${seconds}秒`);
        };

        updateCountdown();
        const interval = setInterval(updateCountdown, 1000);

        return () => clearInterval(interval);
    }, [gameTurn.nextTurnAt]);

    return (
        <AuthenticatedLayout
            header={
                <div className="flex justify-between items-center">
                    <h2 className="text-xl font-semibold leading-tight text-gray-800 dark:text-gray-200">
                        エルタニア大陸
                    </h2>
                    <div className="text-sm text-gray-600 dark:text-gray-400">
                        <span className="mr-4">ターン: {gameTurn.current}</span>
                        <span>次のターンまで: {timeUntilNextTurn}</span>
                    </div>
                </div>
            }
        >
            <Head title="ゲーム" />

            <div className="py-12">
                <div className="mx-auto max-w-7xl sm:px-6 lg:px-8">
                    <div className="grid grid-cols-1 md:grid-cols-3 gap-6">
                        {/* キャラクター情報 */}
                        <div className="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                            <div className="p-6">
                                <h3 className="text-lg font-bold mb-4 text-gray-900 dark:text-gray-100">
                                    キャラクター情報
                                </h3>
                                <div className="space-y-3">
                                    <div>
                                        <p className="text-sm text-gray-600 dark:text-gray-400">
                                            名前
                                        </p>
                                        <p className="font-semibold text-gray-900 dark:text-gray-100">
                                            {character.name}
                                        </p>
                                    </div>
                                    <div>
                                        <p className="text-sm text-gray-600 dark:text-gray-400">
                                            職業
                                        </p>
                                        <p className="font-semibold text-gray-900 dark:text-gray-100">
                                            {classNames[character.class]}
                                        </p>
                                    </div>
                                    <div>
                                        <p className="text-sm text-gray-600 dark:text-gray-400">
                                            レベル
                                        </p>
                                        <p className="font-semibold text-gray-900 dark:text-gray-100">
                                            Lv.{character.level}
                                        </p>
                                    </div>
                                    <div>
                                        <p className="text-sm text-gray-600 dark:text-gray-400">
                                            HP
                                        </p>
                                        <div className="flex items-center gap-2">
                                            <div className="flex-1 bg-gray-200 dark:bg-gray-700 rounded-full h-4">
                                                <div
                                                    className="bg-red-500 h-4 rounded-full"
                                                    style={{
                                                        width: `${(character.hp / character.max_hp) * 100}%`,
                                                    }}
                                                />
                                            </div>
                                            <span className="text-sm font-semibold text-gray-900 dark:text-gray-100">
                                                {character.hp}/
                                                {character.max_hp}
                                            </span>
                                        </div>
                                    </div>
                                    <div>
                                        <p className="text-sm text-gray-600 dark:text-gray-400">
                                            MP
                                        </p>
                                        <div className="flex items-center gap-2">
                                            <div className="flex-1 bg-gray-200 dark:bg-gray-700 rounded-full h-4">
                                                <div
                                                    className="bg-blue-500 h-4 rounded-full"
                                                    style={{
                                                        width: `${(character.mp / character.max_mp) * 100}%`,
                                                    }}
                                                />
                                            </div>
                                            <span className="text-sm font-semibold text-gray-900 dark:text-gray-100">
                                                {character.mp}/
                                                {character.max_mp}
                                            </span>
                                        </div>
                                    </div>
                                    <div className="grid grid-cols-2 gap-2 pt-2">
                                        <div>
                                            <p className="text-xs text-gray-600 dark:text-gray-400">
                                                攻撃力
                                            </p>
                                            <p className="font-semibold text-gray-900 dark:text-gray-100">
                                                {totalStats.attack}
                                                {totalStats.attack >
                                                    character.attack && (
                                                    <span className="ml-1 text-xs text-green-600 dark:text-green-400">
                                                        (+
                                                        {totalStats.attack -
                                                            character.attack}
                                                        )
                                                    </span>
                                                )}
                                            </p>
                                        </div>
                                        <div>
                                            <p className="text-xs text-gray-600 dark:text-gray-400">
                                                魔法攻撃
                                            </p>
                                            <p className="font-semibold text-gray-900 dark:text-gray-100">
                                                {totalStats.magic_attack}
                                                {totalStats.magic_attack >
                                                    character.magic_attack && (
                                                    <span className="ml-1 text-xs text-green-600 dark:text-green-400">
                                                        (+
                                                        {totalStats.magic_attack -
                                                            character.magic_attack}
                                                        )
                                                    </span>
                                                )}
                                            </p>
                                        </div>
                                        <div>
                                            <p className="text-xs text-gray-600 dark:text-gray-400">
                                                防御力
                                            </p>
                                            <p className="font-semibold text-gray-900 dark:text-gray-100">
                                                {totalStats.defense}
                                                {totalStats.defense >
                                                    character.defense && (
                                                    <span className="ml-1 text-xs text-green-600 dark:text-green-400">
                                                        (+
                                                        {totalStats.defense -
                                                            character.defense}
                                                        )
                                                    </span>
                                                )}
                                            </p>
                                        </div>
                                        <div>
                                            <p className="text-xs text-gray-600 dark:text-gray-400">
                                                素早さ
                                            </p>
                                            <p className="font-semibold text-gray-900 dark:text-gray-100">
                                                {totalStats.speed}
                                                {totalStats.speed >
                                                    character.speed && (
                                                    <span className="ml-1 text-xs text-green-600 dark:text-green-400">
                                                        (+
                                                        {totalStats.speed -
                                                            character.speed}
                                                        )
                                                    </span>
                                                )}
                                            </p>
                                        </div>
                                    </div>
                                    <div className="mt-4">
                                        <a
                                            href={route("equipment.index")}
                                            className="w-full bg-purple-600 hover:bg-purple-700 text-white font-bold py-2 px-4 rounded-lg transition text-center block"
                                        >
                                            装備管理
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {/* 領地情報 */}
                        <div className="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                            <div className="p-6">
                                <h3 className="text-lg font-bold mb-4 text-gray-900 dark:text-gray-100">
                                    領地情報
                                </h3>
                                {territory && (
                                    <div className="space-y-3">
                                        <div>
                                            <p className="text-sm text-gray-600 dark:text-gray-400">
                                                現在の領地
                                            </p>
                                            <div className="flex items-center gap-2">
                                                <p className="font-semibold text-gray-900 dark:text-gray-100">
                                                    {territory.name}
                                                </p>
                                                {territory.is_capital && (
                                                    <span className="text-xs px-2 py-1 bg-purple-100 dark:bg-purple-900/30 text-purple-800 dark:text-purple-200 rounded">
                                                        本拠地
                                                    </span>
                                                )}
                                            </div>
                                        </div>
                                        <div>
                                            <p className="text-sm text-gray-600 dark:text-gray-400">
                                                レベル
                                            </p>
                                            <p className="font-semibold text-gray-900 dark:text-gray-100">
                                                Lv.{territory.level}
                                            </p>
                                        </div>

                                        {/* 領地一覧 */}
                                        {character.territories.length > 1 && (
                                            <div>
                                                <p className="text-sm text-gray-600 dark:text-gray-400 mb-2">
                                                    保有領地一覧 (
                                                    {
                                                        character.territories
                                                            .length
                                                    }
                                                    )
                                                </p>
                                                <div className="space-y-2">
                                                    {character.territories.map(
                                                        (t) => (
                                                            <button
                                                                key={t.id}
                                                                onClick={() =>
                                                                    router.post(
                                                                        route(
                                                                            "territory.switch",
                                                                        ),
                                                                        {
                                                                            territory_id:
                                                                                t.id,
                                                                        },
                                                                    )
                                                                }
                                                                className={`w-full text-left px-3 py-2 rounded transition ${
                                                                    t.id ===
                                                                    territory.id
                                                                        ? "bg-blue-100 dark:bg-blue-900/30 text-blue-900 dark:text-blue-100 font-semibold"
                                                                        : "bg-gray-50 dark:bg-gray-700/50 hover:bg-gray-100 dark:hover:bg-gray-700 text-gray-700 dark:text-gray-300"
                                                                }`}
                                                            >
                                                                <div className="flex items-center justify-between">
                                                                    <div className="flex items-center gap-2">
                                                                        <span className="text-sm">
                                                                            {
                                                                                t.name
                                                                            }
                                                                        </span>
                                                                        {t.is_capital && (
                                                                            <span className="text-xs px-1 py-0.5 bg-purple-100 dark:bg-purple-900/30 text-purple-800 dark:text-purple-200 rounded">
                                                                                本拠地
                                                                            </span>
                                                                        )}
                                                                    </div>
                                                                    <span className="text-xs text-gray-500 dark:text-gray-400">
                                                                        Lv.
                                                                        {
                                                                            t.level
                                                                        }
                                                                    </span>
                                                                </div>
                                                            </button>
                                                        ),
                                                    )}
                                                </div>
                                            </div>
                                        )}
                                    </div>
                                )}
                            </div>
                        </div>
                        <div className="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                            <div className="p-6">
                                <h3 className="text-lg font-bold mb-4 text-gray-900 dark:text-gray-100">
                                    資源
                                </h3>
                                {resource && (
                                    <div className="space-y-3">
                                        <div className="flex justify-between items-center">
                                            <span className="text-gray-900 dark:text-gray-100">
                                                🌾 食糧
                                            </span>
                                            <div className="text-right">
                                                <p className="font-semibold text-gray-900 dark:text-gray-100">
                                                    {resource.food}
                                                </p>
                                                <p className="text-xs text-green-600 dark:text-green-400">
                                                    +{totalProduction.food}
                                                    /ターン
                                                </p>
                                            </div>
                                        </div>
                                        <div className="flex justify-between items-center">
                                            <span className="text-gray-900 dark:text-gray-100">
                                                🪵 木材
                                            </span>
                                            <div className="text-right">
                                                <p className="font-semibold text-gray-900 dark:text-gray-100">
                                                    {resource.wood}
                                                </p>
                                                <p className="text-xs text-green-600 dark:text-green-400">
                                                    +{totalProduction.wood}
                                                    /ターン
                                                </p>
                                            </div>
                                        </div>
                                        <div className="flex justify-between items-center">
                                            <span className="text-gray-900 dark:text-gray-100">
                                                💰 金
                                            </span>
                                            <div className="text-right">
                                                <p className="font-semibold text-gray-900 dark:text-gray-100">
                                                    {resource.gold}
                                                </p>
                                                <p className="text-xs text-green-600 dark:text-green-400">
                                                    +{totalProduction.gold}
                                                    /ターン
                                                </p>
                                            </div>
                                        </div>
                                        <div className="flex justify-between items-center">
                                            <span className="text-gray-900 dark:text-gray-100">
                                                🪨 石材
                                            </span>
                                            <div className="text-right">
                                                <p className="font-semibold text-gray-900 dark:text-gray-100">
                                                    {resource.stone}
                                                </p>
                                                <p className="text-xs text-green-600 dark:text-green-400">
                                                    +{totalProduction.stone}
                                                    /ターン
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                )}
                            </div>
                        </div>
                    </div>

                    {/* アクションボタン */}
                    {/* アクションボタン */}
                    <div className="mt-6 grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4">
                        <a
                            href={route("game.battle")}
                            className="bg-blue-600 hover:bg-blue-700 text-white font-bold py-4 px-6 rounded-lg transition text-center flex items-center justify-center"
                        >
                            冒険に出る
                        </a>

                        <a
                            href={route("dungeon.index")}
                            className="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-4 px-6 rounded-lg transition text-center flex items-center justify-center"
                        >
                            ダンジョン
                        </a>

                        <a
                            href={route("game.internal")}
                            className="bg-green-600 hover:bg-green-700 text-white font-bold py-4 px-6 rounded-lg transition text-center flex items-center justify-center"
                        >
                            内政管理
                        </a>
                        <a
                            href={route("game.transfer")}
                            className="bg-yellow-600 hover:bg-yellow-700 text-white font-bold py-4 px-6 rounded-lg transition text-center flex items-center justify-center"
                        >
                            資源輸送
                        </a>
                        <button className="bg-purple-600 hover:bg-purple-700 text-white font-bold py-4 px-6 rounded-lg transition">
                            外交
                        </button>
                        <a
                            href={route("game.military")}
                            className="bg-red-600 hover:bg-red-700 text-white font-bold py-4 px-6 rounded-lg transition text-center flex items-center justify-center"
                        >
                            軍事
                        </a>
                    </div>
                </div>
            </div>
        </AuthenticatedLayout>
    );
}
