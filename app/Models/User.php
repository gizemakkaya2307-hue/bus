<?php

namespace App\Models;

use App\Enums\UserRole;
use App\Enums\UserStatus;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected static function booted(): void
    {
        static::saving(function (self $user): void {
            if ($user->first_name && $user->last_name) {
                $user->attributes['name'] = trim($user->first_name.' '.$user->last_name);
            }
        });
    }

    protected $fillable = [
        'role_id',
        'first_name',
        'last_name',
        'name',
        'email',
        'email_verified_at',
        'phone',
        'status',
        'is_active',
        'password',
        'last_login_at',
        'activation_completed_at',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $appends = [
        'full_name',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'status' => UserStatus::class,
            'is_active' => 'boolean',
            'last_login_at' => 'datetime',
            'activation_completed_at' => 'datetime',
        ];
    }

    public function role(): BelongsTo
    {
        return $this->belongsTo(Role::class, 'role_id');
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    public function favoriteRoutes(): HasMany
    {
        return $this->hasMany(FavoriteRoute::class);
    }

    public function recentSearches(): HasMany
    {
        return $this->hasMany(RecentSearch::class);
    }

    public function emailVerificationCodes(): HasMany
    {
        return $this->hasMany(EmailVerificationCode::class);
    }

    public function notifications(): HasMany
    {
        return $this->hasMany(NotificationLog::class);
    }

    public function notificationLogs(): HasMany
    {
        return $this->notifications();
    }

    public function auditLogs(): HasMany
    {
        return $this->hasMany(AuditLog::class, 'actor_user_id');
    }

    public function cancellationRequests(): HasMany
    {
        return $this->hasMany(CancellationRequest::class);
    }

    public function reviewedCancellationRequests(): HasMany
    {
        return $this->hasMany(CancellationRequest::class, 'reviewed_by');
    }

    public function isAdmin(): bool
    {
        if ($this->relationLoaded('role')) {
            return $this->role?->slug === UserRole::ADMIN->value;
        }

        return $this->role()->value('slug') === UserRole::ADMIN->value;
    }

    public function isActive(): bool
    {
        return (bool) $this->is_active && $this->email_verified_at !== null;
    }

    public function isPendingVerification(): bool
    {
        return ! $this->isActive() || $this->status === UserStatus::PENDING_VERIFICATION;
    }

    public function getFullNameAttribute(): string
    {
        return trim(collect([$this->first_name, $this->last_name])->filter()->implode(' '));
    }

    public function getRoleNameAttribute(): string
    {
        if ($this->relationLoaded('role')) {
            return $this->role?->name ?? 'Kullanıcı';
        }

        return $this->role()->value('name') ?? 'Kullanıcı';
    }

    protected function name(): Attribute
    {
        return Attribute::make(
            get: fn (?string $value, array $attributes): string => trim($attributes['first_name'].' '.$attributes['last_name']) ?: ($value ?? ''),
            set: function (?string $value): array {
                $parts = preg_split('/\s+/', trim((string) $value), 2) ?: [];

                return [
                    'name' => trim((string) $value),
                    'first_name' => $parts[0] ?? null,
                    'last_name' => $parts[1] ?? null,
                ];
            },
        );
    }

    protected function firstName(): Attribute
    {
        return Attribute::make(
            set: fn (?string $value) => $value ? trim($value) : null,
        );
    }

    protected function lastName(): Attribute
    {
        return Attribute::make(
            set: fn (?string $value) => $value ? trim($value) : null,
        );
    }

    protected function phone(): Attribute
    {
        return Attribute::make(
            set: static fn (?string $value) => $value ? preg_replace('/\D+/', '', $value) : null,
        );
    }
}
