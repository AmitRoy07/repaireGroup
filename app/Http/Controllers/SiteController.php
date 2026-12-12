<?php

namespace App\Http\Controllers;

use App\Models\Banner;
use App\Models\Category;
use App\Models\Faq;
use App\Models\Testimonial;

class SiteController extends Controller
{
    private function categories()
    {
        return Category::whereActive(true)->with(['services' => fn ($query) => $query->whereActive(true)])->orderBy('position')->orderBy('id')->get();
    }

    public function sitemap()
    {
        $paths = ['/', '/services', '/about', '/reviews', '/contact', '/commercial', '/amc'];
        foreach (Category::whereActive(true)->pluck('slug') as $slug) {
            $paths[] = '/services/'.$slug;
        }

        return response()->view('sitemap', compact('paths'))->header('Content-Type', 'application/xml');
    }

    public function home()
    {
        return view('home', [
            'categories' => $this->categories(),
            'banner' => Banner::whereActive(true)->orderBy('position')->first(),
            'questions' => Faq::whereActive(true)->whereNull('category_id')->orderBy('position')->get(),
            'reviews' => Testimonial::whereActive(true)->orderBy('position')->limit(3)->get(),
        ]);
    }

    public function categoriesPage()
    {
        return view('categories', ['categories' => $this->categories()]);
    }

    public function service(Category $category)
    {
        abort_unless($category->active, 404);

        return view('services', ['category' => $category,
            'services' => $category->services()->whereActive(true)->orderBy('position')->orderBy('id')->get(),
            'questions' => $category->faqs()->whereActive(true)->orderBy('position')->get()]);
    }

    public function reviews()
    {
        return view('reviews', ['reviews' => Testimonial::whereActive(true)->orderBy('position')->orderBy('id')->paginate(12)]);
    }
}
