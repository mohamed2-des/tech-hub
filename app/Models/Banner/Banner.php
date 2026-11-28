<?php

namespace App\Models\Banner;

use App\Models\Acution\Auction;
use App\Models\BaseModel;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Banner extends BaseModel
{
    public const TYPE_LINK = 1;

    public const TYPE_AUCTION = 2;

    protected $fillable = [
        'name',
        'type',
        'link',
        'action_id',
        'order_column',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'order_column' => 'integer',
        'type' => 'integer',
        'action_id' => 'integer',
    ];

    public function auction(): BelongsTo
    {
        return $this->belongsTo(Auction::class, 'action_id');
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('banner_image')
            ->useDisk('public')
            ->singleFile();
    }
}
