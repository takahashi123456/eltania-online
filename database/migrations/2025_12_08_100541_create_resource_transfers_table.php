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
        Schema::create('resource_transfers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('from_territory_id')->constrained('territories')->onDelete('cascade');
            $table->foreignId('to_territory_id')->constrained('territories')->onDelete('cascade');
            $table->integer('food')->default(0);
            $table->integer('wood')->default(0);
            $table->integer('gold')->default(0);
            $table->integer('stone')->default(0);
            $table->enum('status', ['pending', 'completed', 'cancelled'])->default('pending');
            $table->integer('turns_remaining')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('resource_transfers');
    }
};
