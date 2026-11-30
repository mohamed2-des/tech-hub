<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Turns the rental template's users (phone + OTP, cities, ratings, FCM) into Tech Hub
 * readers who sign in with email/password or Google.
 */
return new class extends Migration
{
    private const LEGACY_COLUMNS = [
        'phone', 'city_id', 'lat', 'long', 'location', 'average_rating', 'ratings_count',
        'otp', 'otp_expire_at', 'fcm_token', 'type', 'is_notify',
    ];

    public function up(): void
    {
        // Template rows without an email cannot sign in anymore
        DB::table('users')->whereNull('email')->delete();

        $foreignKeys = collect(Schema::getForeignKeys('users'))->pluck('columns')->flatten();
        Schema::table('users', function (Blueprint $table) use ($foreignKeys) {
            if ($foreignKeys->contains('city_id')) {
                $table->dropForeign(['city_id']);
            }
        });

        $uniquePhone = collect(Schema::getIndexes('users'))->contains(fn ($index) => $index['columns'] === ['phone'] && $index['unique']);
        Schema::table('users', function (Blueprint $table) use ($uniquePhone) {
            if ($uniquePhone) {
                $table->dropUnique(['phone']);
            }
            $table->dropColumn(array_values(array_filter(self::LEGACY_COLUMNS, fn ($column) => Schema::hasColumn('users', $column))));
        });

        Schema::table('users', function (Blueprint $table) {
            $table->string('email')->nullable(false)->change();
            $table->string('google_id')->nullable()->unique()->after('password');
            $table->unsignedTinyInteger('lang')->default(1)->comment('1=ar, 2=en')->change();
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropUnique(['google_id']);
            $table->dropColumn('google_id');
            $table->string('email')->nullable()->change();
            $table->tinyInteger('lang')->nullable()->change();

            $table->tinyInteger('type')->default(1);
            $table->text('fcm_token')->nullable();
            $table->string('phone')->nullable();
            $table->unsignedBigInteger('city_id')->nullable();
            $table->decimal('lat', 10, 2)->nullable();
            $table->decimal('long', 10, 2)->nullable();
            $table->string('location')->nullable();
            $table->integer('average_rating')->default(0);
            $table->integer('ratings_count')->default(0);
            $table->string('otp')->nullable();
            $table->dateTime('otp_expire_at')->nullable();
            $table->tinyInteger('is_notify')->default(1);
        });
    }
};
