{{--
    Search Bar Component

    Usage:
    <x-sections.search-bar
        placeholder="Cari sesuatu..."
        action="/search"
    />

    With icon and custom button:
    <x-sections.search-bar
        icon="search"
        button-text="Cari"
        size="lg"
    />
--}}

@props([
    'placeholder' => 'Cari...',
    'action' => '#',
    'method' => 'GET',
    'name' => 'q',
    'icon' => 'search',
    'buttonText' => 'Cari',
    'size' => 'md', // sm, md, lg
    'shadow' => true,
])

@php
    $sizeClasses = [
        'sm' => 'py-2 px-4',
        'md' => 'py-4 px-4',
        'lg' => 'py-5 px-5',
    ];

    $containerClasses = $shadow ? 'shadow-xl shadow-primary/10' : 'shadow-sm';
@endphp

<form action="{{ $action }}" method="{{ $method }}" class="relative max-w-3xl mx-auto">
    @csrf

    <div class="flex items-center bg-white dark:bg-slate-800 p-2 rounded-xl border border-slate-200 dark:border-slate-700 {{ $containerClasses }}">
        @if($icon)
            <div class="pl-3 pr-2 flex items-center pointer-events-none">
                <span class="material-icons text-slate-400">{{ $icon }}</span>
            </div>
        @endif

        <input
            type="text"
            name="{{ $name }}"
            placeholder="{{ $placeholder }}"
            class="w-full bg-transparent border-none focus:ring-0 text-slate-700 dark:text-slate-200 {{ $sizeClasses[$size] }} text-base md:text-lg placeholder:text-slate-400"
            {{ $attributes }}
        />

        <button
            type="submit"
            class="bg-primary text-white px-6 md:px-8 {{ $sizeClasses[$size] }} rounded-lg font-semibold hover:bg-primary/90 transition-all whitespace-nowrap"
        >
            {{ $buttonText }}
        </button>
    </div>

    {{ $slot }}
</form>
