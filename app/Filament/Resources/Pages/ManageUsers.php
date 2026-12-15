<?php

namespace App\Filament\Resources\Pages;

use App\Filament\Resources\UserResource;
use App\Models\User;
use App\Support\AdminPermissions;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;

class ManageUsers extends ManageRecords
{
    protected static string $resource = UserResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()->slideOver()->using(function (array $data): User {
                abort_unless(UserResource::canCreate(), 403);
                $user = new User($data);
                $user->admin_role = 'staff';
                $user->is_admin = (bool) ($data['is_admin'] ?? false);
                $user->permissions = AdminPermissions::sanitize($data['permissions'] ?? []);
                $user->saveOrFail();

                return $user;
            }),
        ];
    }
}
