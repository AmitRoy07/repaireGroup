@props(['page', 'group' => null])

@php
    $availableSlots = get_defined_vars();
    $sections = app(\App\Services\SiteContent::class)->layoutSections($page, $group);
@endphp

@foreach($sections as $section)
    @if($section['type'] === 'text')
        <section @class(['wrap blockspace' => ! $group])>
            @if(filled($section['heading'] ?? null))
                <h2>{{ $section['heading'] }}</h2>
            @endif
            <p class="whitespace-pre-line">{{ $section['body'] }}</p>
        </section>
    @else
        {{ $availableSlots[$section['type']] ?? '' }}
    @endif
@endforeach
