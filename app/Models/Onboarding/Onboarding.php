<?php

namespace App\Models\Onboarding;

use App\Models\BaseModel;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class Onboarding extends BaseModel implements HasMedia
{
    use InteractsWithMedia;

    protected $table = 'onboardings';

    public $translatable = ['title', 'description'];

    const TYPE_CLIENT = 1;

    const TYPE_PROVIDER = 2;

    protected $fillable = [
        'title',
        'description',
        'order',
        'is_active',
        'type',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'order' => 'integer',
            'type' => 'integer',
        ];
    }

    /**
     * Register media collections
     */
    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('onboarding')
            ->useDisk('public')
            ->singleFile()
            ->acceptsMimeTypes(['image/jpeg', 'image/jpg', 'image/png', 'image/gif', 'image/webp']);
    }

    /**
     * Scope to get only active onboardings
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope to get onboardings ordered by order column
     */
    public function scopeOrdered($query)
    {
        return $query->orderBy('order', 'asc');
    }

    /**
     * Scope to filter onboardings by type
     */
    public function scopeByType($query, $type)
    {
        return $query->where('type', $type);
    }

    /**
     * Get the image URL
     */
    public function getImageUrlAttribute(): ?string
    {
        return $this->getFirstMediaUrl('onboarding');
    }
}
