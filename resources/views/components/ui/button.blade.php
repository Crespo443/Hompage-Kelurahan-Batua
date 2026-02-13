{{--
    Button Component

    Usage:
    <x-ui.button>Click Me</x-ui.button>
    <x-ui.button variant="secondary">Secondary</x-ui.button>
    <x-ui.button size="lg" icon="send">Submit</x-ui.button>
    <x-ui.button type="submit" :loading="true">Loading...</x-ui.button>
--}}

@props([
    'variant' => 'primary', // primary, secondary, outline, ghost
    'size' => 'md', // sm, md, lg
    'type' => 'button',
    'icon' => null,
    'iconPosition' => 'right', // left, right
    'loading' => false,
])

@php
    $baseClasses = 'inline-flex items-center justify-center gap-2 font-semibold rounded-lg transition-all focus:outline-none focus:ring-2 focus:ring-offset-2';

    $variantClasses = [
        'primary' => 'bg-primary hover:bg-primary/90 text-white shadow-lg shadow-primary/20 focus:ring-primary',
        'secondary' => 'bg-slate-600 hover:bg-slate-700 text-white shadow-lg shadow-slate-600/20 focus:ring-slate-600',
        'outline' => 'border-2 border-primary text-primary hover:bg-primary hover:text-white focus:ring-primary',
        'ghost' => 'text-primary hover:bg-primary/10 focus:ring-primary',
    ];

    $sizeClasses = [
        'sm' => 'px-4 py-2 text-sm',
        'md' => 'px-6 py-3 text-base',
        'lg' => 'px-8 py-4 text-lg',
    ];

    $classes = $baseClasses . ' ' . $variantClasses[$variant] . ' ' . $sizeClasses[$size];
@endphp

<button
    type="{{ $type }}"
    class="{{ $classes }}"
    {{ $attributes->merge(['class' => '']) }}
    {{ $loading ? 'disabled' : '' }}
>
    @if($loading)
        <svg class="animate-spin h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
        </svg>
    @endif

    @if($icon && $iconPosition === 'left' && !$loading)
        <span class="material-icons-outlined text-sm">{{ $icon }}</span>
    @endif

    {{ $slot }}

    @if($icon && $iconPosition === 'right' && !$loading)
        <span class="material-icons-outlined text-sm">{{ $icon }}</span>
    @endif
</button>
