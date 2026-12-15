<?php

namespace Tests\Feature;

use Filament\Enums\ThemeMode;
use Filament\Facades\Filament;
use Tests\TestCase;

class AdminThemeTest extends TestCase
{
    public function test_admin_panel_allows_switching_between_light_and_dark(): void
    {
        $panel = Filament::getPanel('admin');

        $this->assertTrue($panel->hasDarkMode());
        $this->assertTrue($panel->hasThemeSwitcher());
        $this->assertFalse($panel->isDarkModeForced());
        $this->assertSame(ThemeMode::System, $panel->getDefaultThemeMode());
    }
}
