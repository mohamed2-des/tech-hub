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
        Schema::create('chats', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('provider_id');
            // $table->morphs('reservation');
            $table->unsignedBigInteger('reservationable_id');
            $table->unsignedBigInteger('reservationable_type'); // intger to match morphMap keys and optimize indexing
            $table->boolean('is_banned')->default(false);
            $table->timestamp('banned_at')->nullable();
            $table->boolean('locked')->default(false);
            $table->timestamps();
        });


        Schema::table('chats', function (Blueprint $table) {
            $table->foreign('user_id')
                ->references('id')->on('users')
                ->cascadeOnDelete()->cascadeOnUpdate();
            $table->foreign('provider_id')
                ->references('id')->on('users')
                ->cascadeOnDelete()->cascadeOnUpdate();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('chats');
    }
};
