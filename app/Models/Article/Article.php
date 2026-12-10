<?php

namespace App\Models\Article;

use App\Models\Article\Traits\CalculatesReadingTime;
use App\Models\ArticleCategory\ArticleCategory;
use App\Models\BaseModel;
use App\Models\Comment\Comment;
use App\Models\RssFeed\RssFeed;
use App\Models\User\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Article extends BaseModel
{
    use CalculatesReadingTime, SoftDeletes;

    protected $translatable = ['title', 'excerpt', 'body'];

    protected $fillable = [
        'title',
        'excerpt',
        'body',
        'slug',
        'article_category_id',
        'rss_feed_id',
        'source',
        'source_name',
        'source_url',
        'image_url',
        'reading_minutes',
        'lang',
        'is_featured',
        'is_active',
        'published_at',
    ];

    protected function casts(): array
    {
        return [
            'source' => 'integer',
            'lang' => 'integer',
            'reading_minutes' => 'integer',
            'is_featured' => 'boolean',
            'is_active' => 'boolean',
            'published_at' => 'datetime',
        ];
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('cover')
            ->useDisk('public')
            ->singleFile()
            ->acceptsMimeTypes(['image/jpeg', 'image/jpg', 'image/png', 'image/webp']);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(ArticleCategory::class, 'article_category_id');
    }

    public function feed(): BelongsTo
    {
        return $this->belongsTo(RssFeed::class, 'rss_feed_id');
    }

    /** Readers who liked the article. */
    public function likers(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'article_likes')->withTimestamps();
    }

    /** Readers who saved the article to their library. */
    public function savers(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'bookmarks')->withTimestamps();
    }

    public function comments(): HasMany
    {
        return $this->hasMany(Comment::class);
    }

    /** Like and comment counts shown on story rows and the article page (deleted comments excluded). */
    public function scopeWithEngagementCounts(Builder $query): Builder
    {
        return $query->withCount(['likers as likes_count', 'comments']);
    }

    /**
     * The signed-in reader's like/bookmark state on each row (viewer_liked, viewer_bookmarked),
     * so story cards can show and toggle it. No-op for guests.
     */
    public function scopeWithViewerFlags(Builder $query, ?User $viewer): Builder
    {
        if (! $viewer) {
            return $query;
        }

        return $query->withExists([
            'likers as viewer_liked' => fn (Builder $q) => $q->whereKey($viewer->getKey()),
            'savers as viewer_bookmarked' => fn (Builder $q) => $q->whereKey($viewer->getKey()),
        ]);
    }

    /** Published = active and its publish time has come. */
    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_active', true)
            ->where(fn (Builder $q) => $q->whereNull('published_at')->orWhere('published_at', '<=', now()));
    }

    /** Uploaded cover first, then the remote image of an RSS item. */
    public function getCoverUrlAttribute(): ?string
    {
        return $this->getFirstMediaUrl('cover') ?: $this->image_url;
    }
}
