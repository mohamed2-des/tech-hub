<?php

namespace App\Models\RssFeed;

use App\Models\Article\Article;
use App\Models\ArticleCategory\ArticleCategory;
use App\Models\BaseModel;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class RssFeed extends BaseModel
{
    protected $fillable = [
        'name',
        'url',
        'article_category_id',
        'lang',
        'is_active',
        'last_fetched_at',
        'last_sync_status',
        'last_sync_error',
        'last_imported_count',
    ];

    protected function casts(): array
    {
        return [
            'lang' => 'integer',
            'is_active' => 'boolean',
            'last_fetched_at' => 'datetime',
            'last_sync_status' => 'integer',
            'last_imported_count' => 'integer',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(ArticleCategory::class, 'article_category_id');
    }

    public function articles(): HasMany
    {
        return $this->hasMany(Article::class);
    }
}
