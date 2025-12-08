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
        Schema::table('dungeon_explorations', function (Blueprint $table) {
            $table->string('direction', 10)->default('north')->after('position_y');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('dungeon_explorations', function (Blueprint $table) {
            $table->dropColumn('direction');
        });
    }
};
