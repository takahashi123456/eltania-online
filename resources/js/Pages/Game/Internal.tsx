import AuthenticatedLayout from "@/Layouts/AuthenticatedLayout";
import { Head, router } from "@inertiajs/react";
import { useState } from "react";

interface FacilityType {
    id: number;
    key: string;
    name: string;
    description: string;
    icon: string;
    base_cost_food: number;
    base_cost_wood: number;
    base_cost_gold: number;
    base_cost_stone: number;
    base_construction_turns: number;
    food_production: number;
    wood_production: number;
    gold_production: number;
    stone_production: number;
}

interface Facility {
    id: number;
    level: number;
    facility_type: FacilityType;
}

interface ConstructionQueue {
    id: number;
    turns_remaining: number;
    facility_type: FacilityType;
}

interface Resource {
    food: number;
    wood: number;
    gold: number;
    stone: number;
}

interface Territory {
    id: number;
    name: string;
    level: number;
    facilities: Facility[];
    construction_queues: ConstructionQueue[];
    resource: Resource;
}

interface Props {
    territory: Territory;
    facilityTypes: FacilityType[];
}

export default function Internal({ territory, facilityTypes }: Props) {
    const [processing, setProcessing] = useState(false);

    const buildFacility = (facilityTypeId: number) => {
        setProcessing(true);
        router.post(
            route("facility.construct"),
            {
                territory_id: territory.id,
                facility_type_id: facilityTypeId,
            },
            {
                onFinish: () => setProcessing(false),
            },
        );
    };

    const getFacilityLevel = (facilityTypeId: number): number => {
        const facility = territory.facilities.find(
            (f) => f.facility_type.id === facilityTypeId,
        );
        return facility?.level || 0;
    };

    const isBuilding = (facilityTypeId: number): boolean => {
        return territory.construction_queues.some(
            (q) => q.facility_type.id === facilityTypeId,
        );
    };

    const getBuildingTurns = (facilityTypeId: number): number => {
        const queue = territory.construction_queues.find(
            (q) => q.facility_type.id === facilityTypeId,
        );
        return queue?.turns_remaining || 0;
    };

    const getCost = (facilityType: FacilityType, level: number) => {
        const multiplier = Math.pow(1.5, level);
        return {
            food: Math.floor(facilityType.base_cost_food * multiplier),
            wood: Math.floor(facilityType.base_cost_wood * multiplier),
            gold: Math.floor(facilityType.base_cost_gold * multiplier),
            stone: Math.floor(facilityType.base_cost_stone * multiplier),
            turns: Math.floor(
                facilityType.base_construction_turns * multiplier,
            ),
        };
    };

    const canBuild = (facilityType: FacilityType): boolean => {
        const level = getFacilityLevel(facilityType.id);
        const cost = getCost(facilityType, level);

        return (
            territory.resource.food >= cost.food &&
            territory.resource.wood >= cost.wood &&
            territory.resource.gold >= cost.gold &&
            territory.resource.stone >= cost.stone &&
            !isBuilding(facilityType.id)
        );
    };

    return (
        <AuthenticatedLayout
            header={
                <h2 className="text-xl font-semibold leading-tight text-gray-800 dark:text-gray-200">
                    内政管理 - {territory.name}
                </h2>
            }
        >
            <Head title="内政管理" />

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

                    {/* 施設一覧 */}
                    <div className="grid grid-cols-1 md:grid-cols-2 gap-6">
                        {facilityTypes.map((facilityType) => {
                            const level = getFacilityLevel(facilityType.id);
                            const building = isBuilding(facilityType.id);
                            const turnsRemaining = getBuildingTurns(
                                facilityType.id,
                            );
                            const nextLevel = level + 1;
                            const cost = getCost(facilityType, level);
                            const canAfford = canBuild(facilityType);

                            return (
                                <div
                                    key={facilityType.id}
                                    className="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg"
                                >
                                    <div className="p-6">
                                        <div className="flex items-start justify-between mb-4">
                                            <div className="flex items-center gap-3">
                                                <div className="text-4xl">
                                                    {facilityType.icon}
                                                </div>
                                                <div>
                                                    <h3 className="text-lg font-bold text-gray-900 dark:text-gray-100">
                                                        {facilityType.name}
                                                        {level > 0 && (
                                                            <span className="ml-2 text-sm text-blue-600 dark:text-blue-400">
                                                                Lv.{level}
                                                            </span>
                                                        )}
                                                    </h3>
                                                    <p className="text-sm text-gray-600 dark:text-gray-400">
                                                        {
                                                            facilityType.description
                                                        }
                                                    </p>
                                                </div>
                                            </div>
                                        </div>

                                        {/* 生産量 */}
                                        {level > 0 && (
                                            <div className="mb-4 p-3 bg-green-50 dark:bg-green-900/20 rounded">
                                                <div className="text-sm font-semibold text-green-800 dark:text-green-200 mb-2">
                                                    現在の生産量
                                                </div>
                                                <div className="grid grid-cols-2 sm:grid-cols-4 gap-2 text-xs">
                                                    {facilityType.food_production >
                                                        0 && (
                                                        <div>
                                                            🌾 +
                                                            {facilityType.food_production *
                                                                level}
                                                        </div>
                                                    )}
                                                    {facilityType.wood_production >
                                                        0 && (
                                                        <div>
                                                            🪵 +
                                                            {facilityType.wood_production *
                                                                level}
                                                        </div>
                                                    )}
                                                    {facilityType.gold_production >
                                                        0 && (
                                                        <div>
                                                            💰 +
                                                            {facilityType.gold_production *
                                                                level}
                                                        </div>
                                                    )}
                                                    {facilityType.stone_production >
                                                        0 && (
                                                        <div>
                                                            🪨 +
                                                            {facilityType.stone_production *
                                                                level}
                                                        </div>
                                                    )}
                                                </div>
                                            </div>
                                        )}

                                        {/* 建設中 */}
                                        {building && (
                                            <div className="mb-4 p-3 bg-yellow-50 dark:bg-yellow-900/20 rounded">
                                                <div className="text-sm font-semibold text-yellow-800 dark:text-yellow-200">
                                                    建設中... 残り
                                                    {turnsRemaining}ターン
                                                </div>
                                            </div>
                                        )}

                                        {/* コスト表示 */}
                                        {!building && (
                                            <div className="mb-4">
                                                <div className="text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">
                                                    {level > 0
                                                        ? `Lv.${nextLevel}へアップグレード`
                                                        : "建設"}
                                                    コスト
                                                </div>
                                                <div className="grid grid-cols-2 sm:grid-cols-4 gap-2 text-xs text-gray-600 dark:text-gray-400">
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
                                                    建設時間: {cost.turns}ターン
                                                </div>
                                            </div>
                                        )}

                                        {/* 建設ボタン */}
                                        {!building && (
                                            <button
                                                onClick={() =>
                                                    buildFacility(
                                                        facilityType.id,
                                                    )
                                                }
                                                disabled={
                                                    !canAfford || processing
                                                }
                                                className={`w-full py-2 px-4 rounded font-bold transition ${
                                                    canAfford
                                                        ? "bg-blue-600 hover:bg-blue-700 text-white"
                                                        : "bg-gray-300 dark:bg-gray-700 text-gray-500 dark:text-gray-500 cursor-not-allowed"
                                                }`}
                                            >
                                                {level > 0
                                                    ? "レベルアップ"
                                                    : "建設する"}
                                            </button>
                                        )}
                                    </div>
                                </div>
                            );
                        })}
                    </div>
                </div>
            </div>
        </AuthenticatedLayout>
    );
}
