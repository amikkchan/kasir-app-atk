@props(['active'])

@php
$classes = ($active ?? false)
            ? 'block w-full px-4 py-3 rounded-xl border border-sky-400/50 bg-white/10 text-start text-base font-semibold text-sky-100'
            : 'block w-full px-4 py-3 rounded-xl border border-white/5 text-start text-base font-medium text-slate-200 hover:border-sky-400/30 hover:bg-white/5';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
