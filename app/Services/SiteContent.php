<?php

namespace App\Services;

use App\Models\Category;
use App\Models\Setting;
use App\Models\SitePage;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Storage;

class SiteContent
{
    public const PATHS = ['home' => '/', 'categories' => '/services', 'about' => '/about', 'amc' => '/amc', 'commercial' => '/commercial', 'contact' => '/contact', 'reviews' => '/reviews', 'privacy_policy' => '/privacy-policy', 'terms_and_conditions' => '/terms-and-conditions'];

    public function pages(): Collection
    {
        $request = request();

        if (! $request->attributes->has(self::class)) {
            $request->attributes->set(self::class, SitePage::all()->keyBy('key'));
        }

        return $request->attributes->get(self::class);
    }

    public function copy(string $group, string $field): string
    {
        return $this->pages()->get($group)?->copy[$field] ?? config("site_copy.$group.$field", '');
    }

    public function metadata(Request $request, Setting $business, ?string $fallbackTitle): array
    {
        $category = $request->route('category');
        $category = $category instanceof Category ? $category : null;
        $path = '/'.trim($request->path(), '/');
        $key = array_search($path, self::PATHS, true);
        $key = $category instanceof Category ? 'services' : ($key ?: ($request->is('book/*') ? 'book' : 'confirmation'));
        $page = $this->pages()->get($key);
        $title = $category?->seo_title ?: ($page?->seo_title ?: (($fallbackTitle ?: $this->copy('home', 'seo_default_title')).' | '.$business->business_name));
        $description = $category?->seo_description ?: ($page?->seo_description ?: ($category?->summary ?: ($this->copy($key, 'seo_default_description') ?: $title)));
        $image = $category?->social_image ?: ($page?->social_image ?: $category?->banner);
        $canonical = rtrim(config('app.url'), '/').$path;
        if ($key === 'reviews' && $request->integer('page') > 1) {
            $canonical .= '?page='.$request->integer('page');
        }
        $indexable = app()->isProduction() && ! in_array($key, ['book', 'confirmation'], true)
            && ($page?->indexable ?? true) && ($category?->indexable ?? true);

        return [
            'title' => $title,
            'description' => $description,
            'canonical' => $canonical,
            'indexable' => $indexable,
            'image' => $image ? Storage::disk(config('filesystems.media_disk'))->url($image) : rtrim(config('app.url'), '/').'/service.webp',
        ];
    }

    public function sitemapPaths(): array
    {
        $paths = [];
        foreach (self::PATHS as $key => $path) {
            if ($this->pages()->get($key)?->indexable ?? true) {
                $paths[] = $path;
            }
        }
        if ($this->pages()->get('services')?->indexable ?? true) {
            foreach (Category::whereActive(true)->where('indexable', true)->pluck('slug') as $slug) {
                $paths[] = '/services/'.$slug;
            }
        }

        return $paths;
    }
}
