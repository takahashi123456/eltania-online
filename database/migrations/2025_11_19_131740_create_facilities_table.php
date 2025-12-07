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
        Schema::create('facilities', function (Blueprint $table) {
            $table->id();
            $table->foreignId('territory_id')->constrained()->onDelete('cascade');
            $table->foreignId('facility_type_id')->constrained()->onDelete('cascade');
            $table->integer('level')->default(1);
            $table->timestamps();

            // 1つの領地に同じ種類の施設は1つまで
            $table->unique(['territory_id', 'facility_type_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('facilities');
    }
};
