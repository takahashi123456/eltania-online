<?php

namespace App\Console\Commands;

use App\Models\Dungeon;
use App\Services\DungeonGenerator;
use Illuminate\Console\Command;

class GenerateDungeonCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'dungeon:generate {dungeon_id}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Generate all floors for a dungeon';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $dungeonId = $this->argument('dungeon_id');

        $dungeon = Dungeon::find($dungeonId);

        if (!$dungeon) {
            $this->error("Dungeon with ID {$dungeonId} not found.");
            return Command::FAILURE;
        }

        $this->info("Generating maps for dungeon: {$dungeon->name}");
        $this->info("Max floor: {$dungeon->max_floor}");

        $generator = new DungeonGenerator();

        for ($floor = 1; $floor <= $dungeon->max_floor; $floor++) {
            $this->info("Generating floor {$floor}...");
            $map = $generator->generateFloor($dungeonId, $floor);

            $enemyCount = count($map->map_data['enemies']);
            $treasureCount = count($map->map_data['treasures']);

            $this->info("  - Enemies: {$enemyCount}");
            $this->info("  - Treasures: {$treasureCount}");
        }

        $this->info("Successfully generated all floors for {$dungeon->name}!");

        return Command::SUCCESS;
    }
}
