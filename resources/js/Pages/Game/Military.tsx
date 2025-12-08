import AuthenticatedLayout from "@/Layouts/AuthenticatedLayout";
import { Head, router } from "@inertiajs/react";
import { useState } from "react";

interface TroopType {
    id: number;
    key: string;
    name: string;
    description: string;
    food_cost: number;
    wood_cost: number;
    gold_cost: number;
    stone_cost: number;
    training_turns: number;
    attack: number;
    defense: number;
    speed: number;
}

interface Troop {
    id: number;
    quantity: number;
    troop_type: TroopType;
}

interface TrainingQueue {
    id: number;
    quantity: number;
    turns_remaining: number;
    troop_type: TroopType;
}

interface Resource {
    food: number;
    wood: number;
    gold: number;
    stone: number;
}

interface FacilityType {
    id: number;
    key: string;
    name: string;
}

interface Facility {
    id: number;
    level: number;
    facility_type: FacilityType;
}

interface Territory {
    id: number;
    name: string;
    level: number;
    troops: Troop[];
    training_queues: TrainingQueue[];
    resource: Resource;
    facilities: Facility[];
}

interface Props {
    territory: Territory;
    troopTypes: TroopType[];
}

export default function Military({ territory, troopTypes }: Props) {
    const [processing, setProcessing] = useState(false);
    const [quantities, setQuantities] = useState<{ [key: number]: number }>(
        {},
    );

    const hasBarracks = territory.facilities.some(
        (f) => f.facility_type.key === "barracks",
    );

    const trainTroops = (troopTypeId: number) => {
        const quantity = quantities[troopTypeId] || 1;
        setProcessing(true);
        router.post(
            route("troop.train"),
            {
                territory_id: territory.id,
                troop_type_id: troopTypeId,
                quantity: quantity,
            },
            {
                onFinish: () => setProcessing(false),
            },
        );
    };

    const getTotalCost = (troopType: TroopType, quantity: number) => {
        return {
            food: troopType.food_cost * quantity,
            wood: troopType.wood_cost * quantity,
            gold: troopType.gold_cost * quantity,
            stone: troopType.stone_cost * quantity,
        };
    };

    const canTrain = (troopType: TroopType, quantity: number): boolean => {
        if (!hasBarracks) return false;

        const cost = getTotalCost(troopType, quantity);
        return (
            territory.resource.food >= cost.food &&
            territory.resource.wood >= cost.wood &&
            territory.resource.gold >= cost.gold &&
            territory.resource.stone >= cost.stone
        );
    };

    const getTroopQuantity = (troopTypeId: number): number => {
        const troop = territory.troops.find(
            (t) => t.troop_type.id === troopTypeId,
        );
        return troop?.quantity || 0;
    };

    const handleQuantityChange = (troopTypeId: number, value: string) => {
        const num = parseInt(value) || 1;
        const clamped = Math.max(1, Math.min(100, num));
        setQuantities({ ...quantities, [troopTypeId]: clamped });
    };

    return (
        <AuthenticatedLayout
            header={
                <h2 className="text-xl font-semibold leading-tight text-gray-800 dark:text-gray-200">
                    軍事管理 - {territory.name}
                </h2>
            }
        >
            <Head title="軍事管理" />

            <div className="py-12">
                <div className="mx-auto max-w-7xl sm:px-6 lg:px-8">
                    {/* 資源表示 */}
                    <div className="mb-6 bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                        <div className="p-6">
                            <h3 className="text-lg font-bold mb-4 text-gray-900 dark:text-gray-100">
                                保有資源
                            </h3>
                            <div className="grid grid-cols-2 sm:grid-cols-4 gap-4">
                                <div className="text-center">
                                    <div className="text-2xl mb-2">🌾</div>
                                    <div className="text-sm text-gray-600 dark:text-gray-400">
                                        食糧
                                    </div>
                                    <div className="text-xl font-bold text-gray-900 dark:text-gray-100">
                                        {territory.resource.food}
                                    </div>
                                </div>
                                <div className="text-center">
                                    <div className="text-2xl mb-2">🪵</div>
                                    <div className="text-sm text-gray-600 dark:text-gray-400">
                                        木材
                                    </div>
                                    <div className="text-xl font-bold text-gray-900 dark:text-gray-100">
                                        {territory.resource.wood}
                                    </div>
                                </div>
                                <div className="text-center">
                                    <div className="text-2xl mb-2">💰</div>
                                    <div className="text-sm text-gray-600 dark:text-gray-400">
                                        金
                                    </div>
                                    <div className="text-xl font-bold text-gray-900 dark:text-gray-100">
                                        {territory.resource.gold}
                                    </div>
                                </div>
                                <div className="text-center">
                                    <div className="text-2xl mb-2">🪨</div>
                                    <div className="text-sm text-gray-600 dark:text-gray-400">
                                        石材
                                    </div>
                                    <div className="text-xl font-bold text-gray-900 dark:text-gray-100">
                                        {territory.resource.stone}
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {/* 戦争ボタン */}
                    <div className="mb-6">
                        <a
                            href={route("war.index")}
                            className="block w-full md:w-auto md:inline-block py-3 px-6 bg-red-600 hover:bg-red-700 text-white font-bold rounded-lg transition text-center"
                        >
                            ⚔️ 戦争 - 他の領地を攻撃
                        </a>
                    </div>

                    {/* 保有兵士一覧 */}
                    {territory.troops.length > 0 && (
                        <div className="mb-6 bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                            <div className="p-6">
                                <h3 className="text-lg font-bold mb-4 text-gray-900 dark:text-gray-100">
                                    保有兵士
                                </h3>
                                <div className="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-4">
                                    {territory.troops.map((troop) => (
                                        <div
                                            key={troop.id}
                                            className="p-4 bg-blue-50 dark:bg-blue-900/20 rounded"
                                        >
                                            <div className="font-bold text-gray-900 dark:text-gray-100">
                                                {troop.troop_type.name}
                                            </div>
                                            <div className="text-2xl font-bold text-blue-600 dark:text-blue-400">
                                                {troop.quantity}
                                            </div>
                                            <div className="text-xs text-gray-600 dark:text-gray-400 mt-2">
                                                攻:{troop.troop_type.attack} 防:
                                                {troop.troop_type.defense} 速:
                                                {troop.troop_type.speed}
                                            </div>
                                        </div>
                                    ))}
                                </div>
                            </div>
                        </div>
                    )}

                    {/* 訓練中の兵士 */}
                    {territory.training_queues.length > 0 && (
                        <div className="mb-6 bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                            <div className="p-6">
                                <h3 className="text-lg font-bold mb-4 text-gray-900 dark:text-gray-100">
                                    訓練中
                                </h3>
                                <div className="space-y-3">
                                    {territory.training_queues.map((queue) => (
                                        <div
                                            key={queue.id}
                                            className="p-4 bg-yellow-50 dark:bg-yellow-900/20 rounded"
                                        >
                                            <div className="flex justify-between items-center">
                                                <div>
                                                    <span className="font-bold text-gray-900 dark:text-gray-100">
                                                        {queue.troop_type.name}
                                                    </span>
                                                    <span className="ml-2 text-gray-600 dark:text-gray-400">
                                                        ×{queue.quantity}
                                                    </span>
                                                </div>
                                                <div className="text-sm font-semibold text-yellow-800 dark:text-yellow-200">
                                                    残り{queue.turns_remaining}
                                                    ターン
                                                </div>
                                            </div>
                                        </div>
                                    ))}
                                </div>
                            </div>
                        </div>
                    )}

                    {/* 訓練可能な兵種一覧 */}
                    <div className="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                        <div className="p-6">
                            <h3 className="text-lg font-bold mb-4 text-gray-900 dark:text-gray-100">
                                兵士を訓練
                            </h3>

                            {!hasBarracks && (
                                <div className="mb-4 p-4 bg-red-50 dark:bg-red-900/20 rounded">
                                    <div className="text-red-800 dark:text-red-200 font-semibold">
                                        兵舎を建設してください
                                    </div>
                                    <div className="text-sm text-red-600 dark:text-red-300 mt-1">
                                        兵士を訓練するには兵舎が必要です。内政管理画面から建設できます。
                                    </div>
                                </div>
                            )}

                            <div className="grid grid-cols-1 md:grid-cols-2 gap-6">
                                {troopTypes.map((troopType) => {
                                    const quantity =
                                        quantities[troopType.id] || 1;
                                    const cost = getTotalCost(
                                        troopType,
                                        quantity,
                                    );
                                    const canAfford = canTrain(
                                        troopType,
                                        quantity,
                                    );
                                    const owned =
                                        getTroopQuantity(troopType.id);

                                    return (
                                        <div
                                            key={troopType.id}
                                            className="p-4 border border-gray-200 dark:border-gray-700 rounded-lg"
                                        >
                                            <div className="mb-3">
                                                <div className="flex justify-between items-start">
                                                    <div>
                                                        <h4 className="text-lg font-bold text-gray-900 dark:text-gray-100">
                                                            {troopType.name}
                                                        </h4>
                                                        <p className="text-sm text-gray-600 dark:text-gray-400">
                                                            {
                                                                troopType.description
                                                            }
                                                        </p>
                                                    </div>
                                                    {owned > 0 && (
                                                        <div className="text-sm text-gray-600 dark:text-gray-400">
                                                            保有: {owned}
                                                        </div>
                                                    )}
                                                </div>
                                            </div>

                                            {/* ステータス */}
                                            <div className="mb-3 p-3 bg-gray-50 dark:bg-gray-700/50 rounded">
                                                <div className="grid grid-cols-3 gap-2 text-sm">
                                                    <div>
                                                        <span className="text-gray-600 dark:text-gray-400">
                                                            攻撃:
                                                        </span>
                                                        <span className="ml-1 font-bold text-red-600 dark:text-red-400">
                                                            {troopType.attack}
                                                        </span>
                                                    </div>
                                                    <div>
                                                        <span className="text-gray-600 dark:text-gray-400">
                                                            防御:
                                                        </span>
                                                        <span className="ml-1 font-bold text-blue-600 dark:text-blue-400">
                                                            {troopType.defense}
                                                        </span>
                                                    </div>
                                                    <div>
                                                        <span className="text-gray-600 dark:text-gray-400">
                                                            速度:
                                                        </span>
                                                        <span className="ml-1 font-bold text-green-600 dark:text-green-400">
                                                            {troopType.speed}
                                                        </span>
                                                    </div>
                                                </div>
                                            </div>

                                            {/* 訓練数量入力 */}
                                            <div className="mb-3">
                                                <label className="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1">
                                                    訓練数量
                                                </label>
                                                <input
                                                    type="number"
                                                    min="1"
                                                    max="100"
                                                    value={quantity}
                                                    onChange={(e) =>
                                                        handleQuantityChange(
                                                            troopType.id,
                                                            e.target.value,
                                                        )
                                                    }
                                                    className="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100"
                                                    disabled={!hasBarracks}
                                                />
                                            </div>

                                            {/* コスト表示 */}
                                            <div className="mb-3">
                                                <div className="text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">
                                                    訓練コスト (×{quantity})
                                                </div>
                                                <div className="grid grid-cols-2 gap-2 text-xs text-gray-600 dark:text-gray-400">
                                                    <div
                                                        className={
                                                            cost.food >
                                                            territory.resource
                                                                .food
                                                                ? "text-red-500"
                                                                : ""
                                                        }
                                                    >
                                                        🌾 {cost.food}
                                                    </div>
                                                    <div
                                                        className={
                                                            cost.wood >
                                                            territory.resource
                                                                .wood
                                                                ? "text-red-500"
                                                                : ""
                                                        }
                                                    >
                                                        🪵 {cost.wood}
                                                    </div>
                                                    <div
                                                        className={
                                                            cost.gold >
                                                            territory.resource
                                                                .gold
                                                                ? "text-red-500"
                                                                : ""
                                                        }
                                                    >
                                                        💰 {cost.gold}
                                                    </div>
                                                    <div
                                                        className={
                                                            cost.stone >
                                                            territory.resource
                                                                .stone
                                                                ? "text-red-500"
                                                                : ""
                                                        }
                                                    >
                                                        🪨 {cost.stone}
                                                    </div>
                                                </div>
                                                <div className="text-xs text-gray-600 dark:text-gray-400 mt-2">
                                                    訓練時間:{" "}
                                                    {troopType.training_turns}
                                                    ターン
                                                </div>
                                            </div>

                                            {/* 訓練ボタン */}
                                            <button
                                                onClick={() =>
                                                    trainTroops(troopType.id)
                                                }
                                                disabled={
                                                    !canAfford || processing
                                                }
                                                className={`w-full py-2 px-4 rounded font-bold transition ${
                                                    canAfford
                                                        ? "bg-green-600 hover:bg-green-700 text-white"
                                                        : "bg-gray-300 dark:bg-gray-700 text-gray-500 dark:text-gray-500 cursor-not-allowed"
                                                }`}
                                            >
                                                {!hasBarracks
                                                    ? "兵舎が必要"
                                                    : "訓練開始"}
                                            </button>
                                        </div>
                                    );
                                })}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </AuthenticatedLayout>
    );
}
