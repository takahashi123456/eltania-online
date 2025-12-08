import AuthenticatedLayout from "@/Layouts/AuthenticatedLayout";
import { Head, router } from "@inertiajs/react";

interface Dungeon {
    id: number;
    name: string;
    description: string;
    max_floor: number;
    width: number;
    height: number;
}

interface Exploration {
    id: number;
    dungeon_id: number;
    current_floor: number;
    position_x: number;
    position_y: number;
}

interface Props {
    character: any;
    dungeons: Dungeon[];
    explorations: Record<number, Exploration>;
}

export default function Index({ character, dungeons, explorations }: Props) {
    const handleEnter = (dungeonId: number) => {
        router.post(route("dungeon.enter", dungeonId));
    };

    return (
        <AuthenticatedLayout
            header={
                <h2 className="text-xl font-semibold leading-tight text-gray-800 dark:text-gray-200">
                    ダンジョン一覧
                </h2>
            }
        >
            <Head title="ダンジョン一覧" />

            <div className="py-12">
                <div className="mx-auto max-w-7xl sm:px-6 lg:px-8">
                    <div className="grid grid-cols-1 gap-6">
                        {dungeons.map((dungeon) => {
                            const exploration = explorations[dungeon.id];

                            return (
                                <div
                                    key={dungeon.id}
                                    className="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg"
                                >
                                    <div className="p-6">
                                        <div className="flex justify-between items-start">
                                            <div className="flex-1">
                                                <h3 className="text-2xl font-bold mb-2 text-gray-900 dark:text-gray-100">
                                                    {dungeon.name}
                                                </h3>
                                                <p className="text-gray-600 dark:text-gray-400 mb-4">
                                                    {dungeon.description}
                                                </p>

                                                <div className="grid grid-cols-3 gap-4 mb-4">
                                                    <div>
                                                        <p className="text-sm text-gray-500 dark:text-gray-400">
                                                            最大階層
                                                        </p>
                                                        <p className="text-lg font-semibold text-gray-900 dark:text-gray-100">
                                                            {dungeon.max_floor}階
                                                        </p>
                                                    </div>
                                                    <div>
                                                        <p className="text-sm text-gray-500 dark:text-gray-400">
                                                            マップサイズ
                                                        </p>
                                                        <p className="text-lg font-semibold text-gray-900 dark:text-gray-100">
                                                            {dungeon.width} x{" "}
                                                            {dungeon.height}
                                                        </p>
                                                    </div>
                                                    {exploration && (
                                                        <div>
                                                            <p className="text-sm text-gray-500 dark:text-gray-400">
                                                                現在地
                                                            </p>
                                                            <p className="text-lg font-semibold text-blue-600 dark:text-blue-400">
                                                                第
                                                                {
                                                                    exploration.current_floor
                                                                }
                                                                層
                                                            </p>
                                                        </div>
                                                    )}
                                                </div>
                                            </div>

                                            <div className="ml-4">
                                                <button
                                                    onClick={() =>
                                                        handleEnter(dungeon.id)
                                                    }
                                                    className="bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-6 rounded-lg transition"
                                                >
                                                    {exploration
                                                        ? "探索を続ける"
                                                        : "探索開始"}
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            );
                        })}
                    </div>

                    {/* 戻るボタン */}
                    <div className="mt-6">
                        <a
                            href={route("game.dashboard")}
                            className="inline-block bg-gray-600 hover:bg-gray-700 text-white font-bold py-3 px-6 rounded-lg transition"
                        >
                            ダッシュボードに戻る
                        </a>
                    </div>
                </div>
            </div>
        </AuthenticatedLayout>
    );
}
