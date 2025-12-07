import AuthenticatedLayout from "@/Layouts/AuthenticatedLayout";
import PrimaryButton from "@/Components/PrimaryButton";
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

interface Props {
    monsters: MonsterType[];
}

export default function Index({ monsters }: Props) {
    const [processing, setProcessing] = useState(false);

    const startBattle = (monsterTypeId: number) => {
        setProcessing(true);
        router.post(
            route("game.battle.start"),
            {
                monster_type_id: monsterTypeId,
            },
            {
                onFinish: () => setProcessing(false),
            },
        );
    };

    return (
        <AuthenticatedLayout
            header={
                <h2 className="text-xl font-semibold leading-tight text-gray-800 dark:text-gray-200">
                    冒険 - モンスター一覧
                </h2>
            }
        >
            <Head title="冒険 - モンスター一覧" />

            <div className="py-12">
                <div className="mx-auto max-w-7xl sm:px-6 lg:px-8">
                    <div className="overflow-hidden bg-white shadow-sm sm:rounded-lg dark:bg-gray-800">
                        <div className="p-6 text-gray-900 dark:text-gray-100">
                            <p className="mb-6 text-gray-600 dark:text-gray-400">
                                挑戦したいモンスターを選んでください。
                            </p>

                            <div className="grid grid-cols-1 gap-6 md:grid-cols-2">
                                {monsters.map((monster) => (
                                    <div
                                        key={monster.id}
                                        className="rounded-lg border border-gray-200 bg-gray-50 p-6 dark:border-gray-700 dark:bg-gray-900"
                                    >
                                        <div className="mb-4 flex items-center gap-4">
                                            <span className="text-6xl">
                                                {monster.icon}
                                            </span>
                                            <div>
                                                <h3 className="text-2xl font-bold">
                                                    {monster.name}
                                                </h3>
                                                <p className="text-sm text-gray-600 dark:text-gray-400">
                                                    {monster.description}
                                                </p>
                                            </div>
                                        </div>

                                        <div className="mb-4 space-y-2">
                                            <h4 className="font-semibold text-gray-700 dark:text-gray-300">
                                                ステータス
                                            </h4>
                                            <div className="grid grid-cols-2 gap-2 text-sm">
                                                <div className="flex justify-between rounded bg-white px-3 py-2 dark:bg-gray-800">
                                                    <span className="text-gray-600 dark:text-gray-400">
                                                        HP
                                                    </span>
                                                    <span className="font-semibold">
                                                        {monster.hp}
                                                    </span>
                                                </div>
                                                <div className="flex justify-between rounded bg-white px-3 py-2 dark:bg-gray-800">
                                                    <span className="text-gray-600 dark:text-gray-400">
                                                        攻撃力
                                                    </span>
                                                    <span className="font-semibold">
                                                        {monster.attack}
                                                    </span>
                                                </div>
                                                <div className="flex justify-between rounded bg-white px-3 py-2 dark:bg-gray-800">
                                                    <span className="text-gray-600 dark:text-gray-400">
                                                        防御力
                                                    </span>
                                                    <span className="font-semibold">
                                                        {monster.defense}
                                                    </span>
                                                </div>
                                                <div className="flex justify-between rounded bg-white px-3 py-2 dark:bg-gray-800">
                                                    <span className="text-gray-600 dark:text-gray-400">
                                                        素早さ
                                                    </span>
                                                    <span className="font-semibold">
                                                        {monster.speed}
                                                    </span>
                                                </div>
                                            </div>
                                        </div>

                                        <div className="mb-4 space-y-2">
                                            <h4 className="font-semibold text-gray-700 dark:text-gray-300">
                                                報酬
                                            </h4>
                                            <div className="grid grid-cols-2 gap-2 text-sm">
                                                <div className="flex justify-between rounded bg-white px-3 py-2 dark:bg-gray-800">
                                                    <span className="text-gray-600 dark:text-gray-400">
                                                        ゴールド
                                                    </span>
                                                    <span className="font-semibold text-yellow-600 dark:text-yellow-500">
                                                        {monster.gold_min} ~{" "}
                                                        {monster.gold_max}
                                                    </span>
                                                </div>
                                                <div className="flex justify-between rounded bg-white px-3 py-2 dark:bg-gray-800">
                                                    <span className="text-gray-600 dark:text-gray-400">
                                                        経験値
                                                    </span>
                                                    <span className="font-semibold text-blue-600 dark:text-blue-500">
                                                        {monster.experience}
                                                    </span>
                                                </div>
                                            </div>
                                        </div>

                                        <PrimaryButton
                                            onClick={() =>
                                                startBattle(monster.id)
                                            }
                                            disabled={processing}
                                            className="w-full justify-center"
                                        >
                                            戦闘開始
                                        </PrimaryButton>
                                    </div>
                                ))}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </AuthenticatedLayout>
    );
}
