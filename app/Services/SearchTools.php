<?php

namespace App\Services;

use App\Models\RedirectRule;
use App\Models\SearchSetting;

class SearchTools
{
    public const DEFAULT_ROBOTS = "User-agent: *\nDisallow: /admin\nDisallow: /confirmation\nDisallow: /book/\nDisallow: /enquiries/";

    public static function settings(): SearchSetting
    {
        return SearchSetting::find(1) ?? new SearchSetting([
            'sitemap_enabled' => true, 'include_sitemap_in_robots' => true, 'robots_rules' => self::DEFAULT_ROBOTS,
        ]);
    }

    public static function publicPath(string $path): bool
    {
        if (! preg_match('~\A/(?!/)[a-zA-Z0-9/_-]*(?:\.[a-zA-Z0-9_-]+)?\z~D', $path)
            || str_contains($path, '//') || str_contains($path, '..')) {
            return false;
        }

        foreach (['/admin', '/livewire', '/build', '/storage', '/book', '/confirmation', '/enquiries', '/sitemap.xml', '/robots.txt', '/up'] as $reserved) {
            if ($path === $reserved || str_starts_with($path, $reserved.'/')) {
                return false;
            }
        }

        return true;
    }

    public static function redirectError(string $source, string $destination, ?int $ignore = null): ?string
    {
        if ($source === '/' || ! self::publicPath($source) || ! self::publicPath($destination)) {
            return 'Use public local paths such as /old-page and /services. Reserved paths are not allowed.';
        }

        $seen = [rtrim($source, '/') ?: '/' => true];
        $path = $destination;
        while (true) {
            $key = rtrim($path, '/') ?: '/';
            if (isset($seen[$key])) {
                return 'This redirect would create a loop.';
            }
            $seen[$key] = true;
            $next = RedirectRule::query()->where('source', $path)
                ->when($ignore, fn ($query) => $query->whereKeyNot($ignore))->value('destination');
            if (! $next) {
                return null;
            }
            $path = $next;
        }
    }

    public static function extraPaths(?string $input): array
    {
        return array_values(array_filter(array_map('trim', preg_split('/\R/', $input ?? '')), self::publicPath(...)));
    }
}
