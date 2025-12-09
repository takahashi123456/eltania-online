<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Battle extends Model
{
    use HasFactory;

    protected $fillable = [
        'character_id',
        'monster_type_id',
        'character_current_hp',
        'character_max_hp',
        'character_current_mp',
        'character_max_mp',
        'monster_current_hp',
        'monster_max_hp',
        'turn',
        'status',
        'source',
        'log',
        'gold_earned',
        'experience_earned',
    ];

    protected $casts = [
        'log' => 'array',
    ];

    /**
     * バトルを行うキャラクターへのリレーション
     */
    public function character(): BelongsTo
    {
        return $this->belongsTo(Character::class);
    }

    /**
     * 戦うモンスタータイプへのリレーション
     */
    public function monsterType(): BelongsTo
    {
        return $this->belongsTo(MonsterType::class);
    }

    /**
     * プレイヤーの攻撃処理
     */
    public function playerAttack(): void
    {
        $character = $this->character;
        $monsterType = $this->monsterType;

        // 装備込みのステータスを取得
        $totalStats = $character->getTotalStats();

        // ダメージ計算（攻撃力 - 防御力の半分）
        $damage = max(1, $totalStats['attack'] - floor($monsterType->defense / 2));

        // モンスターのHPを減らす
        $this->monster_current_hp = max(0, $this->monster_current_hp - $damage);

        // ログに記録
        $log = $this->log ?? [];
        $log[] = [
            'turn' => $this->turn,
            'action' => 'player_attack',
            'damage' => $damage,
            'monster_hp' => $this->monster_current_hp,
        ];
        $this->log = $log;

        $this->save();
    }

    /**
     * プレイヤーの魔法使用処理
     */
    public function playerUseMagic(Skill $skill): void
    {
        $character = $this->character;
        $monsterType = $this->monsterType;

        // 装備込みのステータスを取得
        $totalStats = $character->getTotalStats();

        // MPが足りない場合は処理しない
        if ($this->character_current_mp < $skill->mp_cost) {
            $log = $this->log ?? [];
            $log[] = [
                'turn' => $this->turn,
                'action' => 'player_magic_failed',
                'skill_name' => $skill->name,
                'message' => 'MPが足りません',
            ];
            $this->log = $log;
            $this->save();
            return;
        }

        // MPを消費
        $this->character_current_mp -= $skill->mp_cost;

        if ($skill->type === 'attack') {
            // 攻撃魔法の場合（装備込みの魔法攻撃力を使用）
            $damage = max(1, $totalStats['magic_attack'] * $skill->power_multiplier - floor($monsterType->defense / 2));
            $this->monster_current_hp = max(0, $this->monster_current_hp - $damage);

            // ログに記録
            $log = $this->log ?? [];
            $log[] = [
                'turn' => $this->turn,
                'action' => 'player_magic_attack',
                'skill_name' => $skill->name,
                'damage' => $damage,
                'mp_used' => $skill->mp_cost,
                'monster_hp' => $this->monster_current_hp,
            ];
            $this->log = $log;
        } elseif ($skill->type === 'heal') {
            // 回復魔法の場合
            $healAmount = (int) ($this->character_max_hp * ($skill->heal_percentage / 100));
            $this->character_current_hp = min($this->character_max_hp, $this->character_current_hp + $healAmount);

            // ログに記録
            $log = $this->log ?? [];
            $log[] = [
                'turn' => $this->turn,
                'action' => 'player_heal',
                'skill_name' => $skill->name,
                'heal_amount' => $healAmount,
                'mp_used' => $skill->mp_cost,
                'character_hp' => $this->character_current_hp,
            ];
            $this->log = $log;
        }

        $this->save();
    }

    /**
     * モンスターの攻撃処理
     */
    public function monsterAttack(): void
    {
        $character = $this->character;
        $monsterType = $this->monsterType;

        // 装備込みのステータスを取得
        $totalStats = $character->getTotalStats();

        // ダメージ計算（攻撃力 - 防御力の半分）（装備込みの防御力を使用）
        $damage = max(1, $monsterType->attack - floor($totalStats['defense'] / 2));

        // キャラクターのHPを減らす
        $this->character_current_hp = max(0, $this->character_current_hp - $damage);

        // ログに記録
        $log = $this->log ?? [];
        $log[] = [
            'turn' => $this->turn,
            'action' => 'monster_attack',
            'damage' => $damage,
            'character_hp' => $this->character_current_hp,
        ];
        $this->log = $log;

        $this->save();
    }

    /**
     * 戦闘終了判定
     * プレイヤーまたはモンスターのHPが0以下になったら終了
     */
    public function isFinished(): bool
    {
        if ($this->character_current_hp <= 0) {
            $this->status = 'monster_win';
            $this->save();
            return true;
        }

        if ($this->monster_current_hp <= 0) {
            $this->status = 'player_win';
            $this->save();
            return true;
        }

        return false;
    }

    /**
     * 勝利時の報酬処理
     * プレイヤーが勝利した場合にゴールドと経験値を付与
     */
    public function processRewards(): void
    {
        if ($this->status !== 'player_win') {
            return;
        }

        $character = $this->character;
        $monsterType = $this->monsterType;

        // ランダムなゴールドを取得
        $gold = $monsterType->getRandomGold();
        $this->gold_earned = $gold;

        // 経験値を取得
        $experience = $monsterType->experience;
        $this->experience_earned = $experience;

        // キャラクターに報酬を付与
        $character->experience += $experience;

        // レベルアップチェック（100経験値ごとにレベルアップ）
        $levelUps = 0;
        while ($character->experience >= $character->level * 100) {
            $character->experience -= $character->level * 100;
            $character->level += 1;
            $levelUps++;

            // ステータスを成長させる
            $this->levelUpCharacter($character);
        }

        $character->save();

        // ログに記録
        $log = $this->log ?? [];
        $log[] = [
            'action' => 'rewards',
            'gold' => $gold,
            'experience' => $experience,
            'level_ups' => $levelUps,
        ];
        $this->log = $log;

        $this->save();
    }

    /**
     * キャラクターのレベルアップ処理
     */
    private function levelUpCharacter(Character $character): void
    {
        $character->max_hp = (int) ($character->max_hp * $character->hp_growth);
        $character->max_mp = (int) ($character->max_mp * $character->mp_growth);
        $character->attack = (int) ($character->attack * $character->attack_growth);
        $character->magic_attack = (int) ($character->magic_attack * $character->magic_attack_growth);
        $character->defense = (int) ($character->defense * $character->defense_growth);
        $character->speed = (int) ($character->speed * $character->speed_growth);

        // HPとMPを全回復
        $character->hp = $character->max_hp;
        $character->mp = $character->max_mp;
    }
}
