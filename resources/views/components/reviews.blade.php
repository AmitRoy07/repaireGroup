@props(['reviews'])
<div class="grid md:grid-cols-3 gap-5">
@forelse($reviews as $review)
<figure class="card">
    @if($review->image)<img src="{{ \Illuminate\Support\Facades\Storage::disk(config('filesystems.media_disk'))->url($review->image) }}" width="64" height="64" loading="lazy" alt="">@endif
    @if($review->rating)<b>{{ $review->rating }} / 5</b>@endif
    <blockquote>{{ $review->review }}</blockquote>
    <figcaption>{{ $review->name }}</figcaption>
</figure>
@empty
<p class="md:col-span-3">{{ site_copy('shared', 'no_customer_reviews_have_copy_27') }}</p>
@endforelse
</div>
