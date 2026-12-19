<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class InertiaUserResource extends JsonResource
{
    public static $wrap = null;

    public function toArray(Request $request): array
    {
        return [
            'id'    => $this->id,
            'name'  => $this->name,
            'email' => $this->email,
            'avatar' => $this->avatar,
            'bio' => $this->bio,
            'website' => $this->website,
            'roles' => $this->getRoleNames()->toArray(),
            'permissions' => $this->getDirectPermissions()->pluck('name')->toArray(),
            'created_at' => $this->created_at?->format('Y-m-d H:i'),
        ];
    }
}
