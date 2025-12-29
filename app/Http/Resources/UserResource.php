<?php

namespace App\Http\Resources;

use App\Enums\AccountStatus;
use App\Enums\Role;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin \App\Models\User
 */
class UserResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $name = $this->name ?? null;

        $role = $this->role instanceof Role
            ? $this->role->value
            : $this->role;

        $statusAkun = $this->status_akun instanceof AccountStatus
            ? $this->status_akun->value
            : $this->status_akun;

        return [
            'id'           => $this->id,
            'name'         => $name,
            'email'        => $this->email,
            'role'         => $role,
            'status_akun'  => $statusAkun,
            'staff_type'   => $this->staff_type,
            'no_hp'        => $this->phone,
            'created_at'   => $this->created_at?->toIso8601String(),
            'updated_at'   => $this->updated_at?->toIso8601String(),
        ];
    }


}
