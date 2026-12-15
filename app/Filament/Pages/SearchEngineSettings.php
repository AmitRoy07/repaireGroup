<?php

namespace App\Filament\Pages;

use App\Models\SearchSetting;
use App\Services\SearchTools;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\Gate;

class SearchEngineSettings extends Page
{
    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-magnifying-glass';

    protected static ?string $navigationLabel = 'Search engine settings';

    protected static ?int $navigationSort = 12;

    protected string $view = 'filament.pages.search-engine-settings';

    public ?array $data = [];

    public static function canAccess(): bool
    {
        return auth()->user()?->can('manage-administration') ?? false;
    }

    public function mount(): void
    {
        $this->form->fill(SearchTools::settings()->only(['sitemap_enabled', 'include_sitemap_in_robots', 'robots_rules', 'extra_paths']));
    }

    public function form(Schema $schema): Schema
    {
        return $schema->components([
            Toggle::make('sitemap_enabled')->label('Enable sitemap.xml')->default(true),
            Toggle::make('include_sitemap_in_robots')->label('List sitemap in robots.txt')->default(true),
            Textarea::make('robots_rules')->label('robots.txt rules')->rows(8)->maxLength(20000)
                ->helperText('Enter crawler directives one per line. The sitemap URL is added automatically when enabled.'),
            Textarea::make('extra_paths')->label('Additional sitemap paths')->rows(4)->maxLength(10000)
                ->helperText('Optional public paths, one per line, such as /pages/example. Existing published pages are included automatically.')
                ->rule(function () {
                    return function (string $attribute, mixed $value, \Closure $fail): void {
                        foreach (preg_split('/\R/', $value ?? '') as $path) {
                            if (trim($path) !== '' && ! SearchTools::publicPath(trim($path))) {
                                $fail('Enter valid public paths only.');
                                break;
                            }
                        }
                    };
                }),
        ])->statePath('data');
    }

    public function save(): void
    {
        Gate::authorize('manage-administration');
        $data = $this->form->getState();
        SearchSetting::updateOrCreate(['id' => 1], $data);
        Notification::make()->title('Search settings saved')->success()->send();
    }
}
