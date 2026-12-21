<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;

use App\Models\Smtp\EmailLog;
use App\Traits\Filterable;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

#[Fillable(['name', 'email', 'password', 'avatar', 'bio', 'website'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;
    use HasRoles, SoftDeletes, Filterable;

    // Force guard sanctum
    protected $guard_name = 'web';

    // Attributes
    protected $appends = ['avatar_image'];

    // Castowanie typów zamiast TS
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'imap_password' => 'encrypted',
        ];
    }

    // Attribute avatar_image
    protected function avatarImage(): Attribute
    {
        return Attribute::make(
            get: function (?string $value, array $attributes) {
                $avatar = $attributes['avatar'] ?? null;

                return $avatar ? '/storage/' . ltrim($avatar, '/') : null;
            },
            set: fn(?string $value) => [
                'avatar' => $value ? ltrim(Str::after($value, '/storage/'), '/') : null,
            ],
        );
    }

    // Password reset
    public function pendingEmailChange(): HasOne
    {
        return $this->hasOne(PendingEmailChange::class);
    }

    // User emails
    public function emailLogs(): HasMany
    {
        return $this->hasMany(EmailLog::class)->latest();
    }
}
