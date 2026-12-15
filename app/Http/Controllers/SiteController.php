<?php

namespace App\Http\Controllers;

use App\Models\AmcPlan;
use App\Models\Banner;
use App\Models\Category;
use App\Models\Setting;
use App\Models\Testimonial;
use App\Models\TrustPoint;
use App\Services\SiteContent;

class SiteController extends Controller
{
    private function categories()
    {
        return Category::whereActive(true)->with(['services' => fn ($query) => $query->whereActive(true)])->orderBy('position')->orderBy('id')->get();
    }

    public function sitemap(SiteContent $content)
    {
        return response()->view('sitemap', ['paths' => $content->sitemapPaths()])
            ->header('Content-Type', 'application/xml; charset=UTF-8')
            ->header('X-Robots-Tag', app()->isProduction() ? 'index, follow' : 'noindex');
    }

    public function robots()
    {
        $rules = "User-agent: *\nDisallow: /admin\nDisallow: /confirmation\nDisallow: /book/\nDisallow: /enquiries/\n";
        if (app()->isProduction()) {
            $rules .= 'Sitemap: '.rtrim(config('app.url'), '/')."/sitemap.xml\n";
        }

        return response($rules)->header('Content-Type', 'text/plain; charset=UTF-8');
    }

    public function home()
    {
        return view('home', [
            'business' => Setting::first() ?? new Setting(['business_name' => 'Repair Group']),
            'categories' => $this->categories(),
            'banner' => Banner::whereActive(true)->orderBy('position')->first(),
            'reviews' => Testimonial::whereActive(true)->orderBy('position')->orderBy('id')->limit(1)->get(),
            'trustPoints' => TrustPoint::whereActive(true)->orderBy('position')->orderBy('id')->get(),
        ]);
    }

    public function categoriesPage()
    {
        return view('categories', [
            'categories' => $this->categories(),
            'business' => Setting::first() ?? new Setting,
        ]);
    }

    public function service(Category $category)
    {
        abort_unless($category->active, 404);

        return view('services', ['category' => $category,
            'business' => Setting::first() ?? new Setting,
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
