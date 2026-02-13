<!DOCTYPE html>

<html lang="id">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Public+Sans:wght@300;400;500;600;700&amp;display=swap"
        rel="stylesheet" />
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet" />
    <link
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap"
        rel="stylesheet" />
    <script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        "primary": "#1152d4",
                        "background-light": "#f6f6f8",
                        "background-dark": "#101622",
                    },
                    fontFamily: {
                        "display": ["Public Sans"]
                    },
                    borderRadius: {
                        "DEFAULT": "0.25rem",
                        "lg": "0.5rem",
                        "xl": "0.75rem",
                        "full": "9999px"
                    },
                },
            },
        }
    </script>
    <title>Profil Kelurahan &amp; Struktur Organisasi</title>
</head>

<body
    class="font-display bg-background-light dark:bg-background-dark text-slate-800 dark:text-slate-200 transition-colors duration-200">
    <!-- Top Navigation -->
    <nav class="sticky top-0 z-50 bg-white/80 dark:bg-background-dark/80 backdrop-blur-md border-b border-primary/10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16 items-center">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 bg-primary rounded-lg flex items-center justify-center">
                        <span class="material-icons text-white">account_balance</span>
                    </div>
                    <div>
                        <h1 class="font-bold text-lg leading-tight text-primary">Kelurahan Digital</h1>
                        <p class="text-xs text-slate-500 dark:text-slate-400">Pemerintahan Kota Modern</p>
                    </div>
                </div>
                <div class="hidden md:flex space-x-8">

                    <a class="text-sm font-medium hover:text-primary transition-colors" href="/">Profil</a>
                    <a class="text-sm font-medium hover:text-primary transition-colors" href="/data-kelurahan">Data
                        Kelurahan</a>
                    <a class="text-sm font-medium hover:text-primary transition-colors" href="/cek-data">Cek Data</a>
                    <a class="text-sm font-medium hover:text-primary transition-colors" href="/surat-online">Surat
                        Online</a>
                    <a class="text-sm font-medium hover:text-primary transition-colors" href="/publikasi">Publikasi</a>
                    <a class="text-sm font-medium hover:text-primary transition-colors"
                        href="/parawisata">Parawisata</a>
                    <a class="text-sm font-medium hover:text-primary transition-colors" href="/umkm">Umkm</a>
                    <a class="text-sm font-medium hover:text-primary transition-colors" href="/pengaduan">Pengaduan</a>
                    <a class="text-sm font-medium hover:text-primary transition-colors" href="/kontak">Kontak</a>

                </div>
            </div>
    </nav>
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <!-- Hero Header -->
        <header class="mb-16 text-center">
            <h2 class="text-4xl font-extrabold text-slate-900 dark:text-white mb-4">Profil Kelurahan</h2>
            <div class="w-24 h-1.5 bg-primary mx-auto rounded-full mb-6"></div>
            <p class="max-w-2xl mx-auto text-slate-600 dark:text-slate-400 text-lg">
                Membangun lingkungan yang harmonis, transparan, dan berdaya saing melalui pelayanan publik yang prima
                dan inovasi digital.
            </p>
        </header>
        <!-- Visi & Misi Section -->
        <section class="mb-24 scroll-mt-24" id="visi-misi">
            <div class="grid lg:grid-cols-2 gap-12 items-center">
                <div class="space-y-8">
                    <div class="bg-white dark:bg-slate-900 p-8 rounded-xl shadow-sm border-l-4 border-primary">
                        <div class="flex items-center gap-3 mb-4">
                            <span class="material-icons text-primary">visibility</span>
                            <h3 class="text-2xl font-bold">Visi</h3>
                        </div>
                        <p class="text-xl italic text-slate-700 dark:text-slate-300 leading-relaxed">
                            "Menjadi Kelurahan yang unggul dalam pelayanan, mandiri dalam ekonomi, dan religius dalam
                            tatanan kehidupan bermasyarakat."
                        </p>
                    </div>
                    <div class="bg-white dark:bg-slate-900 p-8 rounded-xl shadow-sm">
                        <div class="flex items-center gap-3 mb-6">
                            <span class="material-icons text-primary">assignment_turned_in</span>
                            <h3 class="text-2xl font-bold">Misi</h3>
                        </div>
                        <ul class="space-y-4">
                            <li class="flex gap-4">
                                <span
                                    class="flex-none w-6 h-6 rounded-full bg-primary/10 text-primary flex items-center justify-center text-xs font-bold">1</span>
                                <p class="text-slate-600 dark:text-slate-400">Meningkatkan kualitas sumber daya manusia
                                    melalui program pemberdayaan masyarakat.</p>
                            </li>
                            <li class="flex gap-4">
                                <span
                                    class="flex-none w-6 h-6 rounded-full bg-primary/10 text-primary flex items-center justify-center text-xs font-bold">2</span>
                                <p class="text-slate-600 dark:text-slate-400">Mewujudkan tata kelola pemerintahan yang
                                    bersih, transparan, dan akuntabel.</p>
                            </li>
                            <li class="flex gap-4">
                                <span
                                    class="flex-none w-6 h-6 rounded-full bg-primary/10 text-primary flex items-center justify-center text-xs font-bold">3</span>
                                <p class="text-slate-600 dark:text-slate-400">Mempercepat pembangunan infrastruktur yang
                                    merata dan berkelanjutan.</p>
                            </li>
                        </ul>
                    </div>
                </div>
                <div class="relative group">
                    <div class="absolute -inset-4 bg-primary/5 rounded-2xl group-hover:bg-primary/10 transition-colors">
                    </div>
                    <img alt="Gedung Kantor" class="relative rounded-xl shadow-2xl w-full h-[450px] object-cover"
                        data-alt="Modern government building exterior with flags"
                        src="https://lh3.googleusercontent.com/aida-public/AB6AXuCmqx29eE2kmcSkhvH_OrL-ylbH9G3A-kBfSBWpvQGoxuzoFDQh425jextGRsLFzJAIhhZe8kT4mwN7PScgAK2JngQfwLdOA0RAiW2cnoC-Lkfj42q4n5z4tHfcUoROtg-gNckqtMF_P8tX9b1mukN5EMv33jfCe75t5ncBYlQ9g_l6G1k6dxbIYrXXcf_500zYg-HGyWJx0YFUMD9DyFyqxqDMTrC-kESxV1fAxf8HmS4uJJ94ScZYpVFfYvqmE3xwWMIu6mO8DpDX" />
                </div>
            </div>
        </section>
        <!-- Struktur Organisasi Section -->
        <section class="mb-24 scroll-mt-24" id="struktur">
            <div class="text-center mb-12">
                <span class="text-primary font-bold tracking-widest uppercase text-sm">Organisasi</span>
                <h3 class="text-3xl font-bold mt-2">Struktur Pemerintahan</h3>
            </div>
            <div class="overflow-x-auto pb-8">
                <div class="min-w-[800px] flex flex-col items-center">
                    <!-- Lurah -->
                    <div class="mb-12 relative">
                        <div
                            class="bg-white dark:bg-slate-900 border-2 border-primary p-4 rounded-xl shadow-lg w-64 text-center">
                            <img alt="Lurah"
                                class="w-20 h-20 rounded-full mx-auto mb-3 object-cover border-2 border-primary/20"
                                data-alt="Professional male portrait in formal suit"
                                src="https://lh3.googleusercontent.com/aida-public/AB6AXuBoHbr0oG-5-ZBzwQzM9GeUloMKTPEpyF8GolnJkxHWQeES8BQ9id4wExYkRWkr_DRIbmBvObPYR-GErLi-W1HQw8LrruMEN-FakTV_Ym1Y9wuxqEFnuShkB_fZYanNbSRKgoSb8CQ7zL3vurR3LApVaA72Wk-QTHXFu_g0CNc3AbifDAisR3yXkXM5VGb4SJCV6JYxOdWb4vF-h5TjTaffEBFfVIoonVb720qTbYh-i_o0wd6R8WfnHX6NxvwdXuZCjpLv4wEOUSPQ" />
                            <h4 class="font-bold text-slate-900 dark:text-white">Bpk. Ahmad Fauzi, S.STP</h4>
                            <p class="text-sm text-primary font-medium">Lurah</p>
                        </div>
                        <div class="absolute left-1/2 -bottom-12 w-0.5 h-12 bg-primary/30 -translate-x-1/2"></div>
                    </div>
                    <!-- Sekretaris -->
                    <div class="mb-12 relative">
                        <div
                            class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 p-4 rounded-xl shadow-md w-60 text-center">
                            <img alt="Sekretaris" class="w-16 h-16 rounded-full mx-auto mb-3 object-cover"
                                data-alt="Professional female portrait in business attire"
                                src="https://lh3.googleusercontent.com/aida-public/AB6AXuBZNbYd_yknze_7KUk1cEt5zknTB9RJyguJxvQ2MHKM5-TEiUyoKPBezcRG1xRE3AzdyrOIAMwclZPNe_vwelk3OB42WCmYoRTouk7DAK5TxRkzm6NozUmhCVFK5nTAEpTWrCh42d465uZK0gULNin5x7u1M2zJTzTPqbM6d8FxkHVlvYhoul42AyjqVIXofQRGw2doa-33ggbIo1B2ETqd5pT8EEeMrqBHw8TCyxoQvvZZDTi-si2FZ2UR2t6rHynQFu5uRF66tX3E" />
                            <h4 class="font-bold text-slate-900 dark:text-white">Ibu Sarah Wijaya</h4>
                            <p class="text-sm text-slate-500 font-medium">Sekretaris Kelurahan</p>
                        </div>
                        <div class="absolute left-1/2 -bottom-12 w-0.5 h-12 bg-primary/30 -translate-x-1/2"></div>
                        <div class="absolute left-1/2 -bottom-12 w-[600px] h-0.5 bg-primary/30 -translate-x-1/2"></div>
                    </div>
                    <!-- Kasi Row -->
                    <div class="grid grid-cols-3 gap-8">
                        <div class="relative pt-12">
                            <div class="absolute top-0 left-1/2 w-0.5 h-12 bg-primary/30 -translate-x-1/2"></div>
                            <div
                                class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 p-4 rounded-xl shadow-md w-56 text-center">
                                <h4 class="font-bold text-slate-900 dark:text-white text-sm">Andi Setiawan</h4>
                                <p class="text-xs text-slate-500 mt-1 uppercase">Kasi Pemerintahan</p>
                            </div>
                        </div>
                        <div class="relative pt-12">
                            <div class="absolute top-0 left-1/2 w-0.5 h-12 bg-primary/30 -translate-x-1/2"></div>
                            <div
                                class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 p-4 rounded-xl shadow-md w-56 text-center">
                                <h4 class="font-bold text-slate-900 dark:text-white text-sm">Maya Kurnia</h4>
                                <p class="text-xs text-slate-500 mt-1 uppercase">Kasi Ekonomi &amp; Pembangunan</p>
                            </div>
                        </div>
                        <div class="relative pt-12">
                            <div class="absolute top-0 left-1/2 w-0.5 h-12 bg-primary/30 -translate-x-1/2"></div>
                            <div
                                class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 p-4 rounded-xl shadow-md w-56 text-center">
                                <h4 class="font-bold text-slate-900 dark:text-white text-sm">Budi Santoso</h4>
                                <p class="text-xs text-slate-500 mt-1 uppercase">Kasi Kesejahteraan Rakyat</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- Sejarah Section -->
        <section class="mb-24 scroll-mt-24" id="sejarah">
            <div
                class="bg-white dark:bg-slate-900 rounded-2xl overflow-hidden shadow-sm border border-slate-100 dark:border-slate-800">
                <div class="grid md:grid-cols-2">
                    <div class="relative h-64 md:h-auto">
                        <img alt="Sejarah" class="absolute inset-0 w-full h-full object-cover grayscale opacity-80"
                            data-alt="Vintage black and white city street photo"
                            src="https://lh3.googleusercontent.com/aida-public/AB6AXuCuxm8ex8d5aEy7P0B4tmNedfUP1L1l5oWzd3-xpGTty0GonFq9b2T2wRjcGPtBMjOe6cSQq07ppykiRS8quqAMBo2s_FUuwz1nM9IS0U3PYma4zZTvjdLzrH2R--L15V4M2h0DEeAtd1-nfAKqlhuwH4uAX-Uu8_2fBeHpd2UbBBCcSH9uBpyEIGQZAhoNAJZONEyIR1-asnWQyiNVu_D-Kx7HNij2qFY_psr30T1Lw9HTKmzbaepaERBHB8olXwGhGUXh8XgZL4YX" />
                        <div class="absolute inset-0 bg-primary/10 mix-blend-multiply"></div>
                    </div>
                    <div class="p-8 md:p-12 lg:p-16">
                        <span class="text-primary font-bold tracking-widest uppercase text-sm">Napak Tilas</span>
                        <h3 class="text-3xl font-bold mt-2 mb-6 text-slate-900 dark:text-white">Sejarah Kelurahan</h3>
                        <div
                            class="prose prose-slate dark:prose-invert max-w-none space-y-4 text-slate-600 dark:text-slate-400">
                            <p>
                                Berdiri sejak tahun 1978, Kelurahan ini awalnya merupakan wilayah perkebunan karet yang
                                kemudian berkembang menjadi pusat pemukiman penduduk seiring dengan pesatnya urbanisasi
                                di kota ini.
                            </p>
                            <p>
                                Nama kelurahan ini diambil dari pepohonan rimbun yang dahulu menaungi jalan-jalan utama.
                                Pada tahun 1995, wilayah ini secara resmi ditetapkan sebagai pusat administrasi mandiri
                                untuk mendukung pertumbuhan ekonomi lokal.
                            </p>
                            <p>
                                Kini, kami bertransformasi menjadi kawasan "Smart Village" yang mengintegrasikan
                                kearifan lokal dengan teknologi modern untuk memudahkan kehidupan seluruh warga.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- Geografis & Demografis Section -->
        <section class="mb-12 scroll-mt-24" id="statistik">
            <div class="text-center mb-12">
                <span class="text-primary font-bold tracking-widest uppercase text-sm">Data Wilayah</span>
                <h3 class="text-3xl font-bold mt-2">Geografis &amp; Demografis</h3>
            </div>
            <div class="grid lg:grid-cols-3 gap-8">
                <!-- Map Card -->
                <div
                    class="lg:col-span-2 bg-white dark:bg-slate-900 rounded-xl shadow-sm border border-slate-100 dark:border-slate-800 overflow-hidden h-[400px] relative">
                    <div
                        class="absolute inset-0 bg-slate-200 animate-pulse flex items-center justify-center text-slate-400">
                        <img alt="Peta" class="w-full h-full object-cover"
                            data-alt="Simplified city map overview with boundaries" data-location="Jakarta, Indonesia"
                            src="https://lh3.googleusercontent.com/aida-public/AB6AXuBVEyIa6kOALH7rgmVDaUpurql9U3B8OgQZ0duj9kporgcnZfieXNKxZ2Fkp1ZTrI-Eho7svcoum_lkTFTN0kXv2gLs7SJgO4-fH7djKfcBRJ0wrZUxzTSB6GLqDtr0aCe_HDh1-kjwq-SzmHLZNijvQMeTIXQScdzevyRTEXhYDPx_EMUkFHADahkia6-rHHtfSi6x7BoVCO5wDEfJ3_RdEQZ2gElRLzwJ0Acj1gSIZe43eON53YnJcCpHej5fNhkPC5PrJXxktOdR" />
                    </div>
                    <div
                        class="absolute top-4 left-4 bg-white/90 dark:bg-slate-900/90 backdrop-blur p-4 rounded-lg shadow-md border border-slate-100 dark:border-slate-800">
                        <h4 class="font-bold text-sm mb-1">Batas Wilayah</h4>
                        <ul class="text-xs text-slate-600 dark:text-slate-400 space-y-1">
                            <li><span class="font-semibold">Utara:</span> Kelurahan Kebon Jeruk</li>
                            <li><span class="font-semibold">Selatan:</span> Kelurahan Palmerah</li>
                            <li><span class="font-semibold">Barat:</span> Kelurahan Kembangan</li>
                            <li><span class="font-semibold">Timur:</span> Kelurahan Slipi</li>
                        </ul>
                    </div>
                </div>
                <!-- Stats Grid -->
                <div class="grid grid-cols-1 gap-4">
                    <div
                        class="bg-white dark:bg-slate-900 p-6 rounded-xl shadow-sm border border-slate-100 dark:border-slate-800 flex items-center gap-5">
                        <div class="w-12 h-12 rounded-lg bg-primary/10 flex items-center justify-center text-primary">
                            <span class="material-icons">square_foot</span>
                        </div>
                        <div>
                            <p class="text-sm text-slate-500">Luas Wilayah</p>
                            <h4 class="text-xl font-bold">4.25 <span class="text-sm font-normal">km²</span></h4>
                        </div>
                    </div>
                    <div
                        class="bg-white dark:bg-slate-900 p-6 rounded-xl shadow-sm border border-slate-100 dark:border-slate-800 flex items-center gap-5">
                        <div class="w-12 h-12 rounded-lg bg-primary/10 flex items-center justify-center text-primary">
                            <span class="material-icons">people</span>
                        </div>
                        <div>
                            <p class="text-sm text-slate-500">Total Penduduk</p>
                            <h4 class="text-xl font-bold">12,480 <span class="text-sm font-normal">Jiwa</span></h4>
                        </div>
                    </div>
                    <div
                        class="bg-white dark:bg-slate-900 p-6 rounded-xl shadow-sm border border-slate-100 dark:border-slate-800 flex items-center gap-5">
                        <div class="w-12 h-12 rounded-lg bg-primary/10 flex items-center justify-center text-primary">
                            <span class="material-icons">home</span>
                        </div>
                        <div>
                            <p class="text-sm text-slate-500">Jumlah RT / RW</p>
                            <h4 class="text-xl font-bold">48 / 12</h4>
                        </div>
                    </div>
                    <div
                        class="bg-primary p-6 rounded-xl shadow-lg shadow-primary/30 flex items-center gap-5 text-white">
                        <div class="w-12 h-12 rounded-lg bg-white/20 flex items-center justify-center">
                            <span class="material-icons">trending_up</span>
                        </div>
                        <div>
                            <p class="text-sm text-white/80">Pertumbuhan Thn Ini</p>
                            <h4 class="text-xl font-bold">+2.4%</h4>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>
    <!-- Footer -->
    <footer class="bg-white dark:bg-slate-950 border-t border-slate-200 dark:border-slate-900 py-12 mt-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid md:grid-cols-3 gap-12">
                <div>
                    <div class="flex items-center gap-3 mb-6">
                        <div class="w-8 h-8 bg-primary rounded flex items-center justify-center">
                            <span class="material-icons text-white text-sm">account_balance</span>
                        </div>
                        <h4 class="font-bold text-lg text-primary">Kelurahan Digital</h4>
                    </div>
                    <p class="text-slate-500 text-sm leading-relaxed">
                        Memberikan kemudahan akses informasi dan layanan publik bagi seluruh warga demi terwujudnya
                        masyarakat yang sejahtera.
                    </p>
                </div>
                <div>
                    <h5 class="font-bold mb-6">Hubungi Kami</h5>
                    <ul class="space-y-4 text-sm text-slate-500">
                        <li class="flex items-start gap-3">
                            <span class="material-icons text-primary text-sm mt-0.5">place</span>
                            <span>Jl. Merdeka No. 123, Pusat Kota</span>
                        </li>
                        <li class="flex items-center gap-3">
                            <span class="material-icons text-primary text-sm">call</span>
                            <span>(021) 1234-5678</span>
                        </li>
                        <li class="flex items-center gap-3">
                            <span class="material-icons text-primary text-sm">email</span>
                            <span>info@kelurahan-digital.go.id</span>
                        </li>
                    </ul>
                </div>
                <div>
                    <h5 class="font-bold mb-6">Media Sosial</h5>
                    <div class="flex gap-4">
                        <a class="w-10 h-10 rounded-full bg-slate-100 dark:bg-slate-900 flex items-center justify-center text-slate-600 hover:bg-primary hover:text-white transition-all"
                            href="#">
                            <span class="material-icons text-sm">facebook</span>
                        </a>
                        <a class="w-10 h-10 rounded-full bg-slate-100 dark:bg-slate-900 flex items-center justify-center text-slate-600 hover:bg-primary hover:text-white transition-all"
                            href="#">
                            <span class="material-icons text-sm">language</span>
                        </a>
                        <a class="w-10 h-10 rounded-full bg-slate-100 dark:bg-slate-900 flex items-center justify-center text-slate-600 hover:bg-primary hover:text-white transition-all"
                            href="#">
                            <span class="material-icons text-sm">camera_alt</span>
                        </a>
                    </div>
                </div>
            </div>
            <div class="border-t border-slate-100 dark:border-slate-900 mt-12 pt-8 text-center text-slate-400 text-xs">
                © 2024 Kelurahan Digital. Hak Cipta Dilindungi Undang-Undang.
            </div>
        </div>
    </footer>
</body>

</html>
