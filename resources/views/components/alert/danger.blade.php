@props(['class' => ''])

<div {{ $attributes->merge([
    'class' => 'rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800 '.$class
]) }}>
    {{ $slot }}
</div>