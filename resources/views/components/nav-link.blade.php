@props(['active'])

@php
$classes = ($active ?? false)
            ? 'pill-link bg-white/10 text-sky-200 border-sky-400/50'
            : 'pill-link text-slate-200 border-white/10 hover:border-sky-400/40';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
