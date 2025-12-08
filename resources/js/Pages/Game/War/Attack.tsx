import AuthenticatedLayout from "@/Layouts/AuthenticatedLayout";
import { Head, router } from "@inertiajs/react";
import { useState } from "react";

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
    targetTerritory: Territory;
}

export default function Attack({ myTerritory, targetTerritory }: Props) {
    const [selectedTroops, setSelectedTroops] = useState<
        { troop_type_id: number; quantity: number }[]
    >([]);
    const [processing, setProcessing] = useState(false);

    const calculatePower = (troops: Troop[]): number => {
        return troops.reduce((total, troop) => {
            const unitPower =
                ((troop.troop_type.attack + troop.troop_type.defense) / 2) *
                troop.quantity;
            return total + unitPower;
        }, 0);
    };

    const calculateSelectedPower = (): number => {
        return selectedTroops.reduce((total, selected) => {
            const troop = myTerritory.troops.find(
                (t) => t.troop_type.id === selected.troop_type_id,
            );
            if (!troop) return total;
            const unitPower =
                ((troop.troop_type.attack + troop.troop_type.defense) / 2) *
                selected.quantity;
            return total + unitPower;
        }, 0);
    };

    const handleQuantityChange = (troopTypeId: number, value: string) => {
        const num = parseInt(value) || 0;
        const troop = myTerritory.troops.find(
            (t) => t.troop_type.id === troopTypeId,
        );
        const max = troop?.quantity || 0;
        const clamped = Math.max(0, Math.min(max, num));

        const existing = selectedTroops.find(
            (t) => t.troop_type_id === troopTypeId,
        );
        if (existing) {
            if (clamped === 0) {
                setSelectedTroops(
                    selectedTroops.filter(
                        (t) => t.troop_type_id !== troopTypeId,
                    ),
                );
            } else {
                setSelectedTroops(
                    selectedTroops.map((t) =>
                        t.troop_type_id === troopTypeId
                            ? { ...t, quantity: clamped }
                            : t,
                    ),
                );
            }
        } else if (clamped > 0) {
            setSelectedTroops([
                ...selectedTroops,
                { troop_type_id: troopTypeId, quantity: clamped },
            ]);
        }
    };

    const handleAttack = () => {
        if (selectedTroops.length === 0) {
            alert("出兵する兵士を選択してください");
            return;
        }

        setProcessing(true);
        router.post(
            route("war.store"),
            {
                attacker_territory_id: myTerritory.id,
                defender_territory_id: targetTerritory.id,
                troops: selectedTroops,
            },
            {
                onFinish: () => setProcessing(false),
            },
        );
    };

    const targetPower = calculatePower(targetTerritory.troops);
    const myPower = calculateSelectedPower();
    const defenseBonus = targetTerritory.is_capital ? 1.56 : 1.2; // 防御ボーナス 1.2倍、本拠地なら1.3倍追加
    const adjustedTargetPower = targetPower * defenseBonus;

    return (
        <AuthenticatedLayout
            header={
                <h2 className="text-xl font-semibold leading-tight text-gray-800 dark:text-gray-200">
                    攻撃準備 - {targetTerritory.name}
                </h2>
            }
        >
            <Head title="攻撃準備" />

            <div className="py-12">
                <div className="mx-auto max-w-7xl sm:px-6 lg:px-8">
                    <div className="grid grid-cols-1 lg:grid-cols-2 gap-6">
                        {/* 攻撃先の情報 */}
                        <div className="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                            <div className="p-6">
                                <h3 className="text-lg font-bold mb-4 text-gray-900 dark:text-gray-100">
                                    攻撃先の領地
                                </h3>

                                <div className="mb-4">
                                    <div className="text-xl font-bold text-gray-900 dark:text-gray-100">
                                        {targetTerritory.name}
                                    </div>
                                    {targetTerritory.character && (
                                        <div className="text-sm text-gray-600 dark:text-gray-400">
                                            所有者:{" "}
                                            {targetTerritory.character.name}
                                        </div>
                                    )}
                                    <div className="mt-2 flex gap-2">
                                        <span className="text-sm px-2 py-1 bg-blue-100 dark:bg-blue-900/30 text-blue-800 dark:text-blue-200 rounded">
                                            Lv.{targetTerritory.level}
                                        </span>
                                        {targetTerritory.is_capital && (
                                            <span className="text-sm px-2 py-1 bg-purple-100 dark:bg-purple-900/30 text-purple-800 dark:text-purple-200 rounded">
                                                本拠地 (防御+56%)
                                            </span>
                                        )}
                                    </div>
                                </div>

                                <div className="mb-4 p-4 bg-red-50 dark:bg-red-900/20 rounded">
                                    <div className="text-sm font-semibold mb-2 text-red-800 dark:text-red-200">
                                        敵の兵力 (戦力:{" "}
                                        {Math.floor(adjustedTargetPower)})
                                    </div>
                                    <div className="space-y-2">
                                        {targetTerritory.troops.map((troop) => (
                                            <div
                                                key={troop.id}
                                                className="flex justify-between text-sm text-gray-700 dark:text-gray-300"
                                            >
                                                <span>
                                                    {troop.troop_type.name}
                                                </span>
                                                <span className="font-semibold">
                                                    {troop.quantity}
                                                </span>
                                            </div>
                                        ))}
                                    </div>
                                    <div className="mt-2 text-xs text-gray-600 dark:text-gray-400">
                                        ※防御ボーナス込みの戦力
                                    </div>
                                </div>

                                <div className="p-4 bg-green-50 dark:bg-green-900/20 rounded">
                                    <div className="text-sm font-semibold mb-2 text-green-800 dark:text-green-200">
                                        獲得可能な資源(30%)
                                    </div>
                                    <div className="grid grid-cols-2 gap-2 text-sm text-gray-700 dark:text-gray-300">
                                        <div>
                                            🌾{" "}
                                            {Math.floor(
                                                targetTerritory.resource.food *
                                                    0.3,
                                            )}
                                        </div>
                                        <div>
                                            🪵{" "}
                                            {Math.floor(
                                                targetTerritory.resource.wood *
                                                    0.3,
                                            )}
                                        </div>
                                        <div>
                                            💰{" "}
                                            {Math.floor(
                                                targetTerritory.resource.gold *
                                                    0.3,
                                            )}
                                        </div>
                                        <div>
                                            🪨{" "}
                                            {Math.floor(
                                                targetTerritory.resource.stone *
                                                    0.3,
                                            )}
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {/* 自軍の兵力選択 */}
                        <div className="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                            <div className="p-6">
                                <h3 className="text-lg font-bold mb-4 text-gray-900 dark:text-gray-100">
                                    出兵する兵力
                                </h3>

                                <div className="mb-6 p-4 bg-blue-50 dark:bg-blue-900/20 rounded">
                                    <div className="text-sm font-semibold mb-2 text-blue-800 dark:text-blue-200">
                                        選択中の戦力: {Math.floor(myPower)}
                                    </div>
                                    <div className="text-xs text-gray-600 dark:text-gray-400">
                                        敵の戦力:{" "}
                                        {Math.floor(adjustedTargetPower)}
                                    </div>
                                    {myPower > adjustedTargetPower ? (
                                        <div className="mt-2 text-sm text-green-600 dark:text-green-400 font-semibold">
                                            勝利の可能性が高い
                                        </div>
                                    ) : myPower > adjustedTargetPower * 0.7 ? (
                                        <div className="mt-2 text-sm text-yellow-600 dark:text-yellow-400 font-semibold">
                                            接戦が予想される
                                        </div>
                                    ) : (
                                        <div className="mt-2 text-sm text-red-600 dark:text-red-400 font-semibold">
                                            敗北の可能性が高い
                                        </div>
                                    )}
                                </div>

                                <div className="space-y-4 mb-6">
                                    {myTerritory.troops.map((troop) => {
                                        const selected = selectedTroops.find(
                                            (t) =>
                                                t.troop_type_id ===
                                                troop.troop_type.id,
                                        );
                                        return (
                                            <div
                                                key={troop.id}
                                                className="p-3 border border-gray-200 dark:border-gray-700 rounded"
                                            >
                                                <div className="flex justify-between items-center mb-2">
                                                    <div>
                                                        <div className="font-semibold text-gray-900 dark:text-gray-100">
                                                            {
                                                                troop.troop_type
                                                                    .name
                                                            }
                                                        </div>
                                                        <div className="text-xs text-gray-600 dark:text-gray-400">
                                                            保有:{" "}
                                                            {troop.quantity} |
                                                            攻:
                                                            {
                                                                troop.troop_type
                                                                    .attack
                                                            }{" "}
                                                            防:
                                                            {
                                                                troop.troop_type
                                                                    .defense
                                                            }
                                                        </div>
                                                    </div>
                                                    <button
                                                        type="button"
                                                        onClick={() =>
                                                            handleQuantityChange(
                                                                troop.troop_type
                                                                    .id,
                                                                troop.quantity.toString(),
                                                            )
                                                        }
                                                        className="text-xs px-2 py-1 bg-blue-100 dark:bg-blue-900/30 text-blue-800 dark:text-blue-200 rounded hover:bg-blue-200 dark:hover:bg-blue-900/50 transition"
                                                    >
                                                        全選択
                                                    </button>
                                                </div>
                                                <div className="flex gap-2">
                                                    <input
                                                        type="number"
                                                        min="0"
                                                        max={troop.quantity}
                                                        value={
                                                            selected?.quantity ||
                                                            ""
                                                        }
                                                        onChange={(e) =>
                                                            handleQuantityChange(
                                                                troop.troop_type
                                                                    .id,
                                                                e.target.value,
                                                            )
                                                        }
                                                        className="flex-1 px-3 py-2 border border-gray-300 dark:border-gray-600 rounded bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100"
                                                        placeholder="出兵数を入力"
                                                    />
                                                    <button
                                                        type="button"
                                                        onClick={() =>
                                                            handleQuantityChange(
                                                                troop.troop_type
                                                                    .id,
                                                                "0",
                                                            )
                                                        }
                                                        className="px-3 py-2 bg-gray-200 dark:bg-gray-600 text-gray-700 dark:text-gray-300 rounded hover:bg-gray-300 dark:hover:bg-gray-500 transition"
                                                    >
                                                        クリア
                                                    </button>
                                                </div>
                                            </div>
                                        );
                                    })}
                                </div>

                                <div className="space-y-3">
                                    <button
                                        onClick={handleAttack}
                                        disabled={
                                            selectedTroops.length === 0 ||
                                            processing
                                        }
                                        className={`w-full py-3 px-4 rounded font-bold transition ${
                                            selectedTroops.length === 0 ||
                                            processing
                                                ? "bg-gray-300 dark:bg-gray-700 text-gray-500 cursor-not-allowed"
                                                : "bg-red-600 hover:bg-red-700 text-white"
                                        }`}
                                    >
                                        {processing
                                            ? "攻撃中..."
                                            : "攻撃開始"}
                                    </button>
                                    <a
                                        href={route("war.index")}
                                        className="block w-full py-3 px-4 bg-gray-600 hover:bg-gray-700 text-white font-bold rounded text-center transition"
                                    >
                                        戻る
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </AuthenticatedLayout>
    );
}
