<?php

namespace App\Models\Faq;

use App\Models\BaseModel;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Faq extends BaseModel
{
    use HasFactory;

    protected $translatable = ['question', 'answer'];

    protected $fillable = [
        'question',
        'answer',
        'order',
        'is_active',
    ];

    protected $hidden = [];

    protected function casts(): array
    {
        return [
            'question' => 'array',
            'answer' => 'array',
            'order' => 'integer',
            'is_active' => 'boolean',
        ];
    }
}

