<?php

namespace App\Models\Comment;

use App\Enums\Comment\CommentReportStatusEnum;
use App\Models\Article\Article;
use App\Models\BaseModel;
use App\Models\CommentReport\CommentReport;
use App\Models\User\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * A reader's comment on an article. Replies are one level deep: a reply's parent is always
 * a top-level comment. A deleted comment that still has replies is shown as "deleted".
 */
class Comment extends BaseModel
{
    use SoftDeletes;

    public const BODY_MIN = 2;

    public const BODY_MAX = 2000;

    protected $fillable = [
        'article_id',
        'user_id',
        'parent_id',
        'body',
        'edited_at',
    ];

    protected function casts(): array
    {
        return [
            'edited_at' => 'datetime',
        ];
    }

    public function article(): BelongsTo
    {
        return $this->belongsTo(Article::class);
    }

    /** The author; deleted readers stay attached so their comments can read "deleted reader". */
    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id')->withTrashed();
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(self::class, 'parent_id');
    }

    public function replies(): HasMany
    {
        return $this->hasMany(self::class, 'parent_id');
    }

    public function reports(): HasMany
    {
        return $this->hasMany(CommentReport::class);
    }

    public function pendingReports(): HasMany
    {
        return $this->reports()->where('status', CommentReportStatusEnum::PENDING->value);
    }

    public function scopeTopLevel(Builder $query): Builder
    {
        return $query->whereNull('parent_id');
    }

    public function isReply(): bool
    {
        return $this->parent_id !== null;
    }
}
