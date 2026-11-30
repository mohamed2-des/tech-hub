<?php

namespace App\Models\ArticleCategory;

use App\Models\Article\Article;
use App\Models\BaseModel;
use App\Models\RssFeed\RssFeed;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ArticleCategory extends BaseModel
{
    protected $translatable = ['name'];

    protected $fillable = [
        'name',
        'slug',
        'order',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'order' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function articles(): HasMany
    {
        return $this->hasMany(Article::class);
    }

    public function feeds(): HasMany
    {
        return $this->hasMany(RssFeed::class);
    }

    /** A category still used by articles or feeds must not be deleted (both require a category). */
    public function isInUse(): bool
    {
        return $this->articles()->exists() || $this->feeds()->exists();
    }
}
