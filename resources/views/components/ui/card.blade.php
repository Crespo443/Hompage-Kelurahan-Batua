{{--
    Card Component

    Usage:
    <x-ui.card>
        <x-slot:title>Card Title</x-slot:title>
        <x-slot:icon>description</x-slot:icon>
        Card content here
    </x-ui.card>
--}}

@props([
    'variant' => 'default', // default, bordered, elevated
    'padding' => 'md', // sm, md, lg
])

@php
    $baseClasses = 'bg-white dark:bg-slate-900 rounded-xl';

    $variantClasses = [
        'default' => 'shadow-sm',
        'bordered' => 'border border-primary/10',
        'elevated' => 'shadow-xl',
    ];

    $paddingClasses = [
        'sm' => 'p-4',
        'md' => 'p-6',
        'lg' => 'p-8',
    ];

    $classes = $baseClasses . ' ' . $variantClasses[$variant] . ' ' . $paddingClasses[$padding];
@endphp

<div {{ $attributes->merge(['class' => $classes]) }}>
    @if(isset($icon) || isset($title))
        <div class="flex items-center gap-3 mb-6">
            @isset($icon)
                <span class="material-icons-outlined text-primary">{{ $icon }}</span>
            @endisset

            @isset($title)
                <h3 class="text-2xl font-bold text-slate-800 dark:text-white">{{ $title }}</h3>
            @endisset
        </div>
    @endif

    <div class="text-slate-600 dark:text-slate-300">
        {{ $slot }}
    </div>

    @isset($footer)
        <div class="mt-6 pt-6 border-t border-slate-100 dark:border-slate-800">
            {{ $footer }}
        </div>
    @endisset
</div>
