<?php

namespace App\Models\User;

// use Illuminate\Contracts\Auth\MustVerifyEmail;

use Filament\Panel;
use App\Models\Cart\Cart;
use App\Models\Chat\Chat;
use App\Enums\User\RoleEnum;
use App\Core\Traits\Filterable;
use App\Models\Rating\Rating;
use Laravel\Sanctum\HasApiTokens;
use Spatie\MediaLibrary\HasMedia;
use Bavix\Wallet\Traits\HasWallet;
use Bavix\Wallet\Interfaces\Wallet;
use App\Models\Technician\Technician;
use Spatie\Permission\Traits\HasRoles;
use Illuminate\Notifications\Notifiable;
use Spatie\Translatable\HasTranslations;
use Filament\Models\Contracts\FilamentUser;
use Spatie\MediaLibrary\InteractsWithMedia;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\SystemNotification\SystemNotification;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable implements FilamentUser, HasMedia, Wallet
{
    use HasFactory, Notifiable, HasTranslations, Filterable, InteractsWithMedia, SoftDeletes;
    use HasApiTokens;
    use HasRoles;
    use HasWallet;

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


    public function ratings()
    {
        return $this->hasMany(\App\Models\Rating\Rating::class, 'rated_user_id');
    }

    public function canAccessChat($chat_id)
    {
        $chat = Chat::find($chat_id);
        if (!$chat) {
            return false;
        }
        if ($this->type == RoleEnum::CLIENT->value && $chat->user_id == $this->id) {
            return true;
        }
       
        if ($this->type == RoleEnum::ADMIN->value) {
            return true;
        }
        return false;
    }

    public function receivedRatings()
    {
        return $this->hasMany(Rating::class, 'rated_user_id');
    }
}
