<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('facility_types', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique(); // 'farm', 'lumber_mill', etc.
            $table->string('name'); // '農場', '伐採所', etc.
            $table->text('description');
            $table->string('icon')->default('🏢'); // 絵文字アイコン

            // 建設コスト(レベル1)
            $table->integer('base_cost_food')->default(0);
            $table->integer('base_cost_wood')->default(0);
            $table->integer('base_cost_gold')->default(0);
            $table->integer('base_cost_stone')->default(0);
            $table->integer('base_construction_turns')->default(1); // 建設ターン数

            // 生産ボーナス
            $table->integer('food_production')->default(0);
            $table->integer('wood_production')->default(0);
            $table->integer('gold_production')->default(0);
            $table->integer('stone_production')->default(0);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('facility_types');
    }
};
