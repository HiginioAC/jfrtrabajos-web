@props(['campo'])
@error($campo)
    <p id="{{ $campo }}-error" class="mt-1 flex items-center gap-1 text-error"><span class="material-symbols-outlined text-[18px]" aria-hidden="true">error</span>{{ $message }}</p>
@enderror
