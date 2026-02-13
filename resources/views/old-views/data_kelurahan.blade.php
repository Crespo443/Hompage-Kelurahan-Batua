<!DOCTYPE html>

<html lang="id">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>Pusat Data &amp; Informasi Kelurahan</title>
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
    <style>
        body {
            font-family: 'Public Sans', sans-serif;
        }
    </style>
</head>

<body class="bg-background-light dark:bg-background-dark text-slate-800 dark:text-slate-200">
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
    <!-- Hero Section -->
    <header class="relative py-20 overflow-hidden">
        <div class="absolute inset-0 bg-primary/5 dark:bg-primary/10 -z-10"></div>
        <div class="absolute -top-24 -right-24 w-96 h-96 bg-primary/10 rounded-full blur-3xl"></div>
        <div class="absolute -bottom-24 -left-24 w-96 h-96 bg-primary/10 rounded-full blur-3xl"></div>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h1 class="text-4xl md:text-6xl font-extrabold text-slate-900 dark:text-white mb-6">
                Pusat Data &amp; Informasi Kelurahan
            </h1>
            <p class="text-lg text-slate-600 dark:text-slate-400 max-w-2xl mx-auto mb-10 leading-relaxed">
                Akses transparansi data kependudukan, wilayah, dan administrasi secara real-time untuk pelayanan publik
                yang lebih baik.
            </p>
            <div class="max-w-3xl mx-auto relative">
                <div class="absolute inset-y-0 left-5 flex items-center pointer-events-none">
                    <span class="material-icons text-slate-400">search</span>
                </div>
                <input
                    class="w-full pl-14 pr-32 py-5 rounded-xl border-none shadow-xl shadow-primary/10 focus:ring-2 focus:ring-primary dark:bg-slate-800 dark:text-white"
                    placeholder="Cari data kependudukan, lahan, atau statistik..." type="text" />
                <button
                    class="absolute right-2 top-2 bottom-2 px-6 bg-primary text-white font-semibold rounded-lg hover:bg-primary/90 transition-all flex items-center gap-2">
                    Cari Data
                </button>
            </div>
            <div class="mt-6 flex flex-wrap justify-center gap-4 text-sm text-slate-500">
                <span>Populer:</span>
                <a class="hover:text-primary border-b border-slate-300 dark:border-slate-700" href="#">Jumlah
                    Penduduk</a>
                <a class="hover:text-primary border-b border-slate-300 dark:border-slate-700" href="#">Peta
                    Wilayah</a>
                <a class="hover:text-primary border-b border-slate-300 dark:border-slate-700" href="#">Izin
                    Domisili</a>
            </div>
        </div>
    </header>
    <!-- Main Categories -->
    <section class="py-16 bg-white dark:bg-background-dark">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <!-- Population Card -->
                <div
                    class="group p-8 rounded-xl bg-background-light dark:bg-slate-800/50 border border-slate-100 dark:border-slate-700 hover:border-primary/50 hover:shadow-2xl hover:shadow-primary/5 transition-all duration-300">
                    <div
                        class="w-14 h-14 bg-primary/10 rounded-xl flex items-center justify-center mb-6 group-hover:bg-primary group-hover:text-white transition-colors text-primary">
                        <span class="material-icons text-3xl">people</span>
                    </div>
                    <h3 class="text-2xl font-bold mb-2">Kependudukan</h3>
                    <p class="text-slate-500 dark:text-slate-400 mb-6">Informasi demografi, jenis kelamin, usia, dan
                        persebaran penduduk.</p>
                    <div
                        class="p-4 bg-white dark:bg-slate-900 rounded-lg border border-slate-200 dark:border-slate-700">
                        <div class="flex justify-between items-end">
                            <div>
                                <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Total Penduduk
                                </p>
                                <p class="text-2xl font-bold text-primary">5,432</p>
                            </div>
                            <span
                                class="text-xs font-medium text-emerald-500 bg-emerald-500/10 px-2 py-1 rounded-full">+2.4%</span>
                        </div>
                    </div>
                </div>
                <!-- Land & Territory Card -->
                <div
                    class="group p-8 rounded-xl bg-background-light dark:bg-slate-800/50 border border-slate-100 dark:border-slate-700 hover:border-primary/50 hover:shadow-2xl hover:shadow-primary/5 transition-all duration-300">
                    <div
                        class="w-14 h-14 bg-primary/10 rounded-xl flex items-center justify-center mb-6 group-hover:bg-primary group-hover:text-white transition-colors text-primary">
                        <span class="material-icons text-3xl">map</span>
                    </div>
                    <h3 class="text-2xl font-bold mb-2">Lahan &amp; Wilayah</h3>
                    <p class="text-slate-500 dark:text-slate-400 mb-6">Data batas wilayah, luas lahan, jumlah RT/RW dan
                        zonasi penggunaan lahan.</p>
                    <div
                        class="p-4 bg-white dark:bg-slate-900 rounded-lg border border-slate-200 dark:border-slate-700">
                        <div class="flex justify-between items-end">
                            <div>
                                <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Luas Wilayah
                                </p>
                                <p class="text-2xl font-bold text-primary text-nowrap">128.5 Ha</p>
                            </div>
                            <span
                                class="text-xs font-medium text-slate-500 bg-slate-100 dark:bg-slate-800 px-2 py-1 rounded-full">42
                                RT / 8 RW</span>
                        </div>
                    </div>
                </div>
                <!-- Administration Card -->
                <div
                    class="group p-8 rounded-xl bg-background-light dark:bg-slate-800/50 border border-slate-100 dark:border-slate-700 hover:border-primary/50 hover:shadow-2xl hover:shadow-primary/5 transition-all duration-300">
                    <div
                        class="w-14 h-14 bg-primary/10 rounded-xl flex items-center justify-center mb-6 group-hover:bg-primary group-hover:text-white transition-colors text-primary">
                        <span class="material-icons text-3xl">description</span>
                    </div>
                    <h3 class="text-2xl font-bold mb-2">Administrasi</h3>
                    <p class="text-slate-500 dark:text-slate-400 mb-6">Rekapitulasi layanan surat menyurat, sertifikasi,
                        dan administrasi kependudukan.</p>
                    <div
                        class="p-4 bg-white dark:bg-slate-900 rounded-lg border border-slate-200 dark:border-slate-700">
                        <div class="flex justify-between items-end">
                            <div>
                                <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Layanan Selesai
                                </p>
                                <p class="text-2xl font-bold text-primary">1,208</p>
                            </div>
                            <span
                                class="text-xs font-medium text-emerald-500 bg-emerald-500/10 px-2 py-1 rounded-full">Bulan
                                Ini</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Statistics Section -->
    <section class="py-20 bg-background-light dark:bg-slate-900/50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row justify-between items-start md:items-end mb-12 gap-4">
                <div>
                    <h2 class="text-3xl font-bold mb-2">Highlight Statistik</h2>
                    <p class="text-slate-500">Pertumbuhan penduduk dan tren administrasi selama 5 tahun terakhir.</p>
                </div>
                <div class="flex gap-2">
                    <button
                        class="px-4 py-2 bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded text-sm font-medium hover:bg-slate-50 transition-colors">Unduh
                        Laporan</button>
                    <button
                        class="px-4 py-2 bg-primary text-white rounded text-sm font-medium hover:bg-primary/90 transition-colors">Lihat
                        Semua Detail</button>
                </div>
            </div>
            <div
                class="bg-white dark:bg-slate-800 p-8 rounded-2xl shadow-sm border border-slate-100 dark:border-slate-700">
                <div class="mb-8">
                    <h4 class="text-lg font-bold mb-1">Pertumbuhan Populasi Tahunan</h4>
                    <p class="text-sm text-slate-500">Satuan: Ribu Jiwa</p>
                </div>
                <div
                    class="relative h-80 flex items-end justify-between gap-4 md:gap-8 px-4 border-b border-slate-100 dark:border-slate-700">
                    <!-- Grid Lines -->
                    <div
                        class="absolute inset-x-0 top-0 h-full flex flex-col justify-between -z-0 pointer-events-none opacity-50">
                        <div class="border-t border-slate-100 dark:border-slate-700 w-full h-0"></div>
                        <div class="border-t border-slate-100 dark:border-slate-700 w-full h-0"></div>
                        <div class="border-t border-slate-100 dark:border-slate-700 w-full h-0"></div>
                        <div class="border-t border-slate-100 dark:border-slate-700 w-full h-0"></div>
                    </div>
                    <!-- Bars -->
                    <div class="flex-1 flex flex-col items-center gap-4 group cursor-pointer relative z-10">
                        <div
                            class="w-full bg-primary/20 group-hover:bg-primary/40 rounded-t-lg transition-all h-[40%] flex items-end justify-center relative">
                            <span
                                class="absolute -top-8 text-sm font-bold opacity-0 group-hover:opacity-100 transition-opacity">4.2k</span>
                        </div>
                        <span class="text-sm font-medium text-slate-500">2020</span>
                    </div>
                    <div class="flex-1 flex flex-col items-center gap-4 group cursor-pointer relative z-10">
                        <div
                            class="w-full bg-primary/30 group-hover:bg-primary/50 rounded-t-lg transition-all h-[55%] flex items-end justify-center relative">
                            <span
                                class="absolute -top-8 text-sm font-bold opacity-0 group-hover:opacity-100 transition-opacity">4.5k</span>
                        </div>
                        <span class="text-sm font-medium text-slate-500">2021</span>
                    </div>
                    <div class="flex-1 flex flex-col items-center gap-4 group cursor-pointer relative z-10">
                        <div
                            class="w-full bg-primary/50 group-hover:bg-primary/70 rounded-t-lg transition-all h-[65%] flex items-end justify-center relative">
                            <span
                                class="absolute -top-8 text-sm font-bold opacity-0 group-hover:opacity-100 transition-opacity">4.8k</span>
                        </div>
                        <span class="text-sm font-medium text-slate-500">2022</span>
                    </div>
                    <div class="flex-1 flex flex-col items-center gap-4 group cursor-pointer relative z-10">
                        <div
                            class="w-full bg-primary/70 group-hover:bg-primary/90 rounded-t-lg transition-all h-[80%] flex items-end justify-center relative">
                            <span
                                class="absolute -top-8 text-sm font-bold opacity-0 group-hover:opacity-100 transition-opacity">5.1k</span>
                        </div>
                        <span class="text-sm font-medium text-slate-500">2023</span>
                    </div>
                    <div class="flex-1 flex flex-col items-center gap-4 group cursor-pointer relative z-10">
                        <div
                            class="w-full bg-primary group-hover:bg-primary/90 rounded-t-lg transition-all h-[95%] flex items-end justify-center relative">
                            <span
                                class="absolute -top-8 text-sm font-bold opacity-0 group-hover:opacity-100 transition-opacity">5.4k</span>
                        </div>
                        <span class="text-sm font-medium text-slate-900 dark:text-white font-bold">2024</span>
                    </div>
                </div>
            </div>
        </div>
    </section>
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
