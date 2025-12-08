import AuthenticatedLayout from "@/Layouts/AuthenticatedLayout";
import PrimaryButton from "@/Components/PrimaryButton";
import SecondaryButton from "@/Components/SecondaryButton";
import DangerButton from "@/Components/DangerButton";
import { Head, router } from "@inertiajs/react";
import { useState } from "react";

interface MonsterType {
    id: number;
    key: string;
    name: string;
    description: string;
    icon: string;
    hp: number;
    attack: number;
    defense: number;
    speed: number;
    gold_min: number;
    gold_max: number;
    experience: number;
}

interface Skill {
    id: number;
    name: string;
    description: string;
    type: "attack" | "heal";
    element: string | null;
    mp_cost: number;
    power_multiplier: number | null;
    heal_percentage: number | null;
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
    experience: number;
    skills: Skill[];
}

interface BattleLogEntry {
    turn?: number;
    action: string;
    damage?: number;
    character_hp?: number;
    monster_hp?: number;
    gold?: number;
    experience?: number;
    level_ups?: number;
    skill_name?: string;
    heal_amount?: number;
    mp_used?: number;
    message?: string;
}

interface Battle {
    id: number;
    character_id: number;
    monster_type_id: number;
    character_current_hp: number;
    character_max_hp: number;
    character_current_mp: number;
    character_max_mp: number;
    monster_current_hp: number;
    monster_max_hp: number;
    turn: number;
    status: "in_progress" | "player_win" | "monster_win" | "fled";
    source: "field" | "dungeon";
    log: BattleLogEntry[];
    gold_earned: number | null;
    experience_earned: number | null;
    character: Character;
    monster_type: MonsterType;
}

interface Props {
    battle: Battle;
}

export default function Arena({ battle }: Props) {
    const [processing, setProcessing] = useState(false);
    const [showMagicMenu, setShowMagicMenu] = useState(false);

    const attack = () => {
        setProcessing(true);
        router.post(
            route("game.battle.attack", battle.id),
            {},
            {
                onFinish: () => setProcessing(false),
            },
        );
    };

    const useMagic = (skillId: number) => {
        setProcessing(true);
        setShowMagicMenu(false);
        router.post(
            route("game.battle.magic", battle.id),
            { skill_id: skillId },
            {
                onFinish: () => setProcessing(false),
            },
        );
    };

    const flee = () => {
        if (
            !confirm(
                "本当に逃げますか？戦闘から逃げると報酬は得られません。",
            )
        ) {
            return;
        }

        setProcessing(true);
        router.post(
            route("game.battle.flee", battle.id),
            {},
            {
                onFinish: () => setProcessing(false),
            },
        );
    };

    const backToDashboard = () => {
        if (battle.source === "dungeon") {
            router.get(route("dungeon.explore"));
        } else {
            router.get(route("game.dashboard"));
        }
    };

    const characterHpPercent =
        (battle.character_current_hp / battle.character_max_hp) * 100;
    const monsterHpPercent =
        (battle.monster_current_hp / battle.monster_max_hp) * 100;

    const getActionText = (logEntry: BattleLogEntry): string => {
        switch (logEntry.action) {
            case "player_attack":
                return `${battle.character.name}の攻撃！`;
            case "player_magic_attack":
                return `${battle.character.name}は${logEntry.skill_name}を唱えた！`;
            case "player_heal":
                return `${battle.character.name}は${logEntry.skill_name}を唱えた！`;
            case "player_magic_failed":
                return `${battle.character.name}は${logEntry.skill_name}を使おうとしたが、MPが足りない！`;
            case "monster_attack":
                return `${battle.monster_type.name}の攻撃！`;
            case "rewards":
                return "戦闘に勝利しました！";
            default:
                return "";
        }
    };

    const getHpBarColor = (percent: number): string => {
        if (percent > 50) return "bg-green-500";
        if (percent > 25) return "bg-yellow-500";
        return "bg-red-500";
    };

    return (
        <AuthenticatedLayout
            header={
                <h2 className="text-xl font-semibold leading-tight text-gray-800 dark:text-gray-200">
                    戦闘中
                </h2>
            }
        >
            <Head title="戦闘中" />

            <div className="py-12">
                <div className="mx-auto max-w-7xl sm:px-6 lg:px-8">
                    <div className="overflow-hidden bg-white shadow-sm sm:rounded-lg dark:bg-gray-800">
                        <div className="p-6 text-gray-900 dark:text-gray-100">
                            {/* バトルフィールド */}
                            <div className="mb-8 grid grid-cols-1 gap-6 md:grid-cols-2">
                                {/* プレイヤー側 */}
                                <div className="rounded-lg border-2 border-blue-500 bg-blue-50 p-6 dark:bg-blue-950">
                                    <div className="mb-4 text-center">
                                        <h3 className="text-2xl font-bold">
                                            {battle.character.name}
                                        </h3>
                                        <p className="text-sm text-gray-600 dark:text-gray-400">
                                            Lv.{battle.character.level}{" "}
                                            {battle.character.class}
                                        </p>
                                    </div>

                                    <div className="mb-2">
                                        <div className="mb-1 flex justify-between text-sm">
                                            <span className="font-semibold">
                                                HP
                                            </span>
                                            <span>
                                                {battle.character_current_hp} /{" "}
                                                {battle.character_max_hp}
                                            </span>
                                        </div>
                                        <div className="h-4 overflow-hidden rounded-full bg-gray-200 dark:bg-gray-700">
                                            <div
                                                className={`h-full transition-all duration-500 ${getHpBarColor(characterHpPercent)}`}
                                                style={{
                                                    width: `${characterHpPercent}%`,
                                                }}
                                            />
                                        </div>
                                    </div>

                                    <div className="mb-2">
                                        <div className="mb-1 flex justify-between text-sm">
                                            <span className="font-semibold">
                                                MP
                                            </span>
                                            <span>
                                                {battle.character_current_mp} /{" "}
                                                {battle.character_max_mp}
                                            </span>
                                        </div>
                                        <div className="h-4 overflow-hidden rounded-full bg-gray-200 dark:bg-gray-700">
                                            <div
                                                className="h-full bg-blue-500 transition-all duration-500"
                                                style={{
                                                    width: `${(battle.character_current_mp / battle.character_max_mp) * 100}%`,
                                                }}
                                            />
                                        </div>
                                    </div>

                                    <div className="mt-4 grid grid-cols-2 gap-2 text-sm">
                                        <div className="flex justify-between">
                                            <span className="text-gray-600 dark:text-gray-400">
                                                攻撃力
                                            </span>
                                            <span className="font-semibold">
                                                {battle.character.attack}
                                            </span>
                                        </div>
                                        <div className="flex justify-between">
                                            <span className="text-gray-600 dark:text-gray-400">
                                                防御力
                                            </span>
                                            <span className="font-semibold">
                                                {battle.character.defense}
                                            </span>
                                        </div>
                                    </div>
                                </div>

                                {/* モンスター側 */}
                                <div className="rounded-lg border-2 border-red-500 bg-red-50 p-6 dark:bg-red-950">
                                    <div className="mb-4 text-center">
                                        <span className="text-6xl">
                                            {battle.monster_type.icon}
                                        </span>
                                        <h3 className="text-2xl font-bold">
                                            {battle.monster_type.name}
                                        </h3>
                                    </div>

                                    <div className="mb-2">
                                        <div className="mb-1 flex justify-between text-sm">
                                            <span className="font-semibold">
                                                HP
                                            </span>
                                            <span>
                                                {battle.monster_current_hp} /{" "}
                                                {battle.monster_max_hp}
                                            </span>
                                        </div>
                                        <div className="h-4 overflow-hidden rounded-full bg-gray-200 dark:bg-gray-700">
                                            <div
                                                className={`h-full transition-all duration-500 ${getHpBarColor(monsterHpPercent)}`}
                                                style={{
                                                    width: `${monsterHpPercent}%`,
                                                }}
                                            />
                                        </div>
                                    </div>

                                    <div className="mt-4 grid grid-cols-2 gap-2 text-sm">
                                        <div className="flex justify-between">
                                            <span className="text-gray-600 dark:text-gray-400">
                                                攻撃力
                                            </span>
                                            <span className="font-semibold">
                                                {battle.monster_type.attack}
                                            </span>
                                        </div>
                                        <div className="flex justify-between">
                                            <span className="text-gray-600 dark:text-gray-400">
                                                防御力
                                            </span>
                                            <span className="font-semibold">
                                                {battle.monster_type.defense}
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            {/* アクションボタン */}
                            {battle.status === "in_progress" && (
                                <div className="mb-8">
                                    <div className="flex justify-center gap-4">
                                        <PrimaryButton
                                            onClick={attack}
                                            disabled={processing}
                                            className="px-8 py-3 text-lg"
                                        >
                                            攻撃する
                                        </PrimaryButton>
                                        {battle.character.skills.length > 0 && (
                                            <SecondaryButton
                                                onClick={() =>
                                                    setShowMagicMenu(
                                                        !showMagicMenu,
                                                    )
                                                }
                                                disabled={processing}
                                                className="px-8 py-3 text-lg"
                                            >
                                                魔法
                                            </SecondaryButton>
                                        )}
                                        <DangerButton
                                            onClick={flee}
                                            disabled={processing}
                                            className="px-8 py-3 text-lg"
                                        >
                                            逃げる
                                        </DangerButton>
                                    </div>

                                    {/* 魔法選択メニュー */}
                                    {showMagicMenu && (
                                        <div className="mt-4 rounded-lg border border-gray-300 bg-white p-4 dark:border-gray-600 dark:bg-gray-800">
                                            <h3 className="mb-3 text-lg font-bold">
                                                魔法を選択
                                            </h3>
                                            <div className="grid gap-2">
                                                {battle.character.skills.map(
                                                    (skill) => (
                                                        <button
                                                            key={skill.id}
                                                            onClick={() =>
                                                                useMagic(
                                                                    skill.id,
                                                                )
                                                            }
                                                            disabled={
                                                                processing ||
                                                                battle.character_current_mp <
                                                                    skill.mp_cost
                                                            }
                                                            className="rounded-lg border border-gray-300 p-3 text-left transition hover:bg-gray-50 disabled:cursor-not-allowed disabled:opacity-50 dark:border-gray-600 dark:hover:bg-gray-700"
                                                        >
                                                            <div className="flex items-center justify-between">
                                                                <div>
                                                                    <div className="font-semibold">
                                                                        {
                                                                            skill.name
                                                                        }{" "}
                                                                        <span className="text-sm text-blue-600 dark:text-blue-400">
                                                                            (MP:{" "}
                                                                            {
                                                                                skill.mp_cost
                                                                            }
                                                                            )
                                                                        </span>
                                                                    </div>
                                                                    <div className="text-sm text-gray-600 dark:text-gray-400">
                                                                        {
                                                                            skill.description
                                                                        }
                                                                    </div>
                                                                </div>
                                                                {battle.character_current_mp <
                                                                    skill.mp_cost && (
                                                                    <span className="text-sm text-red-600 dark:text-red-400">
                                                                        MP不足
                                                                    </span>
                                                                )}
                                                            </div>
                                                        </button>
                                                    ),
                                                )}
                                            </div>
                                        </div>
                                    )}
                                </div>
                            )}

                            {/* リザルト表示 */}
                            {battle.status === "player_win" && (
                                <div className="mb-8 rounded-lg border-2 border-green-500 bg-green-50 p-6 dark:bg-green-950">
                                    <h3 className="mb-4 text-center text-3xl font-bold text-green-700 dark:text-green-400">
                                        勝利！
                                    </h3>
                                    <div className="mb-4 space-y-2">
                                        <div className="flex justify-between text-lg">
                                            <span>獲得ゴールド:</span>
                                            <span className="font-bold text-yellow-600 dark:text-yellow-500">
                                                {battle.gold_earned} G
                                            </span>
                                        </div>
                                        <div className="flex justify-between text-lg">
                                            <span>獲得経験値:</span>
                                            <span className="font-bold text-blue-600 dark:text-blue-500">
                                                {battle.experience_earned} EXP
                                            </span>
                                        </div>
                                        {battle.log.find(
                                            (entry) => entry.action === "rewards",
                                        )?.level_ups! > 0 && (
                                            <div className="mt-4 text-center text-xl font-bold text-purple-600 dark:text-purple-400">
                                                レベルアップ！ +
                                                {
                                                    battle.log.find(
                                                        (entry) =>
                                                            entry.action ===
                                                            "rewards",
                                                    )?.level_ups
                                                }
                                            </div>
                                        )}
                                    </div>
                                    <SecondaryButton
                                        onClick={backToDashboard}
                                        className="w-full justify-center"
                                    >
                                        {battle.source === "dungeon"
                                            ? "探索に戻る"
                                            : "ダッシュボードに戻る"}
                                    </SecondaryButton>
                                </div>
                            )}

                            {battle.status === "monster_win" && (
                                <div className="mb-8 rounded-lg border-2 border-red-500 bg-red-50 p-6 dark:bg-red-950">
                                    <h3 className="mb-4 text-center text-3xl font-bold text-red-700 dark:text-red-400">
                                        敗北...
                                    </h3>
                                    <p className="mb-4 text-center">
                                        戦闘に敗れました。
                                    </p>
                                    <SecondaryButton
                                        onClick={backToDashboard}
                                        className="w-full justify-center"
                                    >
                                        {battle.source === "dungeon"
                                            ? "探索に戻る"
                                            : "ダッシュボードに戻る"}
                                    </SecondaryButton>
                                </div>
                            )}

                            {battle.status === "fled" && (
                                <div className="mb-8 rounded-lg border-2 border-gray-500 bg-gray-50 p-6 dark:bg-gray-950">
                                    <h3 className="mb-4 text-center text-3xl font-bold text-gray-700 dark:text-gray-400">
                                        逃走
                                    </h3>
                                    <p className="mb-4 text-center">
                                        戦闘から逃げました。
                                    </p>
                                    <SecondaryButton
                                        onClick={backToDashboard}
                                        className="w-full justify-center"
                                    >
                                        {battle.source === "dungeon"
                                            ? "探索に戻る"
                                            : "ダッシュボードに戻る"}
                                    </SecondaryButton>
                                </div>
                            )}

                            {/* 戦闘ログ */}
                            <div className="rounded-lg border border-gray-200 bg-gray-50 p-4 dark:border-gray-700 dark:bg-gray-900">
                                <h3 className="mb-4 text-lg font-bold">
                                    戦闘ログ
                                </h3>
                                <div className="space-y-2 text-sm">
                                    {battle.log.length === 0 && (
                                        <p className="text-gray-500 dark:text-gray-400">
                                            まだ戦闘が始まっていません
                                        </p>
                                    )}
                                    {battle.log.map((entry, index) => (
                                        <div
                                            key={index}
                                            className="border-b border-gray-200 pb-2 last:border-b-0 dark:border-gray-700"
                                        >
                                            {entry.action === "rewards" ? (
                                                <div className="font-semibold text-green-600 dark:text-green-400">
                                                    {getActionText(entry)}
                                                    <div className="mt-1 text-xs text-gray-600 dark:text-gray-400">
                                                        ゴールド +{entry.gold}、
                                                        経験値 +{entry.experience}
                                                        {entry.level_ups! > 0 &&
                                                            ` (レベルアップ +${entry.level_ups})`}
                                                    </div>
                                                </div>
                                            ) : (
                                                <div>
                                                    <span
                                                        className={
                                                            entry.action.startsWith(
                                                                "player",
                                                            )
                                                                ? "font-semibold text-blue-600 dark:text-blue-400"
                                                                : "font-semibold text-red-600 dark:text-red-400"
                                                        }
                                                    >
                                                        {getActionText(entry)}
                                                    </span>
                                                    {entry.damage && (
                                                        <span className="ml-2">
                                                            {entry.damage}
                                                            のダメージ！
                                                        </span>
                                                    )}
                                                    {entry.heal_amount && (
                                                        <span className="ml-2">
                                                            {entry.heal_amount}
                                                            回復！
                                                        </span>
                                                    )}
                                                    {entry.mp_used && (
                                                        <span className="ml-2 text-xs text-blue-600 dark:text-blue-400">
                                                            (MP -{entry.mp_used})
                                                        </span>
                                                    )}
                                                    {entry.character_hp !==
                                                        undefined && (
                                                        <span className="ml-2 text-xs text-gray-600 dark:text-gray-400">
                                                            (
                                                            {
                                                                battle.character
                                                                    .name
                                                            }{" "}
                                                            HP:{" "}
                                                            {entry.character_hp})
                                                        </span>
                                                    )}
                                                    {entry.monster_hp !==
                                                        undefined && (
                                                        <span className="ml-2 text-xs text-gray-600 dark:text-gray-400">
                                                            (
                                                            {
                                                                battle
                                                                    .monster_type
                                                                    .name
                                                            }{" "}
                                                            HP: {entry.monster_hp}
                                                            )
                                                        </span>
                                                    )}
                                                </div>
                                            )}
                                        </div>
                                    ))}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </AuthenticatedLayout>
    );
}
