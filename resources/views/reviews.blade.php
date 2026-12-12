<x-layout title="Customer reviews">
<section class="wrap blockspace">
    <small>REPAIR GROUP</small><h1 class="page-title">Customer reviews</h1>
    <x-reviews :reviews="$reviews"/>
    {{ $reviews->links() }}
    <a class="btn mt-6" href="/services">Explore services →</a>
</section>
</x-layout>
