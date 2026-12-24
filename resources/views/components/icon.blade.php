@props(['name', 'class' => 'w-[18px] h-[18px] shrink-0'])

@switch($name)
    @case('arrow-right')
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" {{ $attributes->merge(['class' => $class]) }}>
            <path d="M5 12h14M13 6l6 6-6 6" />
        </svg>
        @break

    @case('arrow-left')
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" {{ $attributes->merge(['class' => $class]) }}>
            <path d="M19 12H5M11 18l-6-6 6-6" />
        </svg>
        @break

    @case('book')
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" {{ $attributes->merge(['class' => $class]) }}>
            <path d="M2 5.5A2.5 2.5 0 0 1 4.5 3H12v17H4.5A2.5 2.5 0 0 0 2 22V5.5z" />
            <path d="M22 5.5A2.5 2.5 0 0 0 19.5 3H12v17h7.5a2.5 2.5 0 0 1 2.5 2V5.5z" />
        </svg>
        @break

    @case('palette')
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" {{ $attributes->merge(['class' => $class]) }}>
            <path d="M12 22a10 10 0 1 1 10-10c0 2.5-2 3.5-4 3.5h-1.5a1.5 1.5 0 0 0-1.1 2.5c.7.7.6 2-.4 2.8A9.8 9.8 0 0 1 12 22z" />
            <circle cx="8" cy="10" r="1" fill="currentColor" stroke="none" />
            <circle cx="12" cy="7" r="1" fill="currentColor" stroke="none" />
            <circle cx="16" cy="9.5" r="1" fill="currentColor" stroke="none" />
        </svg>
        @break

    @case('museum')
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" {{ $attributes->merge(['class' => $class]) }}>
            <path d="M3 10l9-6 9 6H3z" />
            <path d="M6 10v8M10 10v8M14 10v8M18 10v8M3 20h18" />
        </svg>
        @break

    @case('globe')
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" {{ $attributes->merge(['class' => $class]) }}>
            <circle cx="12" cy="12" r="9" />
            <path d="M3 12h18M12 3a14 14 0 0 1 0 18M12 3a14 14 0 0 0 0 18" />
        </svg>
        @break

    @case('gallery')
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" {{ $attributes->merge(['class' => $class]) }}>
            <rect x="3" y="4" width="18" height="14" rx="1.5" />
            <path d="M3 14l5-4 4 3 3-2 6 4" />
            <circle cx="8" cy="8.5" r="1" fill="currentColor" stroke="none" />
            <path d="M6 21h12" />
        </svg>
        @break

    @case('layers')
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" {{ $attributes->merge(['class' => $class]) }}>
            <path d="M12 3l9 5-9 5-9-5 9-5z" />
            <path d="M3 12.5l9 5 9-5M3 17l9 5 9-5" />
        </svg>
        @break

    @case('grid')
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" {{ $attributes->merge(['class' => $class]) }}>
            <path d="M4 9h16M4 15h16M9 4v16M15 4v16" />
        </svg>
        @break

    @case('stage')
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" {{ $attributes->merge(['class' => $class]) }}>
            <path d="M3 6c3 2 6 2 9 0s6-2 9 0v12H3V6z" />
            <path d="M7 18v-5M17 18v-5M3 18h18" />
        </svg>
        @break
@endswitch
