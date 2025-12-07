<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GameTurn extends Model
{
    use HasFactory;

    protected $fillable = [
        'turn_number',
        'last_turn_at',
        'next_turn_at',
    ];

    protected $casts = [
        'last_turn_at' => 'datetime',
        'next_turn_at' => 'datetime',
    ];

    // 次のターン時刻を計算
    public static function calculateNextTurnTime(?Carbon $from = null): Carbon
    {
        $now = $from ?? now();
        $minute = $now->minute;

        if ($minute < 30) {
            // 次は30分
            return $now->copy()->minute(30)->second(0);
        } else {
            // 次は次の時間の00分
            return $now->copy()->addHour()->minute(0)->second(0);
        }
    }

    // 現在のゲームターンを取得または作成
    public static function current(): self
    {
        $turn = self::first();

        if (! $turn) {
            $turn = self::create([
                'turn_number' => 0,
                'last_turn_at' => now(),
                'next_turn_at' => self::calculateNextTurnTime(),
            ]);
        }

        return $turn;
    }

    // ターンを進める
    public function advance(): void
    {
        $this->turn_number++;
        $this->last_turn_at = now();
        $this->next_turn_at = self::calculateNextTurnTime();
        $this->save();
    }
}
