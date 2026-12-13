<?php

namespace App\Filament\Resources\Pages;

use App\Filament\Resources\BookingResource;
use Filament\Actions\Action;
use Filament\Resources\Pages\ManageRecords;
use Illuminate\Support\Facades\Gate;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ManageBookings extends ManageRecords
{
    protected static string $resource = BookingResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('exportBookings')
                ->label('Export booking report')
                ->visible(fn (): bool => Gate::allows('manage-administration'))
                ->action(fn (): StreamedResponse => $this->exportBookings()),
        ];
    }

    private function exportBookings(): StreamedResponse
    {
        Gate::authorize('manage-administration');
        $bookings = $this->getFilteredTableQuery()
            ->reorder()
            ->select(['bookings.id', 'reference', 'service_name', 'date', 'status', 'price']);

        return response()->streamDownload(function () use ($bookings): void {
            $output = fopen('php://output', 'w');
            fputcsv($output, ['Reference', 'Service', 'Visit date', 'Status', 'Price at booking (INR)'], escape: '');

            foreach ($bookings->lazyById(250, 'bookings.id', 'id') as $booking) {
                $fields = [$booking->reference, $booking->service_name, $booking->date, $booking->status, $booking->price];
                $safeFields = array_map(
                    fn ($field) => preg_match('/^[=\r\n\t+\-@]/u', (string) $field) ? "'".$field : $field,
                    $fields,
                );
                fputcsv($output, $safeFields, escape: '');
            }

            fclose($output);
        }, 'booking-report.csv', ['Content-Type' => 'text/csv; charset=UTF-8', 'Cache-Control' => 'private, no-store']);
    }
}
