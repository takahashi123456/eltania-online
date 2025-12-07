<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('resources', function (Blueprint $table) {
            $table->id();
            $table->foreignId('territory_id')->constrained()->onDelete('cascade');

            // 資源
            $table->integer('food')->default(1000);
            $table->integer('wood')->default(500);
            $table->integer('gold')->default(300);
            $table->integer('stone')->default(200);

            // 生産量(1ターンあたり)
            $table->integer('food_production')->default(10);
            $table->integer('wood_production')->default(5);
            $table->integer('gold_production')->default(3);
            $table->integer('stone_production')->default(2);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('resources');
    }
};
