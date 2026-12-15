<?php

namespace App\Models;

use App\Support\AdminPermissions;
use Database\Factories\UserFactory;
use Filament\Models\Contracts\FilamentUser;
use Filament\Panel;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable implements FilamentUser
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    public function canAccessPanel(Panel $panel): bool
    {
        return $panel->getId() === 'admin' && $this->can('access-admin');
    }

    public function hasModulePermission(?string $module, string $ability = 'view'): bool
    {
        if (! $this->is_admin || ! $module || ! isset(AdminPermissions::MODULES[$module])) {
            return false;
        }

        if (($this->admin_role ?? 'owner') === 'owner') {
            return true;
        }

        if ($this->admin_role !== 'staff') {
            return false;
        }

        $permissions = $this->permissions ?? [];

        return in_array($module.'_manage', $permissions, true)
            || ($ability === 'view' && in_array($module.'_view', $permissions, true));
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_admin' => 'boolean',
            'permissions' => 'array',
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
}
