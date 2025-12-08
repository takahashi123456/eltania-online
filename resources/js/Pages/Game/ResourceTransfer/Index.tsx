import AuthenticatedLayout from "@/Layouts/AuthenticatedLayout";
import { Head, useForm, router } from "@inertiajs/react";
import { useState } from "react";

interface Resource {
    food: number;
    wood: number;
    gold: number;
    stone: number;
}

interface Territory {
    id: number;
    name: string;
    x: number;
    y: number;
    resource: Resource;
}

interface Transfer {
    id: number;
    from_territory_id: number;
    to_territory_id: number;
    food: number;
    wood: number;
    gold: number;
    stone: number;
    turns_remaining: number;
    fromTerritory?: Territory;
    toTerritory?: Territory;
}

interface Props {
    territory: Territory;
    outgoingTransfers: Transfer[];
    incomingTransfers: Transfer[];
    territories: Territory[];
}

export default function Index({
    territory,
    outgoingTransfers,
    incomingTransfers,
    territories,
}: Props) {
    const [selectedTerritory, setSelectedTerritory] = useState<number | null>(
        null,
    );

    const { data, setData, post, processing, errors, reset } = useForm({
        from_territory_id: territory.id,
        to_territory_id: 0,
        food: 0,
        wood: 0,
        gold: 0,
        stone: 0,
    });

    const handleSubmit = (e: React.FormEvent) => {
        e.preventDefault();
        if (!data.to_territory_id) {
            alert("輸送先を選択してください");
            return;
        }

        post(route("transfer.store"), {
            onSuccess: () => {
                reset("food", "wood", "gold", "stone");
            },
        });
    };

    const handleCancel = (transferId: number) => {
        if (confirm("この輸送をキャンセルしますか？資源は返却されます。")) {
            router.delete(route("transfer.cancel", transferId));
        }
    };

    const calculateDistance = (to: Territory): number => {
        const dx = to.x - territory.x;
        const dy = to.y - territory.y;
        return Math.sqrt(dx * dx + dy * dy);
    };

    const calculateTurns = (to: Territory): number => {
        return Math.max(1, Math.ceil(calculateDistance(to) / 10));
    };

    const selectedTerritoryData = territories.find(
        (t) => t.id === selectedTerritory,
    );

    return (
        <AuthenticatedLayout
            header={
                <h2 className="text-xl font-semibold leading-tight text-gray-800 dark:text-gray-200">
                    資源輸送
                </h2>
            }
        >
            <Head title="資源輸送" />

            <div className="py-12">
                <div className="mx-auto max-w-7xl sm:px-6 lg:px-8">
                    <div className="grid grid-cols-1 lg:grid-cols-2 gap-6">
                        {/* 現在の領地の資源 */}
                        <div className="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                            <div className="p-6">
                                <h3 className="text-lg font-bold mb-4 text-gray-900 dark:text-gray-100">
                                    {territory.name}の資源
                                </h3>
                                <div className="space-y-3">
                                    <div className="flex justify-between items-center">
                                        <span className="text-gray-900 dark:text-gray-100">
                                            🌾 食糧
                                        </span>
                                        <span className="font-semibold text-gray-900 dark:text-gray-100">
                                            {territory.resource.food}
                                        </span>
                                    </div>
                                    <div className="flex justify-between items-center">
                                        <span className="text-gray-900 dark:text-gray-100">
                                            🪵 木材
                                        </span>
                                        <span className="font-semibold text-gray-900 dark:text-gray-100">
                                            {territory.resource.wood}
                                        </span>
                                    </div>
                                    <div className="flex justify-between items-center">
                                        <span className="text-gray-900 dark:text-gray-100">
                                            💰 金
                                        </span>
                                        <span className="font-semibold text-gray-900 dark:text-gray-100">
                                            {territory.resource.gold}
                                        </span>
                                    </div>
                                    <div className="flex justify-between items-center">
                                        <span className="text-gray-900 dark:text-gray-100">
                                            🪨 石材
                                        </span>
                                        <span className="font-semibold text-gray-900 dark:text-gray-100">
                                            {territory.resource.stone}
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {/* 輸送フォーム */}
                        <div className="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                            <div className="p-6">
                                <h3 className="text-lg font-bold mb-4 text-gray-900 dark:text-gray-100">
                                    資源を輸送
                                </h3>

                                {territories.length === 0 ? (
                                    <p className="text-gray-600 dark:text-gray-400">
                                        他に領地がありません
                                    </p>
                                ) : (
                                    <form onSubmit={handleSubmit}>
                                        <div className="space-y-4">
                                            {/* 輸送先選択 */}
                                            <div>
                                                <label className="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                                    輸送先
                                                </label>
                                                <select
                                                    value={data.to_territory_id}
                                                    onChange={(e) => {
                                                        const value = parseInt(
                                                            e.target.value,
                                                        );
                                                        setData(
                                                            "to_territory_id",
                                                            value,
                                                        );
                                                        setSelectedTerritory(
                                                            value,
                                                        );
                                                    }}
                                                    className="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100"
                                                >
                                                    <option value={0}>
                                                        選択してください
                                                    </option>
                                                    {territories.map((t) => (
                                                        <option
                                                            key={t.id}
                                                            value={t.id}
                                                        >
                                                            {t.name} (
                                                            {calculateTurns(t)}
                                                            ターン)
                                                        </option>
                                                    ))}
                                                </select>
                                                {selectedTerritoryData && (
                                                    <p className="text-xs text-gray-500 dark:text-gray-400 mt-1">
                                                        距離:{" "}
                                                        {calculateDistance(
                                                            selectedTerritoryData,
                                                        ).toFixed(1)}{" "}
                                                        / 到着まで:{" "}
                                                        {calculateTurns(
                                                            selectedTerritoryData,
                                                        )}
                                                        ターン
                                                    </p>
                                                )}
                                            </div>

                                            {/* 資源入力 */}
                                            <div>
                                                <label className="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                                    🌾 食糧 (最大:{" "}
                                                    {territory.resource.food})
                                                </label>
                                                <input
                                                    type="number"
                                                    min="0"
                                                    max={
                                                        territory.resource.food
                                                    }
                                                    value={data.food}
                                                    onChange={(e) =>
                                                        setData(
                                                            "food",
                                                            parseInt(
                                                                e.target.value,
                                                            ) || 0,
                                                        )
                                                    }
                                                    className="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100"
                                                />
                                            </div>

                                            <div>
                                                <label className="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                                    🪵 木材 (最大:{" "}
                                                    {territory.resource.wood})
                                                </label>
                                                <input
                                                    type="number"
                                                    min="0"
                                                    max={
                                                        territory.resource.wood
                                                    }
                                                    value={data.wood}
                                                    onChange={(e) =>
                                                        setData(
                                                            "wood",
                                                            parseInt(
                                                                e.target.value,
                                                            ) || 0,
                                                        )
                                                    }
                                                    className="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100"
                                                />
                                            </div>

                                            <div>
                                                <label className="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                                    💰 金 (最大:{" "}
                                                    {territory.resource.gold})
                                                </label>
                                                <input
                                                    type="number"
                                                    min="0"
                                                    max={
                                                        territory.resource.gold
                                                    }
                                                    value={data.gold}
                                                    onChange={(e) =>
                                                        setData(
                                                            "gold",
                                                            parseInt(
                                                                e.target.value,
                                                            ) || 0,
                                                        )
                                                    }
                                                    className="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100"
                                                />
                                            </div>

                                            <div>
                                                <label className="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                                    🪨 石材 (最大:{" "}
                                                    {territory.resource.stone})
                                                </label>
                                                <input
                                                    type="number"
                                                    min="0"
                                                    max={
                                                        territory.resource.stone
                                                    }
                                                    value={data.stone}
                                                    onChange={(e) =>
                                                        setData(
                                                            "stone",
                                                            parseInt(
                                                                e.target.value,
                                                            ) || 0,
                                                        )
                                                    }
                                                    className="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100"
                                                />
                                            </div>

                                            {errors && (
                                                <div className="text-red-600 text-sm">
                                                    {Object.values(errors)[0]}
                                                </div>
                                            )}

                                            <button
                                                type="submit"
                                                disabled={processing}
                                                className="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-4 rounded transition disabled:opacity-50"
                                            >
                                                {processing
                                                    ? "輸送中..."
                                                    : "輸送開始"}
                                            </button>
                                        </div>
                                    </form>
                                )}
                            </div>
                        </div>
                    </div>

                    {/* 送信中の輸送 */}
                    {outgoingTransfers.length > 0 && (
                        <div className="mt-6 bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                            <div className="p-6">
                                <h3 className="text-lg font-bold mb-4 text-gray-900 dark:text-gray-100">
                                    送信中の輸送
                                </h3>
                                <div className="space-y-3">
                                    {outgoingTransfers.map((transfer) => (
                                        <div
                                            key={transfer.id}
                                            className="border border-gray-200 dark:border-gray-700 rounded p-4"
                                        >
                                            <div className="flex justify-between items-start mb-2">
                                                <div>
                                                    <p className="font-semibold text-gray-900 dark:text-gray-100">
                                                        {
                                                            transfer.toTerritory
                                                                ?.name
                                                        }{" "}
                                                        へ輸送中
                                                    </p>
                                                    <p className="text-sm text-gray-600 dark:text-gray-400">
                                                        到着まで:{" "}
                                                        {
                                                            transfer.turns_remaining
                                                        }
                                                        ターン
                                                    </p>
                                                </div>
                                                <button
                                                    onClick={() =>
                                                        handleCancel(
                                                            transfer.id,
                                                        )
                                                    }
                                                    className="px-3 py-1 bg-red-600 hover:bg-red-700 text-white text-sm rounded transition"
                                                >
                                                    キャンセル
                                                </button>
                                            </div>
                                            <div className="grid grid-cols-4 gap-2 text-sm">
                                                {transfer.food > 0 && (
                                                    <div className="text-gray-900 dark:text-gray-100">
                                                        🌾 {transfer.food}
                                                    </div>
                                                )}
                                                {transfer.wood > 0 && (
                                                    <div className="text-gray-900 dark:text-gray-100">
                                                        🪵 {transfer.wood}
                                                    </div>
                                                )}
                                                {transfer.gold > 0 && (
                                                    <div className="text-gray-900 dark:text-gray-100">
                                                        💰 {transfer.gold}
                                                    </div>
                                                )}
                                                {transfer.stone > 0 && (
                                                    <div className="text-gray-900 dark:text-gray-100">
                                                        🪨 {transfer.stone}
                                                    </div>
                                                )}
                                            </div>
                                        </div>
                                    ))}
                                </div>
                            </div>
                        </div>
                    )}

                    {/* 到着予定の輸送 */}
                    {incomingTransfers.length > 0 && (
                        <div className="mt-6 bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                            <div className="p-6">
                                <h3 className="text-lg font-bold mb-4 text-gray-900 dark:text-gray-100">
                                    到着予定の輸送
                                </h3>
                                <div className="space-y-3">
                                    {incomingTransfers.map((transfer) => (
                                        <div
                                            key={transfer.id}
                                            className="border border-gray-200 dark:border-gray-700 rounded p-4"
                                        >
                                            <div className="mb-2">
                                                <p className="font-semibold text-gray-900 dark:text-gray-100">
                                                    {
                                                        transfer.fromTerritory
                                                            ?.name
                                                    }{" "}
                                                    から輸送中
                                                </p>
                                                <p className="text-sm text-gray-600 dark:text-gray-400">
                                                    到着まで:{" "}
                                                    {transfer.turns_remaining}
                                                    ターン
                                                </p>
                                            </div>
                                            <div className="grid grid-cols-4 gap-2 text-sm">
                                                {transfer.food > 0 && (
                                                    <div className="text-gray-900 dark:text-gray-100">
                                                        🌾 {transfer.food}
                                                    </div>
                                                )}
                                                {transfer.wood > 0 && (
                                                    <div className="text-gray-900 dark:text-gray-100">
                                                        🪵 {transfer.wood}
                                                    </div>
                                                )}
                                                {transfer.gold > 0 && (
                                                    <div className="text-gray-900 dark:text-gray-100">
                                                        💰 {transfer.gold}
                                                    </div>
                                                )}
                                                {transfer.stone > 0 && (
                                                    <div className="text-gray-900 dark:text-gray-100">
                                                        🪨 {transfer.stone}
                                                    </div>
                                                )}
                                            </div>
                                        </div>
                                    ))}
                                </div>
                            </div>
                        </div>
                    )}

                    {/* 戻るボタン */}
                    <div className="mt-6">
                        <a
                            href={route("game.dashboard")}
                            className="inline-block bg-gray-600 hover:bg-gray-700 text-white font-bold py-3 px-6 rounded transition"
                        >
                            ダッシュボードに戻る
                        </a>
                    </div>
                </div>
            </div>
        </AuthenticatedLayout>
    );
}
