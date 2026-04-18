@props(['active'])

@php
$classes = ($active ?? false)
            ? 'inline-flex items-center border-b-2 border-cyan-300 px-1 pt-1 text-sm font-medium text-white transition light:text-slate-900'
            : 'inline-flex items-center border-b-2 border-transparent px-1 pt-1 text-sm font-medium text-slate-400 transition hover:text-white hover:border-white/20 light:text-slate-500 light:hover:text-slate-900 light:hover:border-slate-300';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
