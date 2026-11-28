<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {

    public function up()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->foreign('city_id')
                ->references('id')->on('cities')
                ->nullOnDelete()->nullOnUpdate();
        });


    }


    public function down()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['city_id']);
        });

        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['zone_id']);
        });
    }
};
