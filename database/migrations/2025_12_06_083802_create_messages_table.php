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
        Schema::create('messages', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('sender_id');
            $table->unsignedBigInteger('chat_id');
            $table->text('message')->nullable();
            $table->boolean('is_provider')->default(0);
            $table->timestamps();
        });




        Schema::table('messages', function (Blueprint $table) {
            $table->foreign('chat_id')
                ->references('id')->on('chats')
                ->restrictOnDelete()->restrictOnUpdate();
            $table->foreign('sender_id')
                ->references('id')->on('users')
                ->cascadeOnDelete()->cascadeOnUpdate();
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('messages');
    }
};
