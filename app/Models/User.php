<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Filament\Auth\MultiFactor\App\Contracts\HasAppAuthentication;
use Filament\Auth\MultiFactor\App\Contracts\HasAppAuthenticationRecovery;
use Filament\Models\Contracts\FilamentUser;
use Filament\Models\Contracts\HasAvatar;
use Filament\Panel;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable implements FilamentUser, HasAppAuthentication, HasAppAuthenticationRecovery, HasAvatar
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected $guarded = ['id'];

    protected $hidden = ['password', 'remember_token', 'app_authentication_secret', 'app_authentication_recovery_codes'];

    public const ROLES = [
        'super_admin' => 'Super Admin',
        'walidata' => 'Walidata (Diskominfo)',
        'pembina' => 'Pembina Data (BPS)',
        'produsen' => 'Produsen Data (OPD)',
        'pimpinan' => 'Pimpinan',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'last_login_at' => 'datetime',
            'is_active' => 'boolean',
            'password' => 'hashed',
            'app_authentication_secret' => 'encrypted',
            'app_authentication_recovery_codes' => 'encrypted:array',
        ];
    }

    public function canAccessPanel(Panel $panel): bool
    {
        return $this->is_active;
    }

    public function getFilamentAvatarUrl(): ?string
    {
        return media_url($this->avatar);
    }

    public function organization(): BelongsTo
    {
        return $this->belongsTo(Organization::class);
    }

    // ========== HAK AKSES ==========
    public function hasRole(string ...$roles): bool
    {
        return in_array($this->role, $roles, true);
    }

    public function isSuperAdmin(): bool
    {
        return $this->role === 'super_admin';
    }

    /** Walidata: kelola semua data, verifikasi, master, layanan. */
    public function isWalidata(): bool
    {
        return $this->hasRole('super_admin', 'walidata');
    }

    /** Boleh menambah/mengubah dataset & metadata (produsen hanya milik OPD-nya). */
    public function canEditData(): bool
    {
        return $this->hasRole('super_admin', 'walidata', 'produsen');
    }

    /** Boleh memverifikasi dataset / metadata (walidata & pembina data). */
    public function canVerify(): bool
    {
        return $this->hasRole('super_admin', 'walidata', 'pembina');
    }

    /** Boleh melihat semua data di panel (baca). */
    public function canViewAll(): bool
    {
        return $this->hasRole('super_admin', 'walidata', 'pembina', 'pimpinan');
    }

    /** ID OPD yang dibatasi untuk pengguna ini (null = semua). */
    public function scopedOrganizationId(): ?int
    {
        return $this->role === 'produsen' ? (int) $this->organization_id : null;
    }

    public function ownsOrganization(?int $organizationId): bool
    {
        return $this->scopedOrganizationId() === null || $this->scopedOrganizationId() === (int) $organizationId;
    }

    public function getRoleLabelAttribute(): string
    {
        return self::ROLES[$this->role] ?? $this->role;
    }

    // ========== AUTENTIKASI DUA LANGKAH ==========
    public function getAppAuthenticationSecret(): ?string
    {
        return $this->app_authentication_secret;
    }

    public function saveAppAuthenticationSecret(#[\SensitiveParameter] ?string $secret): void
    {
        $this->app_authentication_secret = $secret;
        $this->save();
    }

    public function getAppAuthenticationHolderName(): string
    {
        return $this->email;
    }

    public function getAppAuthenticationRecoveryCodes(): ?array
    {
        return $this->app_authentication_recovery_codes;
    }

    public function saveAppAuthenticationRecoveryCodes(#[\SensitiveParameter] ?array $codes): void
    {
        $this->app_authentication_recovery_codes = $codes;
        $this->save();
    }
}
