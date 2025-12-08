import AuthenticatedLayout from "@/Layouts/AuthenticatedLayout";
import { Head } from "@inertiajs/react";

interface Character {
    id: number;
    name: string;
}

interface Territory {
    id: number;
    name: string;
    character?: Character;
}

interface BattleLog {
    attacker_power: number;
    defender_power: number;
    timestamp: string;
}

interface War {
    id: number;
    status: string;
    result: string;
    battle_log: BattleLog[];
    attacker_territory: Territory;
    defender_territory: Territory;
}

interface Props {
    war: War;
    isAttacker: boolean;
}

export default function Result({ war, isAttacker }: Props) {
    const isVictory =
        (isAttacker && war.result === "attacker_win") ||
        (!isAttacker && war.result === "defender_win");

    const battleLog = war.battle_log?.[0];

    return (
        <AuthenticatedLayout
            header={
                <h2 className="text-xl font-semibold leading-tight text-gray-800 dark:text-gray-200">
                    戦闘結果
                </h2>
            }
        >
            <Head title="戦闘結果" />

            <div className="py-12">
                <div className="mx-auto max-w-4xl sm:px-6 lg:px-8">
                    {/* 勝敗結果 */}
                    <div
                        className={`mb-6 p-8 rounded-lg text-center ${
                            isVictory
                                ? "bg-gradient-to-r from-yellow-400 to-yellow-600"
                                : "bg-gradient-to-r from-gray-600 to-gray-800"
                        }`}
                    >
                        <div className="text-4xl font-bold text-white mb-2">
                            {isVictory ? "🎉 勝利 🎉" : "💀 敗北 💀"}
                        </div>
                        <div className="text-xl text-white">
                            {isAttacker
                                ? `${war.defender_territory.name}への攻撃`
                                : `${war.attacker_territory.name}からの防衛`}
                        </div>
                    </div>

                    {/* 戦闘情報 */}
                    <div className="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg mb-6">
                        <div className="p-6">
                            <h3 className="text-lg font-bold mb-4 text-gray-900 dark:text-gray-100">
                                戦闘情報
                            </h3>

                            <div className="grid grid-cols-2 gap-4">
                                <div className="p-4 bg-blue-50 dark:bg-blue-900/20 rounded">
                                    <div className="text-sm text-gray-600 dark:text-gray-400 mb-1">
                                        攻撃側
                                    </div>
                                    <div className="font-bold text-gray-900 dark:text-gray-100">
                                        {war.attacker_territory.name}
                                    </div>
                                    {war.attacker_territory.character && (
                                        <div className="text-sm text-gray-600 dark:text-gray-400">
                                            {
                                                war.attacker_territory.character
                                                    .name
                                            }
                                        </div>
                                    )}
                                    {battleLog && (
                                        <div className="mt-2 text-lg font-semibold text-blue-600 dark:text-blue-400">
                                            戦力:{" "}
                                            {Math.floor(
                                                battleLog.attacker_power,
                                            )}
                                        </div>
                                    )}
                                </div>

                                <div className="p-4 bg-red-50 dark:bg-red-900/20 rounded">
                                    <div className="text-sm text-gray-600 dark:text-gray-400 mb-1">
                                        防御側
                                    </div>
                                    <div className="font-bold text-gray-900 dark:text-gray-100">
                                        {war.defender_territory.name}
                                    </div>
                                    {war.defender_territory.character && (
                                        <div className="text-sm text-gray-600 dark:text-gray-400">
                                            {
                                                war.defender_territory.character
                                                    .name
                                            }
                                        </div>
                                    )}
                                    {battleLog && (
                                        <div className="mt-2 text-lg font-semibold text-red-600 dark:text-red-400">
                                            戦力:{" "}
                                            {Math.floor(
                                                battleLog.defender_power,
                                            )}
                                        </div>
                                    )}
                                </div>
                            </div>
                        </div>
                    </div>

                    {/* 戦闘ログ */}
                    {war.battle_log && war.battle_log.length > 0 && (
                        <div className="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg mb-6">
                            <div className="p-6">
                                <h3 className="text-lg font-bold mb-4 text-gray-900 dark:text-gray-100">
                                    戦闘ログ
                                </h3>
                                <div className="space-y-2">
                                    {war.battle_log.map((log, index) => (
                                        <div
                                            key={index}
                                            className="p-3 bg-gray-50 dark:bg-gray-700/50 rounded text-sm"
                                        >
                                            <div className="text-gray-700 dark:text-gray-300">
                                                攻撃側戦力:{" "}
                                                {Math.floor(log.attacker_power)}{" "}
                                                vs 防御側戦力:{" "}
                                                {Math.floor(log.defender_power)}
                                            </div>
                                            <div className="text-xs text-gray-500 dark:text-gray-400 mt-1">
                                                {new Date(
                                                    log.timestamp,
                                                ).toLocaleString("ja-JP")}
                                            </div>
                                        </div>
                                    ))}
                                </div>
                            </div>
                        </div>
                    )}

                    {/* 結果説明 */}
                    <div className="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg mb-6">
                        <div className="p-6">
                            <h3 className="text-lg font-bold mb-4 text-gray-900 dark:text-gray-100">
                                戦闘結果の詳細
                            </h3>
                            <div className="space-y-3 text-gray-700 dark:text-gray-300">
                                {isVictory ? (
                                    <>
                                        <div className="p-3 bg-green-50 dark:bg-green-900/20 rounded">
                                            ✅ 戦闘に勝利しました
                                        </div>
                                        {isAttacker && (
                                            <>
                                                <div className="p-3 bg-green-50 dark:bg-green-900/20 rounded">
                                                    💰{" "}
                                                    敵の資源の一部を略奪しました
                                                </div>
                                                {!war.defender_territory
                                                    .character && (
                                                    <div className="p-3 bg-yellow-50 dark:bg-yellow-900/20 rounded">
                                                        🏰{" "}
                                                        蛮族地を占領しました！この領地はあなたのものになりました。
                                                    </div>
                                                )}
                                            </>
                                        )}
                                        <div className="p-3 bg-yellow-50 dark:bg-yellow-900/20 rounded">
                                            ⚔️ 両軍に損害が発生しました
                                        </div>
                                    </>
                                ) : (
                                    <>
                                        <div className="p-3 bg-red-50 dark:bg-red-900/20 rounded">
                                            ❌ 戦闘に敗北しました
                                        </div>
                                        {!isAttacker && (
                                            <div className="p-3 bg-red-50 dark:bg-red-900/20 rounded">
                                                💸 資源の一部を奪われました
                                            </div>
                                        )}
                                        <div className="p-3 bg-yellow-50 dark:bg-yellow-900/20 rounded">
                                            ⚔️ 両軍に損害が発生しました
                                        </div>
                                    </>
                                )}
                            </div>
                        </div>
                    </div>

                    {/* ボタン */}
                    <div className="flex gap-4">
                        <a
                            href={route("war.index")}
                            className="flex-1 py-3 px-4 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded text-center transition"
                        >
                            戦争画面に戻る
                        </a>
                        <a
                            href={route("game.dashboard")}
                            className="flex-1 py-3 px-4 bg-gray-600 hover:bg-gray-700 text-white font-bold rounded text-center transition"
                        >
                            ダッシュボードに戻る
                        </a>
                    </div>
                </div>
            </div>
        </AuthenticatedLayout>
    );
}
