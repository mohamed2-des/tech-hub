<?php

namespace App\Models\User;

// use Illuminate\Contracts\Auth\MustVerifyEmail;

use Filament\Panel;
use App\Enums\User\RoleEnum;
use App\Core\Traits\Filterable;
use Laravel\Sanctum\HasApiTokens;
use Spatie\MediaLibrary\HasMedia;
use Spatie\Permission\Traits\HasRoles;
use Illuminate\Notifications\Notifiable;
use Spatie\Translatable\HasTranslations;
use Filament\Models\Contracts\FilamentUser;
use Spatie\MediaLibrary\InteractsWithMedia;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable implements FilamentUser, HasMedia
{
    use HasFactory, Notifiable, HasTranslations, Filterable, InteractsWithMedia, SoftDeletes;
    use HasApiTokens;
    use HasRoles;

    protected static function newFactory()
    {
        return \Database\Factories\UserFactory::new();
    }

    protected $guarded = [];


    protected $hidden = [
        'password',
        'remember_token',
    ];


    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'otp' => 'integer',
        ];
    }

    public function canAccessPanel(Panel $panel): bool
    {
        // Check if user is active
        if (!$this->is_active) {
            return false;
        }

        // Check if user is admin type
        if ($this->type !== RoleEnum::ADMIN->value) {
            return false;
        }

        // Allow super_admin role to access everything
        if ($this->hasRole('super_admin')) {
            return true;
        }

        // For other users, they must have at least one role assigned
        // Filament Shield will handle the specific permissions
        return $this->roles()->exists();
    }



    public function city()
    {
        return $this->belongsTo(\App\Models\City\City::class, 'city_id');
    }

}
