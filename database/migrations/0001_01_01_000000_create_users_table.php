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
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('email')->nullable()->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password')->nullable();
            $table->rememberToken();
			$table->tinyInteger('type')->default(1);
            $table->text('fcm_token')->nullable();
            $table->string('name')->nullable();
			$table->string('phone')->unique();
			$table->bigInteger('city_id')->unsigned()->nullable();
			$table->decimal('lat', 10,2)->nullable();
			$table->decimal('long', 10,2)->nullable();
			$table->string('location')->nullable();
            $table->integer('average_rating')->default(0);
            $table->integer('ratings_count')->default(0);
			$table->string('otp')->nullable();
			$table->datetime('otp_expire_at')->nullable();
			$table->tinyInteger('lang')->nullable();
			$table->tinyInteger('is_active')->default(1);
            $table->tinyInteger('is_notify')->default(1);
            // $table->integer('loyalty_points_balance')->default(0)->after('is_active');
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });

        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('sessions');
    }
};
