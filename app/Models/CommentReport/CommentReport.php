<?php

namespace App\Models\CommentReport;

use App\Models\Admin\Admin;
use App\Models\BaseModel;
use App\Models\Comment\Comment;
use App\Models\User\User;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/** A reader's report on a comment, reviewed by an admin (pending → dismissed or removed). */
class CommentReport extends BaseModel
{
    public const NOTE_MAX = 500;

    protected $fillable = [
        'comment_id',
        'user_id',
        'reason',
        'note',
        'status',
        'resolved_by',
        'resolved_at',
    ];

    protected function casts(): array
    {
        return [
            'reason' => 'integer',
            'status' => 'integer',
            'resolved_at' => 'datetime',
        ];
    }

    /** The reported comment, even after it was removed. */
    public function comment(): BelongsTo
    {
        return $this->belongsTo(Comment::class)->withTrashed();
    }

    public function reporter(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id')->withTrashed();
    }

    public function resolver(): BelongsTo
    {
        return $this->belongsTo(Admin::class, 'resolved_by');
    }
}
