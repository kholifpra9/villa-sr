@props([
  'class' => '',
  'duration' => 3000,   // ms: 3000 = 3 detik
  'dismissible' => true,
])

<div
  x-data="{ show: true, t: null }"
  x-init="
    t = setTimeout(() => show = false, {{ $duration }});
  "
  x-on:mouseenter="if (t) { clearTimeout(t); t = null }"
  x-on:mouseleave="if (!t) { t = setTimeout(() => show = false, {{ $duration }}) }"
  x-show="show"
  x-transition.opacity.duration.300ms
  role="status"
  aria-live="polite"
  {{ $attributes->merge([
    'class' => 'rounded-xl border border-emerald-200 bg-emerald-50 text-emerald-800 px-4 py-3 '.$class
  ]) }}
>
  <div class="flex items-start gap-2">
    <div class="flex-1">
      {{ $slot }}
    </div>

    @if($dismissible)
      <button
        type="button"
        x-on:click="show = false"
        class="inline-flex h-6 w-6 items-center justify-center rounded-md/20 hover:bg-emerald-100 focus:outline-none focus:ring"
        aria-label="Close"
      >
        <!-- ikon X -->
        <svg viewBox="0 0 20 20" fill="currentColor" class="h-4 w-4">
          <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 0 1 1.414 0L10 8.586l4.293-4.293a1 1 0 1 1 1.414 1.414L11.414 10l4.293 4.293a1 1 0 0 1-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 0 1-1.414-1.414L8.586 10 4.293 5.707a1 1 0 0 1 0-1.414Z" clip-rule="evenodd"/>
        </svg>
      </button>
    @endif
  </div>
</div>
