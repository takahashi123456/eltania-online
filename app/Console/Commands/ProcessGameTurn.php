<?php

namespace App\Console\Commands;

use App\Models\Character;
use App\Models\ConstructionQueue;
use App\Models\GameTurn;
use App\Models\Resource;
use App\Models\ResourceTransfer;
use App\Models\TrainingQueue;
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

        // 訓練キューを進行
        $trainingQueues = TrainingQueue::all();
        $trainingCount = 0;

        foreach ($trainingQueues as $queue) {
            $queue->progressTurn();
            $trainingCount++;
        }

        if ($trainingCount > 0) {
            $this->info("Progressed {$trainingCount} training queues");
        }

        // 資源輸送を進行
        $transfers = ResourceTransfer::where('status', 'pending')->get();
        $transferCount = 0;

        foreach ($transfers as $transfer) {
            $transfer->progressTurn();
            $transferCount++;
        }

        if ($transferCount > 0) {
            $this->info("Progressed {$transferCount} resource transfers");
        }

        // 全キャラクターのHP/MPを20%回復
        $characters = Character::all();
        $healedCount = 0;

        foreach ($characters as $character) {
            $hpRecovery = (int) ceil($character->max_hp * 0.2);
            $mpRecovery = (int) ceil($character->max_mp * 0.2);

            $character->hp = min($character->hp + $hpRecovery, $character->max_hp);
            $character->mp = min($character->mp + $mpRecovery, $character->max_mp);
            $character->save();

            $healedCount++;
        }

        if ($healedCount > 0) {
            $this->info("Recovered HP/MP for {$healedCount} characters");
        }

        $this->info("Next turn at: {$gameTurn->next_turn_at}");

        return Command::SUCCESS;
    }
}
