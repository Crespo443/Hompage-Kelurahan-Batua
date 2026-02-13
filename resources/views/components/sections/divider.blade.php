{{--
    Divider Component

    Usage:
    <x-sections.divider />
    <x-sections.divider text="Atau" />
--}}

@props([
    'text' => null,
])

<div class="flex items-center gap-4 py-8 {{ $attributes->get('class', '') }}">
    <div class="h-px flex-grow bg-slate-200 dark:bg-slate-800"></div>

    @if($text)
        <span class="text-slate-400 font-medium text-sm tracking-widest uppercase">{{ $text }}</span>
    @endif

    <div class="h-px flex-grow bg-slate-200 dark:bg-slate-800"></div>
</div>
