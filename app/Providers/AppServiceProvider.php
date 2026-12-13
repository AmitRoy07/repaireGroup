<?php

namespace App\Providers;

use App\Models\Setting;
use App\Models\User;
use App\Services\SiteContent;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        require_once app_path('Services/site_helpers.php');

        $this->app->scoped(SiteContent::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        if (config('app.url') && str_starts_with(config('app.url'), 'https://')) {
            URL::forceScheme('https');
        }

        Gate::define('access-admin', fn (User $user): bool => (bool) $user->is_admin);
        Gate::define('manage-administration', fn (User $user): bool => $user->is_admin && ($user->admin_role ?? 'owner') === 'owner');
        View::composer(['contact', 'components.layout'], function ($view) {
            $view->with('business', Setting::first() ?? new Setting(['business_name' => 'Repair Group']));
        });
    }
}
