{{--
    CONTOH TEMPLATE LENGKAP

    File ini berisi template halaman lengkap dengan semua komponen utama
    yang dapat digunakan sebagai starting point untuk halaman baru.
--}}

<!DOCTYPE html>
<html lang="id" class="light">

{{-- HEAD SECTION --}}
<x-layout.head
    title="Judul Halaman | Kelurahan Digital"
    primary-color="#1152d4"
    font-family="Public Sans"
>
    {{-- Custom CSS atau Script tambahan bisa ditambahkan disini --}}
    <style>
        /* Custom styles */
    </style>
</x-layout.head>

<body class="font-display bg-background-light dark:bg-background-dark text-slate-800 dark:text-slate-200 transition-colors duration-200">

    {{-- NAVIGATION --}}
    <x-layout.navbar active-route="home" />

    {{-- HERO SECTION --}}
    <x-sections.hero
        background="gradient"
        size="lg"
    >
        <x-slot:badge>
            <x-ui.badge variant="primary" icon="new_releases">
                Fitur Baru
            </x-ui.badge>
        </x-slot:badge>

        <x-slot:title>
            Judul Halaman <span class="text-primary">Menarik</span>
        </x-slot:title>

        <x-slot:subtitle>
            Deskripsi singkat tentang halaman ini yang menjelaskan tujuan dan manfaatnya.
        </x-slot:subtitle>

        <x-slot:actions>
            <x-sections.search-bar
                placeholder="Cari informasi..."
                button-text="Cari"
                size="lg"
            />
        </x-slot:actions>
    </x-sections.hero>

    {{-- MAIN CONTENT --}}
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">

        {{-- STATISTICS SECTION --}}
        <section class="mb-16">
            <x-sections.section-header
                title="Statistik Terkini"
                subtitle="Data real-time yang selalu ter-update"
            />

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <x-sections.stat-card
                    title="Total Penduduk"
                    value="5,432"
                    icon="people"
                    trend="+12%"
                    description="Dari bulan lalu"
                    color="primary"
                />

                <x-sections.stat-card
                    title="Surat Terbit"
                    value="1,234"
                    icon="description"
                    trend="+8%"
                    color="success"
                />

                <x-sections.stat-card
                    title="Pengaduan Selesai"
                    value="98"
                    icon="check_circle"
                    trend="+5%"
                    color="info"
                />
            </div>
        </section>

        <x-sections.divider text="Atau" />

        {{-- FORM SECTION --}}
        <section class="mb-16">
            <div class="max-w-4xl mx-auto">
                <x-ui.card variant="bordered" padding="lg">
                    <x-slot:icon>app_registration</x-slot:icon>
                    <x-slot:title>Formulir Pendaftaran</x-slot:title>

                    <form class="space-y-6" method="POST" action="#">
                        @csrf

                        {{-- Basic Inputs --}}
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <x-ui.input
                                name="name"
                                label="Nama Lengkap"
                                placeholder="Sesuai KTP"
                                icon="person"
                                :required="true"
                            />

                            <x-ui.input
                                name="email"
                                type="email"
                                label="Email"
                                placeholder="email@example.com"
                                icon="email"
                                :required="true"
                            />
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <x-ui.input
                                name="phone"
                                type="tel"
                                label="Nomor HP"
                                placeholder="081234567890"
                                icon="phone"
                                :required="true"
                            />

                            <x-ui.input
                                name="nik"
                                label="NIK"
                                placeholder="16 digit NIK"
                                icon="badge"
                                :required="true"
                            />
                        </div>

                        {{-- Select Dropdown --}}
                        <x-ui.select
                            name="category"
                            label="Kategori"
                            :options="[
                                ['value' => 'pindah', 'label' => 'Pindah Datang'],
                                ['value' => 'lahir', 'label' => 'Kelahiran'],
                                ['value' => 'mati', 'label' => 'Kematian'],
                                ['value' => 'alamat', 'label' => 'Perubahan Alamat'],
                            ]"
                            placeholder="Pilih Kategori"
                            :required="true"
                        />

                        {{-- Textarea --}}
                        <x-ui.textarea
                            name="address"
                            label="Alamat Lengkap"
                            placeholder="Tuliskan alamat domisili..."
                            rows="4"
                            :required="true"
                        />

                        {{-- File Upload --}}
                        <x-sections.file-upload
                            name="document"
                            label="Upload KTP/KK"
                            accept=".jpg,.png,.pdf"
                            max-size="2MB"
                            description="Format: JPG, PNG, atau PDF"
                            :required="true"
                        />

                        {{-- Submit Button --}}
                        <x-slot:footer>
                            <div class="flex gap-4 justify-end">
                                <x-ui.button variant="outline" type="button">
                                    Reset
                                </x-ui.button>
                                <x-ui.button type="submit" icon="send">
                                    Kirim Data
                                </x-ui.button>
                            </div>
                        </x-slot:footer>
                    </form>
                </x-ui.card>
            </div>
        </section>

        <x-sections.divider />

        {{-- CONTACT INFO SECTION --}}
        <section class="mb-16">
            <x-sections.section-header
                title="Informasi Kontak"
                subtitle="Hubungi kami untuk informasi lebih lanjut"
            />

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <x-sections.contact-info
                    icon="place"
                    title="Alamat"
                    content="Jl. Merdeka No. 123, Jakarta"
                />

                <x-sections.contact-info
                    icon="email"
                    title="Email"
                    content="info@kelurahan.go.id"
                    link="mailto:info@kelurahan.go.id"
                />

                <x-sections.contact-info
                    icon="call"
                    title="Telepon"
                    content="(021) 1234-5678"
                    link="tel:02112345678"
                />
            </div>
        </section>

        {{-- CARDS GRID SECTION --}}
        <section class="mb-16">
            <x-sections.section-header
                title="Layanan Kami"
                subtitle="Berbagai layanan untuk kemudahan Anda"
            />

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <x-ui.card variant="bordered">
                    <x-slot:icon>description</x-slot:icon>
                    <x-slot:title>Surat Online</x-slot:title>

                    <p class="text-slate-600 dark:text-slate-400 mb-4">
                        Urus surat-menyurat secara online tanpa perlu datang ke kantor.
                    </p>

                    <x-slot:footer>
                        <x-ui.button variant="outline" size="sm" class="w-full">
                            Selengkapnya
                        </x-ui.button>
                    </x-slot:footer>
                </x-ui.card>

                <x-ui.card variant="bordered">
                    <x-slot:icon>person_search</x-slot:icon>
                    <x-slot:title>Cek Data</x-slot:title>

                    <p class="text-slate-600 dark:text-slate-400 mb-4">
                        Cek dan perbarui data kependudukan Anda dengan mudah.
                    </p>

                    <x-slot:footer>
                        <x-ui.button variant="outline" size="sm" class="w-full">
                            Selengkapnya
                        </x-ui.button>
                    </x-slot:footer>
                </x-ui.card>

                <x-ui.card variant="bordered">
                    <x-slot:icon>feedback</x-slot:icon>
                    <x-slot:title>Pengaduan</x-slot:title>

                    <p class="text-slate-600 dark:text-slate-400 mb-4">
                        Sampaikan aspirasi dan keluhan Anda kepada kami.
                    </p>

                    <x-slot:footer>
                        <x-ui.button variant="outline" size="sm" class="w-full">
                            Selengkapnya
                        </x-ui.button>
                    </x-slot:footer>
                </x-ui.card>
            </div>
        </section>

        {{-- BADGES EXAMPLE --}}
        <section class="mb-16">
            <x-sections.section-header
                title="Status & Kategori"
                subtitle="Contoh penggunaan badges"
                size="md"
            />

            <div class="flex flex-wrap gap-3">
                <x-ui.badge variant="primary">Primary</x-ui.badge>
                <x-ui.badge variant="success" icon="check_circle">Success</x-ui.badge>
                <x-ui.badge variant="warning" icon="warning">Warning</x-ui.badge>
                <x-ui.badge variant="danger" icon="error">Danger</x-ui.badge>
                <x-ui.badge variant="info" icon="info">Info</x-ui.badge>
                <x-ui.badge size="sm">Small</x-ui.badge>
                <x-ui.badge size="lg">Large</x-ui.badge>
            </div>
        </section>

        {{-- BUTTONS EXAMPLE --}}
        <section class="mb-16">
            <x-sections.section-header
                title="Tombol Action"
                subtitle="Berbagai varian tombol"
                size="md"
            />

            <div class="flex flex-wrap gap-4">
                <x-ui.button variant="primary">Primary</x-ui.button>
                <x-ui.button variant="secondary">Secondary</x-ui.button>
                <x-ui.button variant="outline">Outline</x-ui.button>
                <x-ui.button variant="ghost">Ghost</x-ui.button>
                <x-ui.button icon="send">With Icon</x-ui.button>
                <x-ui.button size="sm">Small</x-ui.button>
                <x-ui.button size="lg">Large</x-ui.button>
                <x-ui.button :loading="true">Loading</x-ui.button>
            </div>
        </section>

        {{-- ICONS EXAMPLE --}}
        <section class="mb-16">
            <x-sections.section-header
                title="Icons Collection"
                subtitle="Material Icons yang tersedia"
                size="md"
            />

            <div class="flex flex-wrap gap-6 items-center">
                <x-ui.icon name="home" size="xl" color="text-primary" />
                <x-ui.icon name="person" type="outlined" size="xl" color="text-green-600" />
                <x-ui.icon name="favorite" type="round" size="xl" color="text-red-600" />
                <x-ui.icon name="star" size="xl" color="text-yellow-600" />
                <x-ui.icon name="settings" size="xl" color="text-slate-600" />
            </div>
        </section>

    </main>

    {{-- FOOTER --}}
    <x-layout.footer
        address="Jl. Merdeka No. 123, Pusat Kota"
        phone="(021) 1234-5678"
        email="info@kelurahan-digital.go.id"
        year="2024"
    />

</body>

</html>
