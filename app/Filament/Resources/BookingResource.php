<?php

namespace App\Filament\Resources;

use App\Enums\BookingStatus;
use App\Filament\BusinessResource;
use App\Models\Appliance;
use App\Models\Booking;
use App\Models\Category;
use App\Models\Technician;
use App\Services\BookingService;
use Filament\Actions\Action;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Validation\Rule;

class BookingResource extends BusinessResource
{
    protected static ?string $model = Booking::class;

    protected static ?int $navigationSort = 1;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-calendar-days';

    public static function canCreate(): bool
    {
        return false;
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('reference')->disabled()->dehydrated(false),
            TextInput::make('service_name')->disabled()->dehydrated(false),
            TextInput::make('price')->disabled()->dehydrated(false),
            TextInput::make('date')->disabled()->dehydrated(false),
            TextInput::make('slot')->disabled()->dehydrated(false),
            TextInput::make('name')->disabled()->dehydrated(false),
            TextInput::make('mobile')->disabled()->dehydrated(false),
            TextInput::make('email')->disabled()->dehydrated(false),
            Textarea::make('address')->disabled()->dehydrated(false),
            Textarea::make('instructions')->disabled()->dehydrated(false),
            Toggle::make('starting_from')->disabled()->dehydrated(false),
            Select::make('status')->options(BookingStatus::options())->required(),
            Select::make('appliance_id')
                ->label('Customer appliance')
                ->relationship('appliance', 'name', fn (Builder $query, Booking $record): Builder => $query->where('mobile', $record->mobile))
                ->getOptionLabelFromRecordUsing(fn (Appliance $record): string => $record->displayName())
                ->searchable(['name', 'brand', 'model_number', 'serial_number'])
                ->preload()
                ->rule(fn (Booking $record) => Rule::exists('appliances', 'id')->where('mobile', $record->mobile))
                ->helperText('Create an appliance in the Appliances section using the mobile number on this booking.'),
            Select::make('technician_id')
                ->label('Assigned technician')
                ->relationship('technician', 'name', fn (Builder $query, ?Booking $record): Builder => $query
                    ->where(fn (Builder $eligible): Builder => $eligible->where('active', true)
                        ->orWhereKey($record?->technician_id)))
                ->getOptionLabelFromRecordUsing(fn (Technician $record): string => $record->name.' · '.$record->specialization.($record->active ? '' : ' (inactive)'))
                ->searchable(['name', 'specialization'])
                ->preload()
                ->rule(fn (?Booking $record) => Rule::exists('technicians', 'id')
                    ->where(fn ($query) => $query->where('active', true)->orWhere('id', $record?->technician_id)))
                ->helperText('Choose an active technician or clear this field to unassign the booking.'),
            Textarea::make('parts_replaced')->columnSpanFull()->maxLength(4000),
            Textarea::make('notes')->columnSpanFull()->maxLength(8000),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return static::basicTable($table)->recordActions([
            Action::make('statusHistory')->label('Status history')
                ->modalContent(fn (Booking $record) => view('admin.booking-history', [
                    'history' => $record->statusHistory()->with('user')->latest()->limit(100)->get(),
                ]))
                ->modalSubmitAction(false),
            EditAction::make()->slideOver()
                ->using(fn (Booking $record, array $data): Booking => app(BookingService::class)->update($record, $data, auth()->user())),
        ])->columns([
            TextColumn::make('reference')->sortable()->searchable()->wrap(),
            TextColumn::make('mobile')->sortable()->searchable()->wrap(),
            TextColumn::make('service_name')->sortable()->searchable()->wrap(),
            TextColumn::make('appliance.name')->label('Appliance')->placeholder('Unlinked'),
            TextColumn::make('technician.name')->label('Technician')->placeholder('Unassigned')->searchable(),
            TextColumn::make('date')->sortable()->wrap(),
            TextColumn::make('status')->sortable()->badge()->color(fn (string $state) => match ($state) {
                'New','Pending' => 'warning','Confirmed','Contacted' => 'info','Completed' => 'success',default => 'gray'
            })->wrap(),
        ])->defaultSort('id', 'desc')->filters([SelectFilter::make('status')->options(BookingStatus::options()),
            SelectFilter::make('customer')->relationship('customer', 'name')->searchable(['name', 'mobile']),
            SelectFilter::make('technician')->relationship('technician', 'name')->searchable(),
            SelectFilter::make('appliance')->relationship('appliance', 'name')
                ->getOptionLabelFromRecordUsing(fn (Appliance $record): string => $record->displayName().' · '.$record->mobile)
                ->searchable(['name', 'mobile', 'model_number', 'serial_number']),
            SelectFilter::make('category')->options(fn () => Category::pluck('name', 'id'))->query(fn ($query, $data) => $query->when($data['value'] ?? null, fn ($q, $id) => $q->whereHas('service', fn ($s) => $s->where('category_id', $id)))),
            Filter::make('appointment')->schema([DatePicker::make('date')->label('Visit date')])->query(fn ($query, $data) => $query->when($data['date'] ?? null, fn ($q, $date) => $q->whereDate('date', $date)))]);
    }

    public static function getPages(): array
    {
        return ['index' => Pages\ManageBookings::route('/')];
    }
}
