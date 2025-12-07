<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote')->hourly();

// ゲームターン処理を30分ごとに実行
Schedule::command('game:process-turn')
    ->cron('0,30 * * * *')  // 毎時0分と30分に実行
    ->withoutOverlapping();
