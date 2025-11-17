@props(['active' => false, 'icon' => null])

@php
$base = 'group relative flex items-center gap-3 w-full px-4 py-2.5 text-sm font-medium rounded-lg transition';
$state = $active
  ? 'bg-indigo-50 dark:bg-indigo-900/30 text-indigo-700 dark:text-indigo-300'
  : 'text-gray-700 dark:text-gray-200 hover:bg-gray-100 dark:hover:bg-gray-700';
$classes = $base.' '.$state;
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    @if($icon)
        {{-- slot icon inline svg --}}
        <span class="shrink-0">
            {!! $icon !!}
        </span>
    @endif
    <span class="truncate">{{ $slot }}</span>

    {{-- active indicator kiri --}}
    @if($active)
        <span class="absolute left-0 top-1/2 -translate-y-1/2 h-6 w-1 rounded-r bg-indigo-500"></span>
    @endif
</a>
