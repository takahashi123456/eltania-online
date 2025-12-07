import AuthenticatedLayout from "@/Layouts/AuthenticatedLayout";
import { Head, useForm } from "@inertiajs/react";
import { FormEventHandler, useState } from "react";

interface ClassInfo {
    name: string;
    description: string;
    stats: {
        hp: number;
        mp: number;
        attack: number;
        magicAttack: number;
        defense: number;
        speed: number;
    };
}

const classData: Record<string, ClassInfo> = {
    warrior: {
        name: "戦士",
        description: "高いHPと攻撃力を持つ物理戦闘のスペシャリスト",
        stats: {
            hp: 120,
            mp: 30,
            attack: 15,
            magicAttack: 5,
            defense: 10,
            speed: 8,
        },
    },
    mage: {
        name: "魔法使い",
        description: "強力な魔法攻撃を操る魔術師",
        stats: {
            hp: 80,
            mp: 100,
            attack: 5,
            magicAttack: 20,
            defense: 5,
            speed: 12,
        },
    },
    merchant: {
        name: "商人",
        description: "バランスの取れた能力と資源生産ボーナスを持つ",
        stats: {
            hp: 100,
            mp: 50,
            attack: 10,
            magicAttack: 10,
            defense: 8,
            speed: 10,
        },
    },
    thief: {
        name: "盗賊",
        description: "高い素早さと回避能力を持つ",
        stats: {
            hp: 90,
            mp: 40,
            attack: 12,
            magicAttack: 8,
            defense: 6,
            speed: 18,
        },
    },
};

export default function Create() {
    const [selectedClass, setSelectedClass] = useState<string>("warrior");
    const { data, setData, post, processing, errors } = useForm({
        name: "",
        class: "warrior",
    });

    const submit: FormEventHandler = (e) => {
        e.preventDefault();
        post(route("character.store"));
    };

    return (
        <AuthenticatedLayout
            header={
                <h2 className="text-xl font-semibold leading-tight text-gray-800 dark:text-gray-200">
                    キャラクター作成
                </h2>
            }
        >
            <Head title="キャラクター作成" />

            <div className="py-12">
                <div className="mx-auto max-w-4xl sm:px-6 lg:px-8">
                    <div className="overflow-hidden bg-white shadow-sm sm:rounded-lg dark:bg-gray-800">
                        <div className="p-6 text-gray-900 dark:text-gray-100">
                            <form onSubmit={submit}>
                                {/* キャラクター名入力 */}
                                <div className="mb-6">
                                    <label className="block text-sm font-medium mb-2">
                                        キャラクター名
                                    </label>
                                    <input
                                        type="text"
                                        value={data.name}
                                        onChange={(e) =>
                                            setData("name", e.target.value)
                                        }
                                        className="w-full px-4 py-2 border rounded-lg dark:bg-gray-700 dark:border-gray-600"
                                        placeholder="キャラクター名を入力"
                                        required
                                    />
                                    {errors.name && (
                                        <p className="text-red-500 text-sm mt-1">
                                            {errors.name}
                                        </p>
                                    )}
                                </div>

                                {/* 職業選択 */}
                                <div className="mb-6">
                                    <label className="block text-sm font-medium mb-4">
                                        職業を選択
                                    </label>
                                    <div className="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                        {Object.entries(classData).map(
                                            ([key, info]) => (
                                                <div
                                                    key={key}
                                                    onClick={() => {
                                                        setSelectedClass(key);
                                                        setData("class", key);
                                                    }}
                                                    className={`p-4 border-2 rounded-lg cursor-pointer transition ${
                                                        selectedClass === key
                                                            ? "border-blue-500 bg-blue-50 dark:bg-blue-900"
                                                            : "border-gray-300 dark:border-gray-600 hover:border-gray-400"
                                                    }`}
                                                >
                                                    <h3 className="font-bold text-lg mb-2">
                                                        {info.name}
                                                    </h3>
                                                    <p className="text-sm text-gray-600 dark:text-gray-400 mb-3">
                                                        {info.description}
                                                    </p>
                                                    <div className="text-xs space-y-1">
                                                        <div className="flex justify-between">
                                                            <span>HP:</span>
                                                            <span className="font-semibold">
                                                                {info.stats.hp}
                                                            </span>
                                                        </div>
                                                        <div className="flex justify-between">
                                                            <span>MP:</span>
                                                            <span className="font-semibold">
                                                                {info.stats.mp}
                                                            </span>
                                                        </div>
                                                        <div className="flex justify-between">
                                                            <span>攻撃力:</span>
                                                            <span className="font-semibold">
                                                                {
                                                                    info.stats
                                                                        .attack
                                                                }
                                                            </span>
                                                        </div>
                                                        <div className="flex justify-between">
                                                            <span>
                                                                魔法攻撃:
                                                            </span>
                                                            <span className="font-semibold">
                                                                {
                                                                    info.stats
                                                                        .magicAttack
                                                                }
                                                            </span>
                                                        </div>
                                                        <div className="flex justify-between">
                                                            <span>防御力:</span>
                                                            <span className="font-semibold">
                                                                {
                                                                    info.stats
                                                                        .defense
                                                                }
                                                            </span>
                                                        </div>
                                                        <div className="flex justify-between">
                                                            <span>素早さ:</span>
                                                            <span className="font-semibold">
                                                                {
                                                                    info.stats
                                                                        .speed
                                                                }
                                                            </span>
                                                        </div>
                                                    </div>
                                                </div>
                                            ),
                                        )}
                                    </div>
                                </div>

                                <button
                                    type="submit"
                                    disabled={processing}
                                    className="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-4 rounded-lg transition disabled:opacity-50"
                                >
                                    キャラクターを作成
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </AuthenticatedLayout>
    );
}
