<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('articles', function (Blueprint $table) {
            $table->id();
            $table->json('title');
            $table->json('excerpt');
            $table->json('body')->nullable()->comment('null for RSS items: summary + source link only');
            $table->string('slug')->unique();
            $table->foreignId('article_category_id')->nullable()->constrained('article_categories')->nullOnDelete();
            $table->foreignId('rss_feed_id')->nullable()->constrained('rss_feeds')->nullOnDelete();
            $table->unsignedTinyInteger('source')->default(1)->comment('1=manual, 2=rss');
            $table->string('source_name')->nullable();
            $table->string('source_url', 700)->nullable()->unique()->comment('original link; dedupes RSS imports');
            $table->string('image_url', 1000)->nullable()->comment('remote cover for RSS items');
            $table->unsignedSmallInteger('reading_minutes')->nullable();
            $table->unsignedTinyInteger('lang')->default(1)->comment('1=ar, 2=en');
            $table->boolean('is_featured')->default(false);
            $table->boolean('is_active')->default(true);
            $table->timestamp('published_at')->nullable();
            $table->timestamps();

            $table->index(['is_active', 'published_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('articles');
    }
};
