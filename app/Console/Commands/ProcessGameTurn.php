<?php

namespace App\Console\Commands;

use App\Models\ConstructionQueue;
use App\Models\GameTurn;
use App\Models\Resource;
use Illuminate\Console\Command;

class ProcessGameTurn extends Command
{
    protected $signature = 'game:process-turn';

    protected $description = 'Process game turn and produce resources';

    public function handle()
    {
        $this->info('Processing game turn...');

        $gameTurn = GameTurn::current();

        // ターンを進める
        $gameTurn->advance();

        $this->info("Turn advanced to: {$gameTurn->turn_number}");

        // 全プレイヤーの資源を生産
        $resources = Resource::all();
        $count = 0;

        foreach ($resources as $resource) {
            $resource->produce();
            $count++;
        }

        $this->info("Produced resources for {$count} territories");

        // 建設キューを進行
        $queues = ConstructionQueue::all();
        $constructionCount = 0;

        foreach ($queues as $queue) {
            $queue->progressTurn();
            $constructionCount++;
        }

        if ($constructionCount > 0) {
            $this->info("Progressed {$constructionCount} construction queues");
        }

        $this->info("Next turn at: {$gameTurn->next_turn_at}");

        return Command::SUCCESS;
    }
}
