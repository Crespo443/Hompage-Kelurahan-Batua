{{--
    Badge Component

    Usage:
    <x-ui.badge>Default</x-ui.badge>
    <x-ui.badge variant="success">Success</x-ui.badge>
    <x-ui.badge variant="warning" icon="info">Warning</x-ui.badge>
--}}

@props([
    'variant' => 'default', // default, primary, success, warning, danger, info
    'size' => 'md', // sm, md, lg
    'icon' => null,
])

@php
    $baseClasses = 'inline-flex items-center gap-1.5 font-semibold rounded-full';

    $variantClasses = [
        'default' => 'bg-slate-100 text-slate-700 dark:bg-slate-800 dark:text-slate-300',
        'primary' => 'bg-primary/10 text-primary',
        'success' => 'bg-green-100 text-green-700 dark:bg-green-900/30 dark:text-green-400',
        'warning' => 'bg-yellow-100 text-yellow-700 dark:bg-yellow-900/30 dark:text-yellow-400',
        'danger' => 'bg-red-100 text-red-700 dark:bg-red-900/30 dark:text-red-400',
        'info' => 'bg-blue-100 text-blue-700 dark:bg-blue-900/30 dark:text-blue-400',
    ];

    $sizeClasses = [
        'sm' => 'px-2 py-0.5 text-xs',
        'md' => 'px-3 py-1 text-sm',
        'lg' => 'px-4 py-1.5 text-base',
    ];

    $classes = $baseClasses . ' ' . $variantClasses[$variant] . ' ' . $sizeClasses[$size];
@endphp

<span {{ $attributes->merge(['class' => $classes]) }}>
    @if($icon)
        <span class="material-icons text-xs">{{ $icon }}</span>
    @endif
    {{ $slot }}
</span>
