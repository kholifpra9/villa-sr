@props([
  'name',
  'label' => null,
  'rows' => 4,
  'value' => null,
  'placeholder' => null,
])

@if($label)
  <label for="{{ $name }}" class="block text-sm font-medium text-slate-700 dark:text-slate-200">
    {{ $label }}
  </label>
@endif

<textarea
  id="{{ $name }}"
  name="{{ $name }}"
  rows="{{ $rows }}"
  placeholder="{{ $placeholder }}"
  {{ $attributes->merge([
      'class' => 'mt-1 block w-full rounded-xl border-slate-300 dark:border-slate-700 dark:bg-slate-900
                  focus:border-[#118EEE] focus:ring-[#118EEE] text-sm p-2.5'
  ]) }}
>
@php
  $content = trim((string) $slot);
  echo $content !== '' ? $content : old($name, $value);
@endphp
</textarea>

@error($name)
  <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
@enderror
