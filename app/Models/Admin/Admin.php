<?php

namespace App\Models\Admin;

use Filament\Models\Contracts\FilamentUser;
use Filament\Models\Contracts\HasAvatar;
use Filament\Panel;
use Illuminate\Auth\Passwords\CanResetPassword;
use Illuminate\Contracts\Auth\CanResetPassword as CanResetPasswordContract;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Gate;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\Permission\Traits\HasRoles;

class Admin extends Authenticatable implements CanResetPasswordContract, FilamentUser, HasAvatar, HasMedia
{
    use CanResetPassword, HasFactory, InteractsWithMedia, Notifiable, SoftDeletes;
    use HasRoles;

    protected $table = 'admins';

    protected $guard_name = 'admin';

    protected static function newFactory()
    {
        return \Database\Factories\AdminFactory::new();
    }

    protected $guarded = [];

    protected $appends = ['avatar_url'];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
        ];
    }

    public function getFilamentAvatarUrl(): ?string
    {
        return $this->getFirstMediaUrl('profile');
    }

    /**
     * Check if admin can access Filament panel
     */
    public function canAccessPanel(Panel $panel): bool
    {
        // Only allow access to admin panel
        if ($panel->getId() !== 'admin') {
            return false;
        }

        // Check if admin is active
        if (! $this->is_active) {
            return false;
        }

        // Allow super_admin role to access everything
        if ($this->hasRole('super_admin')) {
            return true;
        }

        // For other admins, they must have at least one role assigned
        // Filament Shield will handle the specific permissions
        return $this->roles()->exists();
    }

    /**
     * Register media collections
     */
    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('profile')
            ->useDisk('public')
            ->singleFile()
            ->acceptsMimeTypes(['image/jpeg', 'image/jpg', 'image/png', 'image/gif', 'image/webp'])
            ->useFallbackUrl('/default/product-placeholder.png')
            ->useFallbackPath(public_path('/default/product-placeholder.png'));
    }

    /**
     * Handle avatar_url upload via setter for Breezy compatibility
     */
    public function setAvatarUrlAttribute($value): void
    {
        if (empty($value)) {
            return;
        }

        $this->addMediaFromDisk($value, 'public')->toMediaCollection('profile');
    }

    /**
     * Get avatar_url attribute for form hydration
     */
    public function getAvatarUrlAttribute(): ?string
    {
        $media = $this->getFirstMedia('profile');
        if (! $media) {
            return null;
        }

        return $media->id.'/'.$media->file_name;
    }

    /**
     * Scope to filter active admins
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    protected function gate(): void
    {
        Gate::define('viewTelescope', function (Admin $admin) {
            return in_array($admin->email, [
                'admin@admin.com',
            ]);
        });
    }
}
