import AuthenticatedLayout from "@/Layouts/AuthenticatedLayout";
import { Head } from "@inertiajs/react";

interface TroopType {
    id: number;
    name: string;
    attack: number;
    defense: number;
}

interface Troop {
    id: number;
    quantity: number;
    troop_type: TroopType;
}

interface Resource {
    food: number;
    wood: number;
    gold: number;
    stone: number;
}

interface Character {
    id: number;
    name: string;
}

interface Territory {
    id: number;
    name: string;
    level: number;
    is_capital: boolean;
    character?: Character;
    troops: Troop[];
    resource: Resource;
}

interface Props {
    myTerritory: Territory;
    neutralTerritories: Territory[];
    playerTerritories: Territory[];
}

export default function Index({
    myTerritory,
    neutralTerritories,
    playerTerritories,
}: Props) {
    const calculatePower = (troops: Troop[]): number => {
        return troops.reduce((total, troop) => {
            const unitPower =
                ((troop.troop_type.attack + troop.troop_type.defense) / 2) *
                troop.quantity;
            return total + unitPower;
        }, 0);
    };

    return (
        <AuthenticatedLayout
            header={
                <h2 className="text-xl font-semibold leading-tight text-gray-800 dark:text-gray-200">
                    戦争 - 攻撃可能な領地
                </h2>
            }
        >
            <Head title="戦争" />

            <div className="py-12">
                <div className="mx-auto max-w-7xl sm:px-6 lg:px-8">
                    {/* 中立地（蛮族地） */}
                    <div className="mb-8">
                        <h3 className="text-xl font-bold mb-4 text-gray-900 dark:text-gray-100">
                            蛮族の野営地
                        </h3>
                        <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                            {neutralTerritories.map((territory) => {
                                const power = calculatePower(territory.troops);
                                return (
                                    <div
                                        key={territory.id}
                                        className="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg"
                                    >
                                        <div className="p-4">
                                            <div className="flex justify-between items-start mb-3">
                                                <div>
                                                    <h4 className="font-bold text-gray-900 dark:text-gray-100">
                                                        {territory.name}
                                                    </h4>
                                                    <div className="text-sm text-gray-600 dark:text-gray-400">
                                                        座標: (位置未実装)
                                                    </div>
                                                </div>
                                                <div className="text-sm px-2 py-1 bg-yellow-100 dark:bg-yellow-900/30 text-yellow-800 dark:text-yellow-200 rounded">
                                                    Lv.{territory.level}
                                                </div>
                                            </div>

                                            {/* 兵力 */}
                                            <div className="mb-3 p-3 bg-gray-50 dark:bg-gray-700/50 rounded">
                                                <div className="text-sm font-semibold mb-2 text-gray-700 dark:text-gray-300">
                                                    兵力 (戦力:{" "}
                                                    {Math.floor(power)})
                                                </div>
                                                <div className="space-y-1 text-xs text-gray-600 dark:text-gray-400">
                                                    {territory.troops.map(
                                                        (troop) => (
                                                            <div
                                                                key={troop.id}
                                                            >
                                                                {
                                                                    troop
                                                                        .troop_type
                                                                        .name
                                                                }
                                                                : {troop.quantity}
                                                            </div>
                                                        ),
                                                    )}
                                                </div>
                                            </div>

                                            {/* 資源 */}
                                            <div className="mb-3 p-3 bg-green-50 dark:bg-green-900/20 rounded">
                                                <div className="text-sm font-semibold mb-2 text-green-800 dark:text-green-200">
                                                    獲得可能な資源
                                                </div>
                                                <div className="grid grid-cols-2 gap-1 text-xs text-gray-600 dark:text-gray-400">
                                                    <div>
                                                        🌾{" "}
                                                        {territory.resource.food}
                                                    </div>
                                                    <div>
                                                        🪵{" "}
                                                        {territory.resource.wood}
                                                    </div>
                                                    <div>
                                                        💰{" "}
                                                        {territory.resource.gold}
                                                    </div>
                                                    <div>
                                                        🪨{" "}
                                                        {
                                                            territory.resource
                                                                .stone
                                                        }
                                                    </div>
                                                </div>
                                            </div>

                                            <a
                                                href={route("war.create", {
                                                    territory: territory.id,
                                                })}
                                                className="block w-full py-2 px-4 bg-red-600 hover:bg-red-700 text-white font-bold rounded text-center transition"
                                            >
                                                攻撃
                                            </a>
                                        </div>
                                    </div>
                                );
                            })}
                        </div>
                    </div>

                    {/* 他プレイヤーの領地 */}
                    {playerTerritories.length > 0 && (
                        <div>
                            <h3 className="text-xl font-bold mb-4 text-gray-900 dark:text-gray-100">
                                他プレイヤーの領地
                            </h3>
                            <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                                {playerTerritories.map((territory) => {
                                    const power = calculatePower(
                                        territory.troops,
                                    );
                                    return (
                                        <div
                                            key={territory.id}
                                            className="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg"
                                        >
                                            <div className="p-4">
                                                <div className="flex justify-between items-start mb-3">
                                                    <div>
                                                        <h4 className="font-bold text-gray-900 dark:text-gray-100">
                                                            {territory.name}
                                                        </h4>
                                                        <div className="text-sm text-gray-600 dark:text-gray-400">
                                                            所有者:{" "}
                                                            {
                                                                territory
                                                                    .character
                                                                    ?.name
                                                            }
                                                        </div>
                                                    </div>
                                                    <div className="flex flex-col gap-1">
                                                        <div className="text-sm px-2 py-1 bg-blue-100 dark:bg-blue-900/30 text-blue-800 dark:text-blue-200 rounded text-center">
                                                            Lv.{territory.level}
                                                        </div>
                                                        {territory.is_capital && (
                                                            <div className="text-xs px-2 py-1 bg-purple-100 dark:bg-purple-900/30 text-purple-800 dark:text-purple-200 rounded text-center">
                                                                本拠地
                                                            </div>
                                                        )}
                                                    </div>
                                                </div>

                                                {/* 兵力 */}
                                                <div className="mb-3 p-3 bg-gray-50 dark:bg-gray-700/50 rounded">
                                                    <div className="text-sm font-semibold mb-2 text-gray-700 dark:text-gray-300">
                                                        兵力 (戦力:{" "}
                                                        {Math.floor(power)})
                                                    </div>
                                                    <div className="space-y-1 text-xs text-gray-600 dark:text-gray-400">
                                                        {territory.troops.map(
                                                            (troop) => (
                                                                <div
                                                                    key={
                                                                        troop.id
                                                                    }
                                                                >
                                                                    {
                                                                        troop
                                                                            .troop_type
                                                                            .name
                                                                    }
                                                                    :{" "}
                                                                    {
                                                                        troop.quantity
                                                                    }
                                                                </div>
                                                            ),
                                                        )}
                                                    </div>
                                                </div>

                                                {territory.is_capital ? (
                                                    <div className="text-center py-2 text-sm text-gray-500 dark:text-gray-400">
                                                        本拠地は攻撃できません
                                                    </div>
                                                ) : (
                                                    <a
                                                        href={route(
                                                            "war.create",
                                                            {
                                                                territory:
                                                                    territory.id,
                                                            },
                                                        )}
                                                        className="block w-full py-2 px-4 bg-red-600 hover:bg-red-700 text-white font-bold rounded text-center transition"
                                                    >
                                                        攻撃
                                                    </a>
                                                )}
                                            </div>
                                        </div>
                                    );
                                })}
                            </div>
                        </div>
                    )}
                </div>
            </div>
        </AuthenticatedLayout>
    );
}
