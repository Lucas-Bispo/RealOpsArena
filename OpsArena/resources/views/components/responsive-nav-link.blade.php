@props(['active'])

@php
$classes = ($active ?? false)
            ? 'block w-full rounded-lg border border-cyan-400/20 bg-cyan-400/10 px-3 py-2 text-start text-sm font-medium text-cyan-100 light:border-cyan-600/20 light:bg-cyan-50 light:text-cyan-700'
            : 'block w-full rounded-lg border border-transparent px-3 py-2 text-start text-sm font-medium text-slate-300 transition hover:bg-white/8 hover:text-white light:text-slate-600 light:hover:bg-slate-100 light:hover:text-slate-900';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
