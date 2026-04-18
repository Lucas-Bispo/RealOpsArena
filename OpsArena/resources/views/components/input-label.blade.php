@props(['value'])

<label {{ $attributes->merge(['class' => 'block text-sm font-medium text-slate-200 light:text-slate-700']) }}>
    {{ $value ?? $slot }}
</label>
