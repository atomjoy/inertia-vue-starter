<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AdminUserResource extends JsonResource
{
    public static $wrap = null;

    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'email' => $this->email,
            'avatar' => $this->avatar,
            'is_verified' => !is_null($this->email_verified_at),
            'has_2fa' => !is_null($this->two_factor_confirmed_at),
            'roles' => $this->roles->pluck('name')->toArray(),
            'permissions' => $this->permissions->pluck('name')->toArray(),
            'created_at' => $this->created_at?->format('Y-m-d H:i'),
            'deleted_at' => $this->deleted_at?->format('Y-m-d H:i'),
            // 'avatar' => $this->avatar ? '/image/' . $this->avatar : null,
        ];
    }
}
