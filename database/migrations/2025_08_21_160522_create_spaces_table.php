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
        Schema::create('spaces', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // e.g. "Table 1", "Room A"
            $table->string('type'); // e.g. desk, chair, room
            $table->integer('capacity'); // how many people
            $table->decimal('price_per_hour', 8, 2); // price
            $table->boolean('has_internet')->default(false);
            $table->boolean('has_ac')->default(false);
            $table->boolean('has_cafe')->default(false);
            $table->enum('status', ['available', 'booked'])->default('available');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('spaces');
    }
};
