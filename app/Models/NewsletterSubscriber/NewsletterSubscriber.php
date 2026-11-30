<?php

namespace App\Models\NewsletterSubscriber;

use App\Models\BaseModel;

class NewsletterSubscriber extends BaseModel
{
    protected $fillable = [
        'email',
        'lang',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'lang' => 'integer',
            'is_active' => 'boolean',
        ];
    }
}
