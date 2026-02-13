{{--
    Navbar Component - Top Navigation Bar

    Usage:
    <x-layout.navbar :active-route="request()->route()->getName()" />

    Or with custom logo:
    <x-layout.navbar active-route="home">
        <x-slot:logo>Custom Logo</x-slot:logo>
    </x-layout.navbar>
--}}

@props([
    'activeRoute' => '',
    'transparent' => false,
])

<nav class="sticky top-0 z-50 {{ $transparent ? 'bg-transparent' : 'bg-white/80 dark:bg-background-dark/80' }} backdrop-blur-md border-b border-primary/10">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16 items-center">
            {{-- Logo Section --}}
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-primary rounded-lg flex items-center justify-center">
                    <span class="material-icons text-white">account_balance</span>
                </div>
                <div>
                    @isset($logo)
                        {{ $logo }}
                    @else
                        <h1 class="font-bold text-lg leading-tight text-primary">Kelurahan Digital</h1>
                        <p class="text-xs text-slate-500 dark:text-slate-400">Pemerintahan Kota Modern</p>
                    @endisset
                </div>
            </div>

            {{-- Desktop Navigation --}}
            <div class="hidden md:flex space-x-8">
                <x-layout.nav-link href="/" :active="$activeRoute === 'home' || $activeRoute === 'profil'">
                    Profil
                </x-layout.nav-link>
                <x-layout.nav-link href="/data-kelurahan" :active="$activeRoute === 'data-kelurahan'">
                    Data Kelurahan
                </x-layout.nav-link>
                <x-layout.nav-link href="/cek-data" :active="$activeRoute === 'cek-data'">
                    Cek Data
                </x-layout.nav-link>
                <x-layout.nav-link href="/surat-online" :active="$activeRoute === 'surat-online'">
                    Surat Online
                </x-layout.nav-link>
                <x-layout.nav-link href="/publikasi" :active="$activeRoute === 'publikasi'">
                    Publikasi
                </x-layout.nav-link>
                <x-layout.nav-link href="/parawisata" :active="$activeRoute === 'parawisata'">
                    Parawisata
                </x-layout.nav-link>
                <x-layout.nav-link href="/umkm" :active="$activeRoute === 'umkm'">
                    UMKM
                </x-layout.nav-link>
                <x-layout.nav-link href="/pengaduan" :active="$activeRoute === 'pengaduan'">
                    Pengaduan
                </x-layout.nav-link>
                <x-layout.nav-link href="/kontak" :active="$activeRoute === 'kontak'">
                    Kontak
                </x-layout.nav-link>
            </div>

            {{-- Mobile Menu Button --}}
            <div class="md:hidden">
                <button class="p-2 rounded-lg hover:bg-slate-100 dark:hover:bg-slate-800 transition-colors" type="button">
                    <span class="material-icons">menu</span>
                </button>
            </div>
        </div>
    </div>
</nav>
