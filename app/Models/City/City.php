<?php

namespace App\Models\City;

use App\Models\User\User;
use App\Models\BaseModel;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use \Illuminate\Database\Eloquent\Factories\Factory;    
use Database\Factories\CityFactory;
class City extends BaseModel
{
    use HasFactory;

    protected $translatable = ['name'];

    protected static function newFactory(): Factory
    {
        return CityFactory::new();
    }

    protected $fillable = [
        'name',
    ];

    protected $hidden = [];

    protected function casts(): array
    {
        return [];
    }

    public function users()
    {
        return $this->hasMany(User::class, 'city_id');
    }
}