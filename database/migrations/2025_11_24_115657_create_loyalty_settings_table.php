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
        Schema::create('loyalty_settings', function (Blueprint $table) {
            $table->id();
            // earning rule  ( حساب المكسب ... كل قيمه فلوس فصادها كام نقطه )
            $table->integer('points_per_amount');
            $table->decimal('amount_unit');
            // Redemption Rule إمتي ياخد النقط 
            $table->decimal('monery_per_points');// ياخد فلوس قد على النقط دي بتاع ال unit 
            $table->integer('points_unit');// كل كم نقطه ياخد فلوس 
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('loyalty_settings');
    }
};
