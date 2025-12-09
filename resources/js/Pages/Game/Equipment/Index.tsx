import AuthenticatedLayout from "@/Layouts/AuthenticatedLayout";
import { Head, router } from "@inertiajs/react";

interface Equipment {
    id: number;
    name: string;
    type: string;
    rarity: string;
    level_requirement: number;
    hp_bonus: number;
    mp_bonus: number;
    attack_bonus: number;
    magic_attack_bonus: number;
    defense_bonus: number;
    speed_bonus: number;
    description: string;
}

interface InventoryItem {
    id: number;
    equipment_type_id: number;
    quantity: number;
    equipment: Equipment;
}

interface EquippedItem {
    id: number;
    slot: string;
    equipment_type_id: number;
    equipment: Equipment;
}

interface Character {
    id: number;
    name: string;
    class: string;
    level: number;
    hp: number;
    max_hp: number;
    mp: number;
    max_mp: number;
    attack: number;
    magic_attack: number;
    defense: number;
    speed: number;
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
    inventory: InventoryItem[];
    equippedItems: Record<string, EquippedItem>;
    totalStats: TotalStats;
}

const rarityColors: Record<string, string> = {
    common: "text-gray-400",
    uncommon: "text-green-400",
    rare: "text-blue-400",
    epic: "text-purple-400",
    legendary: "text-yellow-400",
};

const rarityBgColors: Record<string, string> = {
    common: "bg-gray-700",
    uncommon: "bg-green-900",
    rare: "bg-blue-900",
    epic: "bg-purple-900",
    legendary: "bg-yellow-900",
};

const rarityNames: Record<string, string> = {
    common: "コモン",
    uncommon: "アンコモン",
    rare: "レア",
    epic: "エピック",
    legendary: "レジェンダリー",
};

const slotNames: Record<string, string> = {
    weapon: "武器",
    head: "頭",
    body: "体",
    accessory: "アクセサリ",
};

export default function Index({
    character,
    inventory,
    equippedItems,
    totalStats,
}: Props) {
    const equipItem = (equipmentTypeId: number, slot: string) => {
        router.post(
            route("equipment.equip"),
            {
                equipment_type_id: equipmentTypeId,
                slot: slot,
            },
            {
                preserveScroll: true,
            },
        );
    };

    const unequipItem = (slot: string) => {
        router.post(
            route("equipment.unequip"),
            {
                slot: slot,
            },
            {
                preserveScroll: true,
            },
        );
    };

    const getSlotForEquipment = (type: string): string => {
        if (type === "weapon") return "weapon";
        if (type === "armor") return "body";
        if (type === "accessory") return "accessory";
        return "weapon";
    };

    const renderStatBonuses = (equipment: Equipment) => {
        const bonuses = [];
        if (equipment.hp_bonus > 0)
            bonuses.push(`HP+${equipment.hp_bonus}`);
        if (equipment.mp_bonus > 0)
            bonuses.push(`MP+${equipment.mp_bonus}`);
        if (equipment.attack_bonus > 0)
            bonuses.push(`攻撃+${equipment.attack_bonus}`);
        if (equipment.magic_attack_bonus > 0)
            bonuses.push(`魔攻+${equipment.magic_attack_bonus}`);
        if (equipment.defense_bonus > 0)
            bonuses.push(`防御+${equipment.defense_bonus}`);
        if (equipment.speed_bonus > 0)
            bonuses.push(`速度+${equipment.speed_bonus}`);
        return bonuses.join(", ");
    };

    return (
        <AuthenticatedLayout
            header={
                <h2 className="text-xl font-semibold leading-tight text-gray-800">
                    装備管理
                </h2>
            }
        >
            <Head title="装備管理" />

            <div className="py-12">
                <div className="mx-auto max-w-7xl sm:px-6 lg:px-8">
                    {/* 総合ステータス */}
                    <div className="mb-6 overflow-hidden bg-white shadow-sm sm:rounded-lg">
                        <div className="p-6 text-gray-900">
                            <h3 className="mb-4 text-lg font-bold">
                                {character.name} (Lv.{character.level})
                            </h3>
                            <div className="grid grid-cols-4 gap-4">
                                <div>
                                    <span className="text-sm text-gray-600">
                                        HP:
                                    </span>
                                    <span className="ml-2 font-bold">
                                        {totalStats.max_hp}
                                    </span>
                                    {totalStats.max_hp >
                                        character.max_hp && (
                                        <span className="ml-1 text-sm text-green-600">
                                            (+
                                            {totalStats.max_hp -
                                                character.max_hp}
                                            )
                                        </span>
                                    )}
                                </div>
                                <div>
                                    <span className="text-sm text-gray-600">
                                        MP:
                                    </span>
                                    <span className="ml-2 font-bold">
                                        {totalStats.max_mp}
                                    </span>
                                    {totalStats.max_mp >
                                        character.max_mp && (
                                        <span className="ml-1 text-sm text-green-600">
                                            (+
                                            {totalStats.max_mp -
                                                character.max_mp}
                                            )
                                        </span>
                                    )}
                                </div>
                                <div>
                                    <span className="text-sm text-gray-600">
                                        攻撃:
                                    </span>
                                    <span className="ml-2 font-bold">
                                        {totalStats.attack}
                                    </span>
                                    {totalStats.attack > character.attack && (
                                        <span className="ml-1 text-sm text-green-600">
                                            (+
                                            {totalStats.attack -
                                                character.attack}
                                            )
                                        </span>
                                    )}
                                </div>
                                <div>
                                    <span className="text-sm text-gray-600">
                                        魔攻:
                                    </span>
                                    <span className="ml-2 font-bold">
                                        {totalStats.magic_attack}
                                    </span>
                                    {totalStats.magic_attack >
                                        character.magic_attack && (
                                        <span className="ml-1 text-sm text-green-600">
                                            (+
                                            {totalStats.magic_attack -
                                                character.magic_attack}
                                            )
                                        </span>
                                    )}
                                </div>
                                <div>
                                    <span className="text-sm text-gray-600">
                                        防御:
                                    </span>
                                    <span className="ml-2 font-bold">
                                        {totalStats.defense}
                                    </span>
                                    {totalStats.defense > character.defense && (
                                        <span className="ml-1 text-sm text-green-600">
                                            (+
                                            {totalStats.defense -
                                                character.defense}
                                            )
                                        </span>
                                    )}
                                </div>
                                <div>
                                    <span className="text-sm text-gray-600">
                                        速度:
                                    </span>
                                    <span className="ml-2 font-bold">
                                        {totalStats.speed}
                                    </span>
                                    {totalStats.speed > character.speed && (
                                        <span className="ml-1 text-sm text-green-600">
                                            (+
                                            {totalStats.speed - character.speed}
                                            )
                                        </span>
                                    )}
                                </div>
                            </div>
                        </div>
                    </div>

                    <div className="grid grid-cols-1 gap-6 lg:grid-cols-2">
                        {/* 左側: 現在の装備 */}
                        <div className="overflow-hidden bg-white shadow-sm sm:rounded-lg">
                            <div className="p-6 text-gray-900">
                                <h3 className="mb-4 text-lg font-bold">
                                    現在の装備
                                </h3>

                                {/* 装備スロット */}
                                <div className="space-y-4">
                                    {["weapon", "head", "body", "accessory"].map(
                                        (slot) => {
                                            const equipped =
                                                equippedItems[slot];
                                            return (
                                                <div
                                                    key={slot}
                                                    className="rounded-lg border border-gray-300 p-4"
                                                >
                                                    <div className="mb-2 font-bold text-gray-700">
                                                        {slotNames[slot]}
                                                    </div>
                                                    {equipped ? (
                                                        <div>
                                                            <div
                                                                className={`font-bold ${
                                                                    rarityColors[
                                                                        equipped
                                                                            .equipment
                                                                            .rarity
                                                                    ]
                                                                }`}
                                                            >
                                                                {
                                                                    equipped
                                                                        .equipment
                                                                        .name
                                                                }{" "}
                                                                <span className="text-xs">
                                                                    (
                                                                    {
                                                                        rarityNames[
                                                                            equipped
                                                                                .equipment
                                                                                .rarity
                                                                        ]
                                                                    }
                                                                    )
                                                                </span>
                                                            </div>
                                                            <div className="mt-1 text-sm text-gray-600">
                                                                Lv.
                                                                {
                                                                    equipped
                                                                        .equipment
                                                                        .level_requirement
                                                                }{" "}
                                                                -{" "}
                                                                {renderStatBonuses(
                                                                    equipped.equipment,
                                                                )}
                                                            </div>
                                                            <div className="mt-2 text-xs text-gray-500">
                                                                {
                                                                    equipped
                                                                        .equipment
                                                                        .description
                                                                }
                                                            </div>
                                                            <button
                                                                onClick={() =>
                                                                    unequipItem(
                                                                        slot,
                                                                    )
                                                                }
                                                                className="mt-3 rounded bg-red-500 px-4 py-2 text-sm text-white hover:bg-red-600"
                                                            >
                                                                外す
                                                            </button>
                                                        </div>
                                                    ) : (
                                                        <div className="text-sm text-gray-400">
                                                            装備なし
                                                        </div>
                                                    )}
                                                </div>
                                            );
                                        },
                                    )}
                                </div>
                            </div>
                        </div>

                        {/* 右側: インベントリ */}
                        <div className="overflow-hidden bg-white shadow-sm sm:rounded-lg">
                            <div className="p-6 text-gray-900">
                                <h3 className="mb-4 text-lg font-bold">
                                    インベントリ
                                </h3>

                                {inventory.length === 0 ? (
                                    <p className="text-gray-500">
                                        アイテムを持っていません
                                    </p>
                                ) : (
                                    <div className="space-y-3">
                                        {inventory.map((item) => {
                                            const canEquip =
                                                character.level >=
                                                item.equipment
                                                    .level_requirement;
                                            const slot =
                                                getSlotForEquipment(
                                                    item.equipment.type,
                                                );

                                            return (
                                                <div
                                                    key={item.id}
                                                    className={`rounded-lg border p-4 ${
                                                        rarityBgColors[
                                                            item.equipment
                                                                .rarity
                                                        ]
                                                    } border-gray-600`}
                                                >
                                                    <div className="flex items-start justify-between">
                                                        <div className="flex-1">
                                                            <div
                                                                className={`font-bold ${
                                                                    rarityColors[
                                                                        item
                                                                            .equipment
                                                                            .rarity
                                                                    ]
                                                                }`}
                                                            >
                                                                {
                                                                    item
                                                                        .equipment
                                                                        .name
                                                                }{" "}
                                                                <span className="text-xs">
                                                                    (
                                                                    {
                                                                        rarityNames[
                                                                            item
                                                                                .equipment
                                                                                .rarity
                                                                        ]
                                                                    }
                                                                    )
                                                                </span>
                                                                {item.quantity >
                                                                    1 && (
                                                                    <span className="ml-2 text-sm text-gray-300">
                                                                        x
                                                                        {
                                                                            item.quantity
                                                                        }
                                                                    </span>
                                                                )}
                                                            </div>
                                                            <div className="mt-1 text-sm text-gray-300">
                                                                Lv.
                                                                {
                                                                    item
                                                                        .equipment
                                                                        .level_requirement
                                                                }{" "}
                                                                -{" "}
                                                                {renderStatBonuses(
                                                                    item.equipment,
                                                                )}
                                                            </div>
                                                            <div className="mt-2 text-xs text-gray-400">
                                                                {
                                                                    item
                                                                        .equipment
                                                                        .description
                                                                }
                                                            </div>
                                                        </div>
                                                        <div className="ml-4">
                                                            {canEquip ? (
                                                                <button
                                                                    onClick={() =>
                                                                        equipItem(
                                                                            item.equipment_type_id,
                                                                            slot,
                                                                        )
                                                                    }
                                                                    className="rounded bg-blue-500 px-4 py-2 text-sm text-white hover:bg-blue-600"
                                                                >
                                                                    装備
                                                                </button>
                                                            ) : (
                                                                <div className="text-xs text-red-400">
                                                                    Lv.
                                                                    {
                                                                        item
                                                                            .equipment
                                                                            .level_requirement
                                                                    }
                                                                    必要
                                                                </div>
                                                            )}
                                                        </div>
                                                    </div>
                                                </div>
                                            );
                                        })}
                                    </div>
                                )}
                            </div>
                        </div>
                    </div>

                    {/* 戻るボタン */}
                    <div className="mt-6 text-center">
                        <button
                            onClick={() => router.visit(route("game.dashboard"))}
                            className="rounded bg-gray-500 px-6 py-3 text-white hover:bg-gray-600"
                        >
                            ダッシュボードに戻る
                        </button>
                    </div>
                </div>
            </div>
        </AuthenticatedLayout>
    );
}
