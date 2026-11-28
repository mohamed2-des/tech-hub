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
        Schema::table('loyalty_points', function (Blueprint $table) {
            $table->string('pointable_type')->nullable()->change();
            $table->unsignedBigInteger('pointable_id')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('loyalty_points', function (Blueprint $table) {
            $table->string('pointable_type')->nullable(false)->change();
            $table->unsignedBigInteger('pointable_id')->nullable(false)->change();
        });
    }
};
