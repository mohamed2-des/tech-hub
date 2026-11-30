<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('rss_feeds', function (Blueprint $table) {
            $table->unsignedTinyInteger('last_sync_status')->nullable()->after('last_fetched_at')->comment('1=success, 2=failed');
            $table->text('last_sync_error')->nullable()->after('last_sync_status');
            $table->unsignedSmallInteger('last_imported_count')->nullable()->after('last_sync_error');
        });
    }

    public function down(): void
    {
        Schema::table('rss_feeds', function (Blueprint $table) {
            $table->dropColumn(['last_sync_status', 'last_sync_error', 'last_imported_count']);
        });
    }
};
