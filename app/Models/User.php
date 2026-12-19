<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;

use App\Traits\Filterable;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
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

    protected static function booted(): void
    {
        static::updating(function (User $user) {
            // Nigdy nie zmieniaj owner_email
            if ($user->isDirty('owner_email') && $user->getOriginal('owner_email') !== null) {
                $user->owner_email = $user->getOriginal('owner_email');
            }

            // Zablokuj zmianę emaila dla admina
            if ($user->hasRole(['admin', 'superadmin']) && $user->isDirty('email')) {
                $user->email = $user->getOriginal('email');
            }
        });

        static::deleting(function (User $user) {
            // Zablokuj usuwanie
            if ($user->hasRole(['admin', 'superadmin'])) {
                return false;
            }
        });
    }
}
