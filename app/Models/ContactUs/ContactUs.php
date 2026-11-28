<?php

namespace App\Models\ContactUs;

use App\Models\BaseModel;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ContactUs extends BaseModel
{
    use HasFactory;

    protected $fillable = [
        'name',
        'email',
        'phone',
        'subject',
        'message',
        'is_read',
    ];

    protected $hidden = [];

    protected function casts(): array
    {
        return [
            'is_read' => 'boolean',
        ];
    }
}

