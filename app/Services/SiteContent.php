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
    public function requiredSection(string $page, ?string $group, string $type): bool
    {
        return in_array("$page.$group.$type", [
            'book..booking', 'book.booking.form', 'confirmation..confirmation',
            'services.results.prices', 'categories..catalogue',
            'contact.contact.enquiry', 'amc.amc.enquiry', 'commercial.commercial.enquiry',
            'owner_email..heading', 'owner_email..message', 'owner_email..reference',
            'customer_email..heading', 'customer_email..message', 'customer_email..reference',
        ], true);
    }

    public function layoutSections(string $page, ?string $group = null): array
    {
        $copy = $this->pages()->get($page)?->copy ?? [];
        $builtIn = $group ? config("site_layout_groups.$page.$group", []) : config('site_layouts.'.$page, []);
        $configured = $group ? ($copy['layout_groups'][$group] ?? []) : ($copy['layout'] ?? []);
        $sections = [];
        $used = [];

        foreach ($configured as $section) {
            $type = $section['type'] ?? null;
            if ($type === 'text' && filled($section['body'] ?? null)) {
                $sections[] = $section;
            } elseif (isset($builtIn[$type]) && ! isset($used[$type])) {
                if (empty($section['hidden']) || $this->requiredSection($page, $group, $type)) {
                    $sections[] = ['type' => $type];
                }
                $used[$type] = true;
            }
        }

        foreach (array_diff_key($builtIn, $used) as $type => $label) {
            $sections[] = ['type' => $type];
        }

        return $sections;
    }

    public const LOCAL_LINK_PATTERN = '~\A/(?!/)[a-zA-Z0-9/_\~.?&=%#-]*\z~D';

    public function navigation(string $position): array
    {
        $copy = $this->pages()->get('shared')?->copy ?? [];
        if (! empty($copy[$position.'_custom'])) {
            return array_values(array_filter($copy[$position.'_links'] ?? [], fn (array $link) => $this->localLink($link['url'] ?? null) !== null));
        }

        return array_map(fn (array $item) => [
            'url' => $item[0], 'label' => $this->copy($item[1], $item[2]),
        ], config('site_navigation.'.$position));
    }

    public function localLink(?string $url): ?string
    {
        return $url && preg_match(self::LOCAL_LINK_PATTERN, $url) ? $url : null;
    }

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

    public function pageImage(string $key): ?string
    {
        $image = $this->pages()->get($key)?->page_image;

        return $image ? Storage::disk(config('filesystems.media_disk'))->url($image) : null;
    }

    public function emailCopy(string $key, string $field, string $kind, string $reference): string
    {
        return strtr($this->copy($key, $field), [':kind' => $kind, ':reference' => $reference]);
    }

    public function legalSections(string $key): array
    {
        return $this->pages()->get($key)?->copy['sections'] ?? array_map(fn (int $index) => [
            'heading' => $this->copy($key, "section_{$index}_heading"),
            'body' => $this->copy($key, "section_{$index}_body"),
        ], [1, 2, 3]);
    }

    public function metadata(Request $request, Setting $business, ?string $fallbackTitle): array
    {
        $category = $request->route('category');
        $category = $category instanceof Category ? $category : null;
        $path = '/'.trim($request->path(), '/');
        $key = array_search($path, self::PATHS, true);
        $key = $category instanceof Category ? 'services' : ($key ?: match (true) {
            $request->is('pages/*') => 'page:'.$request->route('slug'),
            $request->is('book/*') => 'book',
            default => 'confirmation',
        });
        $page = $this->pages()->get($key);
        $title = $category?->seo_title ?: ($page?->seo_title ?: (($fallbackTitle ?: $this->copy('home', 'seo_default_title')).' | '.$business->business_name));
        $description = $category?->seo_description ?: ($page?->seo_description ?: ($category?->summary ?: ($this->copy($key, 'seo_default_description') ?: $title)));
        $image = $category?->social_image ?: ($page?->social_image ?: ($category?->banner ?: $this->pages()->get('shared')?->social_image));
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
        foreach ($this->pages() as $key => $page) {
            if (str_starts_with($key, 'page:') && $page->published && $page->indexable) {
                $paths[] = '/pages/'.substr($key, 5);
            }
        }

        return $paths;
    }
}
