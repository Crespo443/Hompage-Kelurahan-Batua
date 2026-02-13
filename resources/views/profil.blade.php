<!DOCTYPE html>
<html lang="id">

{{-- HEAD COMPONENT --}}
<x-layout.head
    title="Profil Kelurahan & Struktur Organisasi"
    primary-color="#1152d4"
    font-family="Public Sans"
/>

<body class="font-display bg-background-light dark:bg-background-dark text-slate-800 dark:text-slate-200 transition-colors duration-200">

    {{-- NAVIGATION --}}
    <x-layout.navbar active-route="profil" />

    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">

        {{-- HERO HEADER --}}
        <x-sections.hero size="md" background="white">
            <x-slot:title>Profil Kelurahan</x-slot:title>

            <x-slot:subtitle>
                Membangun lingkungan yang harmonis, transparan, dan berdaya saing melalui pelayanan publik yang prima dan inovasi digital.
            </x-slot:subtitle>
        </x-sections.hero>

        {{-- VISI & MISI SECTION --}}
        <section class="mb-24 scroll-mt-24" id="visi-misi">
            <div class="grid lg:grid-cols-2 gap-12 items-center">
                <div class="space-y-8">
                    <x-ui.card variant="bordered" padding="lg" class="border-l-4 border-primary">
                        <x-slot:icon>visibility</x-slot:icon>
                        <x-slot:title>Visi</x-slot:title>

                        <p class="text-xl italic text-slate-700 dark:text-slate-300 leading-relaxed">
                            "Menjadi Kelurahan yang unggul dalam pelayanan, mandiri dalam ekonomi, dan religius dalam tatanan kehidupan bermasyarakat."
                        </p>
                    </x-ui.card>

                    <x-ui.card variant="bordered" padding="lg">
                        <x-slot:icon>assignment_turned_in</x-slot:icon>
                        <x-slot:title>Misi</x-slot:title>

                        <ul class="space-y-4 text-slate-600 dark:text-slate-400">
                            <li class="flex items-start gap-3">
                                <span class="w-6 h-6 rounded-full bg-primary/10 flex items-center justify-center flex-shrink-0 mt-0.5">
                                    <x-ui.icon name="check" size="sm" color="text-primary" />
                                </span>
                                <span>Meningkatkan kualitas pelayanan publik yang cepat, mudah, dan transparan</span>
                            </li>
                            <li class="flex items-start gap-3">
                                <span class="w-6 h-6 rounded-full bg-primary/10 flex items-center justify-center flex-shrink-0 mt-0.5">
                                    <x-ui.icon name="check" size="sm" color="text-primary" />
                                </span>
                                <span>Memberdayakan ekonomi lokal melalui UMKM dan koperasi</span>
                            </li>
                            <li class="flex items-start gap-3">
                                <span class="w-6 h-6 rounded-full bg-primary/10 flex items-center justify-center flex-shrink-0 mt-0.5">
                                    <x-ui.icon name="check" size="sm" color="text-primary" />
                                </span>
                                <span>Mewujudkan lingkungan yang bersih, sehat, dan berkelanjutan</span>
                            </li>
                            <li class="flex items-start gap-3">
                                <span class="w-6 h-6 rounded-full bg-primary/10 flex items-center justify-center flex-shrink-0 mt-0.5">
                                    <x-ui.icon name="check" size="sm" color="text-primary" />
                                </span>
                                <span>Membangun kerukunan dan toleransi antar umat beragama</span>
                            </li>
                        </ul>
                    </x-ui.card>
                </div>

                <div class="bg-white dark:bg-slate-900 p-8 rounded-xl shadow-sm">
                    <div class="aspect-square bg-primary/5 rounded-lg flex items-center justify-center">
                        <x-ui.icon name="account_balance" size="xl" color="text-primary" />
                    </div>
                </div>
            </div>
        </section>

        {{-- STATISTIK SECTION --}}
        <section class="mb-24">
            <x-sections.section-header
                title="Data Statistik"
                subtitle="Informasi terkini tentang Kelurahan"
                size="lg"
            />

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                <x-sections.stat-card
                    title="Total Penduduk"
                    value="5,432"
                    icon="people"
                    trend="+2.5%"
                    description="Dari tahun lalu"
                    color="primary"
                />

                <x-sections.stat-card
                    title="Jumlah KK"
                    value="1,678"
                    icon="home"
                    trend="+1.8%"
                    description="Kepala Keluarga"
                    color="success"
                />

                <x-sections.stat-card
                    title="UMKM Aktif"
                    value="234"
                    icon="store"
                    trend="+12%"
                    description="Unit usaha"
                    color="warning"
                />

                <x-sections.stat-card
                    title="Luas Wilayah"
                    value="12.5 ha"
                    icon="landscape"
                    description="Hektar"
                    color="info"
                />
            </div>
        </section>

        {{-- STRUKTUR ORGANISASI --}}
        <section class="mb-24">
            <x-sections.section-header
                title="Struktur Organisasi"
                subtitle="Pejabat dan staff Kelurahan"
                size="lg"
            />

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                {{-- Lurah --}}
                <x-ui.card variant="bordered" class="md:col-span-3">
                    <div class="flex flex-col md:flex-row items-center gap-6">
                        <div class="w-24 h-24 rounded-full bg-primary/10 flex items-center justify-center flex-shrink-0">
                            <x-ui.icon name="person" size="xl" color="text-primary" />
                        </div>
                        <div class="text-center md:text-left flex-1">
                            <x-ui.badge variant="primary" class="mb-2">Lurah</x-ui.badge>
                            <h3 class="text-2xl font-bold mb-1">Bapak Lurah</h3>
                            <p class="text-slate-600 dark:text-slate-400">NIP. 19800101 200001 1 001</p>
                            <p class="text-sm text-slate-500 dark:text-slate-500 mt-2">Memimpin dan mengkoordinasi seluruh kegiatan pemerintahan kelurahan</p>
                        </div>
                    </div>
                </x-ui.card>

                {{-- Sekretaris --}}
                <x-ui.card variant="bordered">
                    <div class="text-center">
                        <div class="w-20 h-20 rounded-full bg-primary/10 flex items-center justify-center mx-auto mb-4">
                            <x-ui.icon name="person" size="lg" color="text-primary" />
                        </div>
                        <x-ui.badge variant="info" class="mb-2">Sekretaris</x-ui.badge>
                        <h3 class="text-lg font-bold mb-1">Nama Sekretaris</h3>
                        <p class="text-sm text-slate-600 dark:text-slate-400">NIP. 19850202 200502 2 002</p>
                    </div>
                </x-ui.card>

                {{-- Staff 1 --}}
                <x-ui.card variant="bordered">
                    <div class="text-center">
                        <div class="w-20 h-20 rounded-full bg-primary/10 flex items-center justify-center mx-auto mb-4">
                            <x-ui.icon name="person" size="lg" color="text-primary" />
                        </div>
                        <x-ui.badge variant="success" class="mb-2">Kasi Pemerintahan</x-ui.badge>
                        <h3 class="text-lg font-bold mb-1">Nama Kasi</h3>
                        <p class="text-sm text-slate-600 dark:text-slate-400">NIP. 19900303 201003 1 003</p>
                    </div>
                </x-ui.card>

                {{-- Staff 2 --}}
                <x-ui.card variant="bordered">
                    <div class="text-center">
                        <div class="w-20 h-20 rounded-full bg-primary/10 flex items-center justify-center mx-auto mb-4">
                            <x-ui.icon name="person" size="lg" color="text-primary" />
                        </div>
                        <x-ui.badge variant="warning" class="mb-2">Kasi Kesejahteraan</x-ui.badge>
                        <h3 class="text-lg font-bold mb-1">Nama Kasi</h3>
                        <p class="text-sm text-slate-600 dark:text-slate-400">NIP. 19920404 201204 2 004</p>
                    </div>
                </x-ui.card>
            </div>
        </section>

        {{-- LAYANAN SECTION --}}
        <section class="mb-24">
            <x-sections.section-header
                title="Layanan Kelurahan"
                subtitle="Berbagai layanan yang kami sediakan"
                size="lg"
            />

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <x-ui.card variant="bordered">
                    <x-slot:icon>description</x-slot:icon>
                    <x-slot:title>Surat Menyurat</x-slot:title>

                    <p class="text-slate-600 dark:text-slate-400 mb-4">
                        Pengurusan berbagai jenis surat keterangan secara online maupun offline.
                    </p>

                    <x-slot:footer>
                        <x-ui.button variant="outline" size="sm" class="w-full">
                            Lihat Detail
                        </x-ui.button>
                    </x-slot:footer>
                </x-ui.card>

                <x-ui.card variant="bordered">
                    <x-slot:icon>person_search</x-slot:icon>
                    <x-slot:title>Data Kependudukan</x-slot:title>

                    <p class="text-slate-600 dark:text-slate-400 mb-4">
                        Cek dan update data kependudukan serta informasi administrasi lainnya.
                    </p>

                    <x-slot:footer>
                        <x-ui.button variant="outline" size="sm" class="w-full">
                            Lihat Detail
                        </x-ui.button>
                    </x-slot:footer>
                </x-ui.card>

                <x-ui.card variant="bordered">
                    <x-slot:icon>feedback</x-slot:icon>
                    <x-slot:title>Pengaduan</x-slot:title>

                    <p class="text-slate-600 dark:text-slate-400 mb-4">
                        Sampaikan keluhan, saran, dan aspirasi Anda kepada pemerintah kelurahan.
                    </p>

                    <x-slot:footer>
                        <x-ui.button variant="outline" size="sm" class="w-full">
                            Lihat Detail
                        </x-ui.button>
                    </x-slot:footer>
                </x-ui.card>
            </div>
        </section>

    </main>

    {{-- FOOTER --}}
    <x-layout.footer />

</body>

</html>
