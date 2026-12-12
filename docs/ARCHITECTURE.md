# Architecture
Laravel 13 modular monolith. Web routes render the catalogue via Eloquent. BookingController validates customer data, locks the active service and category inside a transaction and stores a session-scoped confirmation ID. Duplicate form tokens are rejected. PHP intl is blocked by Windows Application Control. Verify intl before installing Filament 5 and Livewire 4.
