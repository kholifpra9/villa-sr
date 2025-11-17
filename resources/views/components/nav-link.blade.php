@props(['active' => false])

@php
    $classes = $active
        ? 'inline-flex items-center px-3 py-1.5 rounded-full text-sm font-semibold
            text-[#0D64B8] dark:text-[#8FC7FF]
            bg-[#118EEE]/10 dark:bg-[#118EEE]/15
            shadow-sm
            transition-colors duration-150'
        : 'inline-flex items-center px-3 py-1.5 rounded-full text-sm font-medium
            text-slate-600 dark:text-slate-300
            hover:text-slate-900 dark:hover:text-slate-50
            hover:bg-slate-100/80 dark:hover:bg-slate-800/80
            transition-colors duration-150';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
