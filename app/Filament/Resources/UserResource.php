<?php

namespace App\Filament\Resources;

use App\Filament\BusinessResource;
use App\Models\User;
use App\Support\AdminPermissions;
use Filament\Actions\EditAction;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Checkbox;
use Filament\Forms\Components\CheckboxList;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;

class UserResource extends BusinessResource
{
    protected static ?string $model = User::class;

    protected static ?string $navigationLabel = 'Admin users';

    public static function canAccess(): bool
    {
        return auth()->user()?->can('manage-administration') ?? false;
    }

    public static function canViewAny(): bool
    {
        return static::canAccess();
    }

    public static function canCreate(): bool
    {
        return static::canAccess();
    }

    public static function canEdit(Model $record): bool
    {
        return static::canAccess() && $record->admin_role === 'staff';
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('name')->required()->maxLength(100),
            TextInput::make('email')->email()->required()->maxLength(255)->unique(ignoreRecord: true),
            TextInput::make('password')->password()->required(fn (string $operation): bool => $operation === 'create')->minLength(14)->maxLength(72)
                ->dehydrated(fn (?string $state): bool => filled($state)),
            Checkbox::make('is_admin')->label('Allow employee admin access')
                ->helperText('Check to allow sign-in to the employee dashboard. Uncheck to revoke access.')
                ->default(false),
            Section::make('Employee permissions')
                ->description('Choose the modules this employee can view or manage. Manage includes viewing. Account management remains Super Admin only.')
                ->schema([
                    CheckboxList::make('permissions')->hiddenLabel()->options(AdminPermissions::options())
                        ->columns(2)->default([]),
                ])->columnSpanFull(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return static::basicTable($table)->columns([
            TextColumn::make('name')->searchable(),
            TextColumn::make('email')->searchable(),
            TextColumn::make('admin_role')->label('Role')->badge()
                ->formatStateUsing(fn (string $state): string => $state === 'owner' ? 'Super Admin' : 'Employee'),
            IconColumn::make('is_admin')->label('Access granted')->boolean(),
        ])->recordActions([
            EditAction::make()->slideOver()->using(function (User $record, array $data): User {
                abort_unless(static::canEdit($record), 403);
                $record->fill($data);
                $record->is_admin = (bool) ($data['is_admin'] ?? false);
                $record->permissions = AdminPermissions::sanitize($data['permissions'] ?? []);
                $record->saveOrFail();

                return $record;
            }),
        ]);
    }

    public static function getPages(): array
    {
        return ['index' => Pages\ManageUsers::route('/')];
    }
}
