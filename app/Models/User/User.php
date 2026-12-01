<?php

namespace App\Models\User;

use App\Core\Traits\Filterable;
use App\Enums\Shared\LangEnum;
use App\Models\Article\Article;
use App\Models\ArticleCategory\ArticleCategory;
use App\Models\Comment\Comment;
use App\Notifications\Reader\ResetReaderPassword;
use App\Notifications\Reader\VerifyReaderEmail;
use Database\Factories\UserFactory;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Contracts\Translation\HasLocalePreference;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

/**
 * A reader of the web frontend. Signs in with email/password or Google;
 * dashboard staff are App\Models\Admin\Admin, not users.
 */
class User extends Authenticatable implements HasLocalePreference, HasMedia, MustVerifyEmail
{
    use Filterable, HasApiTokens, HasFactory, InteractsWithMedia, Notifiable, SoftDeletes;

    public const AVATAR_MAX_KB = 2048;

    protected static function newFactory()
    {
        return UserFactory::new();
    }

    protected $fillable = [
        'name',
        'email',
        'password',
        'google_id',
        'lang',
        'is_active',
        'email_verified_at',
    ];

    protected $hidden = [
        'password',
        'remember_token',
        'google_id',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'lang' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    /** Suspending a reader (is_active → false) signs them out everywhere, whichever screen did it. */
    protected static function booted(): void
    {
        static::updated(function (self $user): void {
            if ($user->wasChanged('is_active') && ! $user->is_active) {
                $user->tokens()->delete();
            }
        });
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('avatar')
            ->useDisk('public')
            ->singleFile()
            ->acceptsMimeTypes(['image/jpeg', 'image/jpg', 'image/png', 'image/webp']);
    }

    /** Categories the reader follows; they drive the "For you" feed. */
    public function interests(): BelongsToMany
    {
        return $this->belongsToMany(ArticleCategory::class, 'user_interests')->withTimestamps();
    }

    public function likedArticles(): BelongsToMany
    {
        return $this->belongsToMany(Article::class, 'article_likes')->withTimestamps();
    }

    /** "My Library": the reader's saved articles. */
    public function bookmarkedArticles(): BelongsToMany
    {
        return $this->belongsToMany(Article::class, 'bookmarks')->withTimestamps();
    }

    public function comments(): HasMany
    {
        return $this->hasMany(Comment::class);
    }

    public function getAvatarUrlAttribute(): ?string
    {
        return $this->getFirstMediaUrl('avatar') ?: null;
    }

    /** Mails (verification, password reset) are written in the reader's language. */
    public function preferredLocale(): string
    {
        return LangEnum::fromValue((int) ($this->lang ?: LangEnum::ARABIC->value))->toString();
    }

    public function sendEmailVerificationNotification(): void
    {
        $this->notify(new VerifyReaderEmail);
    }

    public function sendPasswordResetNotification(#[\SensitiveParameter] $token): void
    {
        $this->notify(new ResetReaderPassword($token));
    }
}
