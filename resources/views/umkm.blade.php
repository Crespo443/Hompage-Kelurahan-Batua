<!DOCTYPE html>
<html lang="id">

{{-- HEAD COMPONENT --}}
<x-layout.head
    title="Pusat UMKM & Ekonomi Kreatif Kelurahan"
    primary-color="#0d7ff2"
    font-family="Public Sans"
/>

<body class="bg-background-light dark:bg-background-dark font-display text-slate-800 dark:text-slate-200">

    {{-- NAVIGATION --}}
    <x-layout.navbar active-route="umkm" />

    {{-- HERO SECTION --}}
    <x-sections.hero
        size="xl"
        background="white"
        class="relative border-b border-slate-100 dark:border-slate-800"
    >
        <x-slot:title>
            Dukung Produk Lokal <span class="text-primary">Kelurahan Kami</span>
        </x-slot:title>

        <x-slot:subtitle>
            Temukan berbagai produk berkualitas dari pengrajin, kuliner, dan jasa kreatif terbaik di lingkungan sekitar kita.
        </x-slot:subtitle>

        <x-slot:actions>
            <x-sections.search-bar
                placeholder="Cari produk atau nama UMKM..."
                button-text="Cari"
                size="lg"
                action="/umkm/search"
            />

            <div class="mt-8 flex flex-wrap justify-center gap-3">
                <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider block w-full mb-2">
                    Pencarian Populer:
                </span>
                <x-ui.badge size="sm">Makanan</x-ui.badge>
                <x-ui.badge size="sm">Kerajinan</x-ui.badge>
                <x-ui.badge size="sm">Fashion</x-ui.badge>
                <x-ui.badge size="sm">Jasa</x-ui.badge>
            </div>
        </x-slot:actions>
    </x-sections.hero>

    <main>

        {{-- STATISTICS SECTION --}}
        <section class="py-16 bg-white dark:bg-background-dark">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <x-sections.section-header
                    title="UMKM di Kelurahan Kami"
                    subtitle="Data terkini Usaha Mikro Kecil dan Menengah"
                    size="md"
                />

                <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                    <x-sections.stat-card
                        title="Total UMKM"
                        value="234"
                        icon="store"
                        trend="+12%"
                        description="Unit usaha aktif"
                        color="primary"
                    />

                    <x-sections.stat-card
                        title="Kuliner"
                        value="89"
                        icon="restaurant"
                        description="Bisnis F&B"
                        color="warning"
                    />

                    <x-sections.stat-card
                        title="Kerajinan"
                        value="56"
                        icon="handyman"
                        description="Produk kerajinan"
                        color="success"
                    />

                    <x-sections.stat-card
                        title="Jasa"
                        value="89"
                        icon="build"
                        description="Layanan jasa"
                        color="info"
                    />
                </div>
            </div>
        </section>

        {{-- CATEGORY FILTER --}}
        <section class="py-12 bg-slate-50 dark:bg-slate-900/50">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <h3 class="text-lg font-bold mb-6">Kategori Produk</h3>

                <div class="flex flex-wrap gap-3">
                    <x-ui.button variant="primary" size="sm">
                        <x-ui.icon name="apps" size="sm" />
                        Semua
                    </x-ui.button>
                    <x-ui.button variant="outline" size="sm">
                        <x-ui.icon name="restaurant" size="sm" />
                        Kuliner
                    </x-ui.button>
                    <x-ui.button variant="outline" size="sm">
                        <x-ui.icon name="checkroom" size="sm" />
                        Fashion
                    </x-ui.button>
                    <x-ui.button variant="outline" size="sm">
                        <x-ui.icon name="handyman" size="sm" />
                        Kerajinan
                    </x-ui.button>
                    <x-ui.button variant="outline" size="sm">
                        <x-ui.icon name="spa" size="sm" />
                        Kecantikan
                    </x-ui.button>
                    <x-ui.button variant="outline" size="sm">
                        <x-ui.icon name="build" size="sm" />
                        Jasa
                    </x-ui.button>
                </div>
            </div>
        </section>

        {{-- UMKM LISTING --}}
        <section class="py-16">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between items-center mb-8">
                    <h3 class="text-2xl font-bold">UMKM Unggulan</h3>

                    <x-ui.select
                        name="sort"
                        :options="[
                            ['value' => 'newest', 'label' => 'Terbaru'],
                            ['value' => 'popular', 'label' => 'Terpopuler'],
                            ['value' => 'name', 'label' => 'Nama A-Z'],
                        ]"
                        placeholder="Urutkan"
                        class="w-48"
                    />
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">

                    {{-- UMKM Card 1 --}}
                    <x-ui.card variant="bordered" padding="sm">
                        <div class="aspect-video bg-slate-100 dark:bg-slate-800 rounded-lg mb-4 flex items-center justify-center">
                            <x-ui.icon name="restaurant" size="xl" color="text-slate-400" />
                        </div>

                        <div class="p-4">
                            <div class="flex items-center justify-between mb-2">
                                <x-ui.badge variant="warning" size="sm" icon="restaurant">
                                    Kuliner
                                </x-ui.badge>
                                <div class="flex items-center gap-1 text-sm">
                                    <x-ui.icon name="star" size="sm" color="text-yellow-500" />
                                    <span class="font-semibold">4.8</span>
                                </div>
                            </div>

                            <h3 class="text-lg font-bold mb-2">Warung Makan Sederhana</h3>
                            <p class="text-sm text-slate-600 dark:text-slate-400 mb-4">
                                Masakan rumahan yang lezat dengan harga terjangkau. Tersedia menu nasi goreng, ayam...
                            </p>

                            <div class="flex items-center gap-2 text-sm text-slate-500 mb-4">
                                <x-ui.icon name="place" size="sm" />
                                <span>Jl. Mawar No. 12</span>
                            </div>

                            <x-slot:footer>
                                <x-ui.button variant="primary" size="sm" class="w-full" icon="phone">
                                    Hubungi
                                </x-ui.button>
                            </x-slot:footer>
                        </div>
                    </x-ui.card>

                    {{-- UMKM Card 2 --}}
                    <x-ui.card variant="bordered" padding="sm">
                        <div class="aspect-video bg-slate-100 dark:bg-slate-800 rounded-lg mb-4 flex items-center justify-center">
                            <x-ui.icon name="checkroom" size="xl" color="text-slate-400" />
                        </div>

                        <div class="p-4">
                            <div class="flex items-center justify-between mb-2">
                                <x-ui.badge variant="primary" size="sm" icon="checkroom">
                                    Fashion
                                </x-ui.badge>
                                <div class="flex items-center gap-1 text-sm">
                                    <x-ui.icon name="star" size="sm" color="text-yellow-500" />
                                    <span class="font-semibold">4.9</span>
                                </div>
                            </div>

                            <h3 class="text-lg font-bold mb-2">Butik Batik Nusantara</h3>
                            <p class="text-sm text-slate-600 dark:text-slate-400 mb-4">
                                Menjual berbagai batik modern dan tradisional dengan kualitas terbaik dan harga...
                            </p>

                            <div class="flex items-center gap-2 text-sm text-slate-500 mb-4">
                                <x-ui.icon name="place" size="sm" />
                                <span>Jl. Melati No. 5</span>
                            </div>

                            <x-slot:footer>
                                <x-ui.button variant="primary" size="sm" class="w-full" icon="phone">
                                    Hubungi
                                </x-ui.button>
                            </x-slot:footer>
                        </div>
                    </x-ui.card>

                    {{-- UMKM Card 3 --}}
                    <x-ui.card variant="bordered" padding="sm">
                        <div class="aspect-video bg-slate-100 dark:bg-slate-800 rounded-lg mb-4 flex items-center justify-center">
                            <x-ui.icon name="handyman" size="xl" color="text-slate-400" />
                        </div>

                        <div class="p-4">
                            <div class="flex items-center justify-between mb-2">
                                <x-ui.badge variant="success" size="sm" icon="handyman">
                                    Kerajinan
                                </x-ui.badge>
                                <div class="flex items-center gap-1 text-sm">
                                    <x-ui.icon name="star" size="sm" color="text-yellow-500" />
                                    <span class="font-semibold">4.7</span>
                                </div>
                            </div>

                            <h3 class="text-lg font-bold mb-2">Kerajinan Rotan Jaya</h3>
                            <p class="text-sm text-slate-600 dark:text-slate-400 mb-4">
                                Produk kerajinan rotan handmade berkualitas untuk furniture dan dekorasi rumah...
                            </p>

                            <div class="flex items-center gap-2 text-sm text-slate-500 mb-4">
                                <x-ui.icon name="place" size="sm" />
                                <span>Jl. Anggrek No. 8</span>
                            </div>

                            <x-slot:footer>
                                <x-ui.button variant="primary" size="sm" class="w-full" icon="phone">
                                    Hubungi
                                </x-ui.button>
                            </x-slot:footer>
                        </div>
                    </x-ui.card>

                    {{-- UMKM Card 4 --}}
                    <x-ui.card variant="bordered" padding="sm">
                        <div class="aspect-video bg-slate-100 dark:bg-slate-800 rounded-lg mb-4 flex items-center justify-center">
                            <x-ui.icon name="cake" size="xl" color="text-slate-400" />
                        </div>

                        <div class="p-4">
                            <div class="flex items-center justify-between mb-2">
                                <x-ui.badge variant="warning" size="sm" icon="cake">
                                    Kuliner
                                </x-ui.badge>
                                <div class="flex items-center gap-1 text-sm">
                                    <x-ui.icon name="star" size="sm" color="text-yellow-500" />
                                    <span class="font-semibold">5.0</span>
                                </div>
                            </div>

                            <h3 class="text-lg font-bold mb-2">Bakery & Cake House</h3>
                            <p class="text-sm text-slate-600 dark:text-slate-400 mb-4">
                                Menyediakan kue ulang tahun, roti, dan pastry fresh setiap hari dengan bahan premium...
                            </p>

                            <div class="flex items-center gap-2 text-sm text-slate-500 mb-4">
                                <x-ui.icon name="place" size="sm" />
                                <span>Jl. Dahlia No. 15</span>
                            </div>

                            <x-slot:footer>
                                <x-ui.button variant="primary" size="sm" class="w-full" icon="phone">
                                    Hubungi
                                </x-ui.button>
                            </x-slot:footer>
                        </div>
                    </x-ui.card>

                    {{-- UMKM Card 5 --}}
                    <x-ui.card variant="bordered" padding="sm">
                        <div class="aspect-video bg-slate-100 dark:bg-slate-800 rounded-lg mb-4 flex items-center justify-center">
                            <x-ui.icon name="spa" size="xl" color="text-slate-400" />
                        </div>

                        <div class="p-4">
                            <div class="flex items-center justify-between mb-2">
                                <x-ui.badge variant="info" size="sm" icon="spa">
                                    Kecantikan
                                </x-ui.badge>
                                <div class="flex items-center gap-1 text-sm">
                                    <x-ui.icon name="star" size="sm" color="text-yellow-500" />
                                    <span class="font-semibold">4.6</span>
                                </div>
                            </div>

                            <h3 class="text-lg font-bold mb-2">Salon Cantik Indah</h3>
                            <p class="text-sm text-slate-600 dark:text-slate-400 mb-4">
                                Layanan salon lengkap untuk perawatan rambut, kulit, dan kecantikan dengan harga...
                            </p>

                            <div class="flex items-center gap-2 text-sm text-slate-500 mb-4">
                                <x-ui.icon name="place" size="sm" />
                                <span>Jl. Cempaka No. 20</span>
                            </div>

                            <x-slot:footer>
                                <x-ui.button variant="primary" size="sm" class="w-full" icon="phone">
                                    Hubungi
                                </x-ui.button>
                            </x-slot:footer>
                        </div>
                    </x-ui.card>

                    {{-- UMKM Card 6 --}}
                    <x-ui.card variant="bordered" padding="sm">
                        <div class="aspect-video bg-slate-100 dark:bg-slate-800 rounded-lg mb-4 flex items-center justify-center">
                            <x-ui.icon name="build" size="xl" color="text-slate-400" />
                        </div>

                        <div class="p-4">
                            <div class="flex items-center justify-between mb-2">
                                <x-ui.badge variant="danger" size="sm" icon="build">
                                    Jasa
                                </x-ui.badge>
                                <div class="flex items-center gap-1 text-sm">
                                    <x-ui.icon name="star" size="sm" color="text-yellow-500" />
                                    <span class="font-semibold">4.8</span>
                                </div>
                            </div>

                            <h3 class="text-lg font-bold mb-2">Bengkel Motor Jaya</h3>
                            <p class="text-sm text-slate-600 dark:text-slate-400 mb-4">
                                Jasa service motor, ganti oli, tune up, dan perbaikan dengan teknisi berpengalaman...
                            </p>

                            <div class="flex items-center gap-2 text-sm text-slate-500 mb-4">
                                <x-ui.icon name="place" size="sm" />
                                <span>Jl. Kenanga No. 7</span>
                            </div>

                            <x-slot:footer>
                                <x-ui.button variant="primary" size="sm" class="w-full" icon="phone">
                                    Hubungi
                                </x-ui.button>
                            </x-slot:footer>
                        </div>
                    </x-ui.card>

                </div>

                {{-- Load More Button --}}
                <div class="mt-12 text-center">
                    <x-ui.button variant="outline" size="lg">
                        Lihat Lebih Banyak
                    </x-ui.button>
                </div>
            </div>
        </section>

        {{-- CALL TO ACTION --}}
        <section class="py-16 bg-primary/5 dark:bg-primary/10">
            <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
                <x-ui.icon name="store" size="xl" color="text-primary" class="mb-6" />

                <h2 class="text-3xl font-bold mb-4">Punya UMKM?</h2>
                <p class="text-lg text-slate-600 dark:text-slate-400 mb-8">
                    Daftarkan usaha Anda di portal kami dan jangkau lebih banyak pelanggan di wilayah kelurahan.
                </p>

                <x-ui.button size="lg" icon="add_business">
                    Daftarkan UMKM Anda
                </x-ui.button>
            </div>
        </section>

    </main>

    {{-- FOOTER --}}
    <x-layout.footer />

</body>

</html>
