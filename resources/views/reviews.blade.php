<x-layout :title="site_copy('reviews', 'browser_title')">
<section class="wrap blockspace">
    <small>{{ site_copy('reviews', 'repair_group') }}</small><h1 class="page-title">{{ site_copy('reviews', 'customer_reviews') }}</h1>
    <x-reviews :reviews="$reviews"/>
    {{ $reviews->links() }}
    <a class="btn mt-6" href="/services">{{ site_copy('reviews', 'explore_services') }}</a>
</section>
</x-layout>
