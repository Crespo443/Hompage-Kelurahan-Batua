{{--
    Icon Component

    Usage:
    <x-ui.icon name="home" />
    <x-ui.icon name="send" type="outlined" size="lg" color="text-primary" />
--}}

@props([
    'name' => 'help',
    'type' => 'default', // default, outlined, round
    'size' => 'md', // sm, md, lg, xl
    'color' => 'text-slate-600',
])

@php
    $iconClass = match($type) {
        'outlined' => 'material-icons-outlined',
        'round' => 'material-icons-round',
        default => 'material-icons'
    };

    $sizeClass = match($size) {
        'sm' => 'text-sm',
        'md' => 'text-base',
        'lg' => 'text-2xl',
        'xl' => 'text-4xl',
        default => 'text-base'
    };
@endphp

<span class="{{ $iconClass }} {{ $sizeClass }} {{ $color }}" {{ $attributes }}>{{ $name }}</span>
