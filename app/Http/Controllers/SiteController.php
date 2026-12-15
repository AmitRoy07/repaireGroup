<?php

namespace App\Http\Controllers;

use App\Models\AmcPlan;
use App\Models\Category;
use App\Models\Setting;
use App\Models\Testimonial;
use App\Models\TrustPoint;
use App\Services\SiteContent;
use App\Services\SearchTools;

class SiteController extends Controller
{
    private function categories(bool $withServices = true)
    {
        $query = Category::whereActive(true)->orderBy('position')->orderBy('id');
        if ($withServices) {
            $query->with(['services' => fn ($query) => $query->whereActive(true)]);
        }

        return $query->get();
    }

    public function sitemap(SiteContent $content)
    {
        $settings = SearchTools::settings();
        abort_unless($settings->sitemap_enabled, 404);

        $paths = array_unique(array_merge($content->sitemapPaths(), SearchTools::extraPaths($settings->extra_paths)));
        return response()->view('sitemap', ['paths' => $paths])
            ->header('Content-Type', 'application/xml; charset=UTF-8')
            ->header('X-Robots-Tag', app()->isProduction() ? 'index, follow' : 'noindex');
    }

    public function robots()
    {
        $settings = SearchTools::settings();
        $rules = rtrim($settings->robots_rules ?? SearchTools::DEFAULT_ROBOTS)."\n";
        if (app()->isProduction() && $settings->sitemap_enabled && $settings->include_sitemap_in_robots
            && ! preg_match('/^\s*Sitemap:/im', $rules)) {
            $rules .= 'Sitemap: '.rtrim(config('app.url'), '/')."/sitemap.xml\n";
        }

        return response($rules)->header('Content-Type', 'text/plain; charset=UTF-8');
    }

    public function home()
    {
        return view('home', [
            'business' => Setting::current(),
            'categories' => $this->categories(false),
            'reviews' => Testimonial::whereActive(true)->orderBy('position')->orderBy('id')->limit(1)->get(),
            'trustPoints' => TrustPoint::whereActive(true)->orderBy('position')->orderBy('id')->get(),
        ]);
    }

    public function categoriesPage()
    {
        return view('categories', [
            'categories' => $this->categories(),
            'business' => Setting::current(),
        ]);
    }

    public function service(Category $category)
    {
        abort_unless($category->active, 404);

        return view('services', ['category' => $category,
            'business' => Setting::current(),
            'services' => $category->services()->whereActive(true)->orderBy('position')->orderBy('id')->get(),
        ]);
    }

    public function amc()
    {
        return view('amc', ['plans' => AmcPlan::whereActive(true)->orderBy('name')->get()]);
    }

    public function commercial()
    {
        return view('commercial', [
            'officeAvailable' => Category::whereSlug('office-ac')->whereActive(true)
                ->whereHas('services', fn ($query) => $query->whereActive(true))->exists(),
        ]);
    }

    public function reviews()
    {
        return view('reviews', ['reviews' => Testimonial::whereActive(true)->orderBy('position')->orderBy('id')->paginate(12)]);
    }

    public function customPage(SiteContent $content, string $slug)
    {
        $page = $content->pages()->get('page:'.$slug);
        abort_unless($page?->published, 404);

        return view('custom-page', ['page' => $page]);
    }
}
