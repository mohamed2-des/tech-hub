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
        Schema::create('onboardings', function (Blueprint $table) {
            $table->id();
            $table->json('title'); // Translatable: AR/EN
            $table->json('description'); // Translatable: AR/EN
            $table->integer('order'); // Unique order for drag-drop
            $table->tinyInteger('is_active')->default(1);
            $table->tinyInteger('type')->default(1);
            $table->timestamps();

            // Index for ordering
            $table->index('order');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('onboardings');
    }
};
