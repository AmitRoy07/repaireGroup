@props(['name'])

<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
    @switch($name)
        @case('calendar')
            <rect x="3" y="5" width="18" height="16" rx="2"/><path d="M7 3v4m10-4v4M3 10h18m-7 6 2 2 4-4"/>
            @break
        @case('building')
            <path d="M3 21h18M5 21V7l8-4v18m0-13h6v13M8 9v2m0 3v2m8-5h1m-1 4h1"/>
            @break
        @case('shield')
            <path d="M12 22s8-4 8-12V5l-8-3-8 3v5c0 8 8 12 8 12Z"/><path d="m8 12 3 3 5-6"/>
            @break
        @case('tools')
            <path d="m14 6 4-3 3 3-3 4-4 1-8 9-3-3 9-8 2-3Z"/>
            @break
        @case('gear')
            <path d="m10 2-.6 2.5-2 .9-2.2-1.3-2.1 3.6 1.9 1.7-.2 2.2L2 13v4l2.8 1.4 1.6 1.5 1 2.1 4 .1 1-2.4 2-.9 2.3 1.3 2.1-3.6-1.9-1.7.2-2.2L22 11V7l-2.8-1.4-1.6-1.5-1-2.1Z"/><circle cx="12" cy="12" r="3"/>
        @break
        @case('clock')
            <circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>
            @break
        @case('award')
            <circle cx="12" cy="9" r="6"/><path d="m8 14-2 8 6-3 6 3-2-8"/>
            @break
    @endswitch
</svg>
