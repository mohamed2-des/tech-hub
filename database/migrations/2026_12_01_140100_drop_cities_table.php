<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Readers have no city: the table belonged to the rental template. */
return new class extends Migration
{
    public function up(): void
    {
        Schema::dropIfExists('cities');
    }

    public function down(): void
    {
        Schema::create('cities', function (Blueprint $table) {
            $table->id();
            $table->json('name');
            $table->timestamps();
        });
    }
};
