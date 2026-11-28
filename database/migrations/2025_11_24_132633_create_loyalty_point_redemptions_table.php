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
        Schema::create('loyalty_point_redemptions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('redemption_id')
                ->constrained('loyalty_points')
                ->onDelete('cascade')
                ->comment('The redemption record (type 2)');
            $table->foreignId('earning_id')
                ->constrained('loyalty_points')
                ->onDelete('cascade')
                ->comment('The earning record (type 1) that was redeemed');
            $table->integer('points_redeemed')
                ->comment('Number of points redeemed from this earning record');
            $table->timestamps();
            
            $table->unique(['redemption_id', 'earning_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('loyalty_point_redemptions');
    }
};
