<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Filament\Models\Contracts\FilamentUser;
use Filament\Models\Contracts\HasAvatar;
use Filament\Models\Contracts\HasName;
use Filament\Panel;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

#[Fillable(['name', 'email', 'phone', 'avatar_path', 'password', 'role', 'business_id', 'is_active', 'last_login_at'])]
#[Hidden(['password', 'remember_token', 'pin_hash'])]
class User extends Authenticatable implements FilamentUser, HasAvatar, HasName, MustVerifyEmail
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
            'last_login_at' => 'datetime',
        ];
    }

    public const ROLE_OWNER = 'merchant';

    public const ROLE_COLLABORATOR = 'collaborator';

    public function isOwner(): bool
    {
        return $this->role === self::ROLE_OWNER;
    }

    public function isCollaborator(): bool
    {
        return $this->role === self::ROLE_COLLABORATOR;
    }

    public function setPin(string $pin): void
    {
        $this->forceFill(['pin_hash' => Hash::make($pin)])->save();
    }

    public function pinMatches(string $pin): bool
    {
        return filled($this->pin_hash) && Hash::check($pin, $this->pin_hash);
    }

    public function business(): BelongsTo
    {
        return $this->belongsTo(Business::class);
    }

    public function redemptions(): HasMany
    {
        return $this->hasMany(Redemption::class, 'redeemed_by');
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isSupport(): bool
    {
        return $this->role === 'support';
    }

    public function canAccessAdmin(): bool
    {
        return $this->is_active && ($this->isAdmin() || $this->isSupport());
    }

    public function canAccessPanel(Panel $panel): bool
    {
        if (! $this->is_active) {
            return false;
        }

        if ($panel->getId() === 'admin') {
            return $this->canAccessAdmin();
        }

        if ($panel->getId() === 'negocio') {
            if ($this->isCollaborator()) {
                return $this->business?->isApproved() ?? false;
            }

            return $this->isOwner();
        }

        return false;
    }

    public function getFilamentName(): string
    {
        return $this->name;
    }

    /**
     * Personal profile photo only — the business logo is a separate, public asset.
     */
    public function getFilamentAvatarUrl(): ?string
    {
        if (! $this->avatar_path) {
            return null;
        }

        if (str_starts_with($this->avatar_path, 'http://') || str_starts_with($this->avatar_path, 'https://') || str_starts_with($this->avatar_path, 'data:')) {
            return $this->avatar_path;
        }

        return Storage::disk('public')->url($this->avatar_path);
    }
}
