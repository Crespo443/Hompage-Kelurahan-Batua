<!DOCTYPE html>

<html class="light" lang="id">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>Layanan Surat Mandiri Online - Kelurahan Digital</title>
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
                        "display": ["Public Sans", "sans-serif"]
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

<body
    class="bg-background-light dark:bg-background-dark text-slate-900 dark:text-slate-100 font-display transition-colors duration-300">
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
    <header class="relative pt-16 pb-24 overflow-hidden">
        <div class="absolute inset-0 z-0">
            <div class="absolute top-0 right-0 w-1/2 h-full bg-gradient-to-l from-primary/5 to-transparent"></div>
            <div
                class="absolute bottom-0 left-0 w-64 h-64 bg-primary/5 rounded-full blur-3xl -translate-x-1/2 translate-y-1/2">
            </div>
        </div>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="text-center max-w-3xl mx-auto mb-12">
                <h1 class="text-4xl md:text-5xl font-extrabold text-slate-900 dark:text-white mb-6 leading-tight">
                    Layanan Surat <span class="text-primary">Mandiri Online</span>
                </h1>
                <p class="text-lg text-slate-600 dark:text-slate-400 mb-8 leading-relaxed">
                    Urus administrasi kependudukan lebih cepat, mudah, dan transparan dari mana saja tanpa perlu
                    mengantre di kantor kelurahan.
                </p>
                <div class="relative max-w-2xl mx-auto">
                    <div
                        class="flex p-1 bg-white dark:bg-slate-800 rounded-xl shadow-xl border border-slate-100 dark:border-slate-700">
                        <div class="flex items-center pl-4 pr-2 text-slate-400">
                            <span class="material-icons">search</span>
                        </div>
                        <input
                            class="w-full py-3 px-2 bg-transparent border-none focus:ring-0 text-slate-900 dark:text-white placeholder-slate-400"
                            placeholder="Cari layanan surat (cth: Surat Domisili...)" type="text" />
                        <button
                            class="bg-primary text-white px-8 py-3 rounded-lg font-semibold hover:bg-primary/90 transition-colors">Cari</button>
                    </div>
                    <div class="flex flex-wrap justify-center gap-2 mt-4">
                        <span
                            class="text-xs font-medium text-slate-500 dark:text-slate-400 uppercase tracking-wide">Populer:</span>
                        <a class="text-xs bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300 px-3 py-1 rounded-full hover:bg-primary/10 hover:text-primary transition-colors"
                            href="#">Domisili</a>
                        <a class="text-xs bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300 px-3 py-1 rounded-full hover:bg-primary/10 hover:text-primary transition-colors"
                            href="#">SKU</a>
                        <a class="text-xs bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300 px-3 py-1 rounded-full hover:bg-primary/10 hover:text-primary transition-colors"
                            href="#">SKTM</a>
                    </div>
                </div>
            </div>
        </div>
    </header>
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-20">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Services Grid -->
            <div class="lg:col-span-2 space-y-8">
                <div class="flex items-end justify-between">
                    <div>
                        <h2 class="text-2xl font-bold text-slate-900 dark:text-white">Pilih Jenis Layanan</h2>
                        <p class="text-slate-500 dark:text-slate-400">Pilih dokumen yang ingin Anda ajukan hari ini.</p>
                    </div>
                    <a class="text-sm font-semibold text-primary hover:underline flex items-center gap-1"
                        href="#">
                        Lihat Semua <span class="material-icons text-sm">arrow_forward</span>
                    </a>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <!-- Service Card 1 -->
                    <div
                        class="bg-white dark:bg-slate-800 p-6 rounded-xl border border-slate-100 dark:border-slate-700 hover:border-primary/50 dark:hover:border-primary/50 transition-all group shadow-sm hover:shadow-md">
                        <div
                            class="w-12 h-12 bg-primary/10 rounded-lg flex items-center justify-center mb-4 group-hover:bg-primary group-hover:text-white transition-colors text-primary">
                            <span class="material-icons">home</span>
                        </div>
                        <h3 class="text-lg font-bold text-slate-900 dark:text-white mb-2">Surat Keterangan Domisili</h3>
                        <p class="text-sm text-slate-500 dark:text-slate-400 mb-6">Pernyataan resmi tempat tinggal
                            penduduk di wilayah kelurahan.</p>
                        <button
                            class="w-full py-2 bg-slate-50 dark:bg-slate-900 text-primary dark:text-slate-300 font-semibold rounded-lg hover:bg-primary hover:text-white transition-all border border-slate-100 dark:border-slate-700 group-hover:border-primary">Buat
                            Sekarang</button>
                    </div>
                    <!-- Service Card 2 -->
                    <div
                        class="bg-white dark:bg-slate-800 p-6 rounded-xl border border-slate-100 dark:border-slate-700 hover:border-primary/50 dark:hover:border-primary/50 transition-all group shadow-sm hover:shadow-md">
                        <div
                            class="w-12 h-12 bg-primary/10 rounded-lg flex items-center justify-center mb-4 group-hover:bg-primary group-hover:text-white transition-colors text-primary">
                            <span class="material-icons">storefront</span>
                        </div>
                        <h3 class="text-lg font-bold text-slate-900 dark:text-white mb-2">SKU (Keterangan Usaha)</h3>
                        <p class="text-sm text-slate-500 dark:text-slate-400 mb-6">Surat bukti kepemilikan usaha untuk
                            keperluan perbankan/izin.</p>
                        <button
                            class="w-full py-2 bg-slate-50 dark:bg-slate-900 text-primary dark:text-slate-300 font-semibold rounded-lg hover:bg-primary hover:text-white transition-all border border-slate-100 dark:border-slate-700 group-hover:border-primary">Buat
                            Sekarang</button>
                    </div>
                    <!-- Service Card 3 -->
                    <div
                        class="bg-white dark:bg-slate-800 p-6 rounded-xl border border-slate-100 dark:border-slate-700 hover:border-primary/50 dark:hover:border-primary/50 transition-all group shadow-sm hover:shadow-md">
                        <div
                            class="w-12 h-12 bg-primary/10 rounded-lg flex items-center justify-center mb-4 group-hover:bg-primary group-hover:text-white transition-colors text-primary">
                            <span class="material-icons">personal_injury</span>
                        </div>
                        <h3 class="text-lg font-bold text-slate-900 dark:text-white mb-2">Surat Kematian</h3>
                        <p class="text-sm text-slate-500 dark:text-slate-400 mb-6">Pelaporan peristiwa kematian untuk
                            pemutakhiran data kependudukan.</p>
                        <button
                            class="w-full py-2 bg-slate-50 dark:bg-slate-900 text-primary dark:text-slate-300 font-semibold rounded-lg hover:bg-primary hover:text-white transition-all border border-slate-100 dark:border-slate-700 group-hover:border-primary">Buat
                            Sekarang</button>
                    </div>
                    <!-- Service Card 4 -->
                    <div
                        class="bg-white dark:bg-slate-800 p-6 rounded-xl border border-slate-100 dark:border-slate-700 hover:border-primary/50 dark:hover:border-primary/50 transition-all group shadow-sm hover:shadow-md">
                        <div
                            class="w-12 h-12 bg-primary/10 rounded-lg flex items-center justify-center mb-4 group-hover:bg-primary group-hover:text-white transition-colors text-primary">
                            <span class="material-icons">local_shipping</span>
                        </div>
                        <h3 class="text-lg font-bold text-slate-900 dark:text-white mb-2">Pindah Datang</h3>
                        <p class="text-sm text-slate-500 dark:text-slate-400 mb-6">Pengurusan administrasi perpindahan
                            penduduk antar wilayah.</p>
                        <button
                            class="w-full py-2 bg-slate-50 dark:bg-slate-900 text-primary dark:text-slate-300 font-semibold rounded-lg hover:bg-primary hover:text-white transition-all border border-slate-100 dark:border-slate-700 group-hover:border-primary">Buat
                            Sekarang</button>
                    </div>
                    <!-- Service Card 5 -->
                    <div
                        class="bg-white dark:bg-slate-800 p-6 rounded-xl border border-slate-100 dark:border-slate-700 hover:border-primary/50 dark:hover:border-primary/50 transition-all group shadow-sm hover:shadow-md">
                        <div
                            class="w-12 h-12 bg-primary/10 rounded-lg flex items-center justify-center mb-4 group-hover:bg-primary group-hover:text-white transition-colors text-primary">
                            <span class="material-icons">receipt_long</span>
                        </div>
                        <h3 class="text-lg font-bold text-slate-900 dark:text-white mb-2">SKTM (Keterangan Tidak Mampu)
                        </h3>
                        <p class="text-sm text-slate-500 dark:text-slate-400 mb-6">Dokumen pendukung untuk bantuan
                            sosial atau biaya pendidikan.</p>
                        <button
                            class="w-full py-2 bg-slate-50 dark:bg-slate-900 text-primary dark:text-slate-300 font-semibold rounded-lg hover:bg-primary hover:text-white transition-all border border-slate-100 dark:border-slate-700 group-hover:border-primary">Buat
                            Sekarang</button>
                    </div>
                    <!-- Service Card 6 -->
                    <div
                        class="bg-white dark:bg-slate-800 p-6 rounded-xl border border-slate-100 dark:border-slate-700 hover:border-primary/50 dark:hover:border-primary/50 transition-all group shadow-sm hover:shadow-md">
                        <div
                            class="w-12 h-12 bg-primary/10 rounded-lg flex items-center justify-center mb-4 group-hover:bg-primary group-hover:text-white transition-colors text-primary">
                            <span class="material-icons">favorite</span>
                        </div>
                        <h3 class="text-lg font-bold text-slate-900 dark:text-white mb-2">Pengantar Nikah</h3>
                        <p class="text-sm text-slate-500 dark:text-slate-400 mb-6">Syarat awal administrasi pendaftaran
                            pernikahan di KUA/Catatan Sipil.</p>
                        <button
                            class="w-full py-2 bg-slate-50 dark:bg-slate-900 text-primary dark:text-slate-300 font-semibold rounded-lg hover:bg-primary hover:text-white transition-all border border-slate-100 dark:border-slate-700 group-hover:border-primary">Buat
                            Sekarang</button>
                    </div>
                </div>
            </div>
            <!-- Sidebar Widgets -->
            <div class="space-y-6">
                <!-- Tracking Widget -->
                <div
                    class="bg-white dark:bg-slate-800 p-6 rounded-xl border border-slate-100 dark:border-slate-700 shadow-sm sticky top-24">
                    <div class="flex items-center gap-3 mb-6">
                        <div class="w-10 h-10 bg-primary/10 text-primary rounded-lg flex items-center justify-center">
                            <span class="material-icons">track_changes</span>
                        </div>
                        <h3 class="font-bold text-slate-900 dark:text-white">Lacak Status</h3>
                    </div>
                    <p class="text-sm text-slate-500 dark:text-slate-400 mb-4">Masukkan ID pengajuan untuk melihat
                        progress dokumen Anda.</p>
                    <div class="space-y-3">
                        <div>
                            <label
                                class="block text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase mb-1">ID
                                Pengajuan</label>
                            <input
                                class="w-full px-4 py-3 rounded-lg bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 text-slate-900 dark:text-white focus:ring-2 focus:ring-primary focus:border-transparent outline-none transition-all"
                                placeholder="CONTOH: REQ-2023-XXXX" type="text" />
                        </div>
                        <button
                            class="w-full py-3 bg-primary text-white font-bold rounded-lg hover:bg-primary/90 shadow-lg shadow-primary/20 transition-all">Cek
                            Status Pengajuan</button>
                    </div>
                    <!-- Informational Section inside widget -->
                    <div class="mt-8 pt-8 border-t border-slate-100 dark:border-slate-700">
                        <h4 class="text-sm font-bold text-slate-900 dark:text-white mb-4">Mengapa Menggunakan Online?
                        </h4>
                        <ul class="space-y-3">
                            <li class="flex items-start gap-2 text-sm text-slate-600 dark:text-slate-400">
                                <span class="material-icons text-primary text-sm mt-0.5">check_circle</span>
                                Proses verifikasi lebih cepat
                            </li>
                            <li class="flex items-start gap-2 text-sm text-slate-600 dark:text-slate-400">
                                <span class="material-icons text-primary text-sm mt-0.5">check_circle</span>
                                Pantau status secara real-time
                            </li>
                            <li class="flex items-start gap-2 text-sm text-slate-600 dark:text-slate-400">
                                <span class="material-icons text-primary text-sm mt-0.5">check_circle</span>
                                Dokumen digital ber-QR Code
                            </li>
                        </ul>
                    </div>
                </div>
                <!-- Banner Ad/Info -->
                <div
                    class="bg-gradient-to-br from-primary to-blue-700 rounded-xl p-6 text-white overflow-hidden relative group">
                    <div
                        class="absolute -right-4 -bottom-4 opacity-20 transform group-hover:scale-110 transition-transform">
                        <span class="material-icons text-9xl">support_agent</span>
                    </div>
                    <h4 class="text-lg font-bold mb-2 relative z-10">Butuh Bantuan?</h4>
                    <p class="text-sm text-white/80 mb-4 relative z-10">Hubungi petugas pelayanan kami melalui WhatsApp
                        untuk panduan lebih lanjut.</p>
                    <a class="inline-flex items-center gap-2 bg-white text-primary px-4 py-2 rounded-lg text-sm font-bold hover:bg-slate-100 transition-colors relative z-10"
                        href="#">
                        Chat Sekarang
                    </a>
                </div>
            </div>
        </div>
        <!-- How-to Guide -->
        <section class="mt-24">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-bold text-slate-900 dark:text-white">3 Langkah Mudah</h2>
                <p class="text-slate-500 dark:text-slate-400 mt-2">Panduan pengajuan surat online tanpa ribet.</p>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-12 relative">
                <!-- Connecting Line (Desktop) -->
                <div class="hidden md:block absolute top-12 left-0 w-full h-0.5 bg-slate-200 dark:bg-slate-800 z-0">
                </div>
                <!-- Step 1 -->
                <div class="relative z-10 text-center">
                    <div
                        class="w-24 h-24 bg-white dark:bg-slate-800 border-4 border-slate-50 dark:border-slate-900 rounded-full flex items-center justify-center mx-auto mb-6 shadow-xl ring-8 ring-background-light dark:ring-background-dark">
                        <span class="material-icons text-4xl text-primary">edit_note</span>
                    </div>
                    <h4 class="text-lg font-bold text-slate-900 dark:text-white mb-2">1. Isi Formulir</h4>
                    <p class="text-sm text-slate-500 dark:text-slate-400 max-w-xs mx-auto">Lengkapi data diri dan
                        unggah dokumen pendukung yang diperlukan.</p>
                </div>
                <!-- Step 2 -->
                <div class="relative z-10 text-center">
                    <div
                        class="w-24 h-24 bg-white dark:bg-slate-800 border-4 border-slate-50 dark:border-slate-900 rounded-full flex items-center justify-center mx-auto mb-6 shadow-xl ring-8 ring-background-light dark:ring-background-dark">
                        <span class="material-icons text-4xl text-primary">verified_user</span>
                    </div>
                    <h4 class="text-lg font-bold text-slate-900 dark:text-white mb-2">2. Verifikasi Data</h4>
                    <p class="text-sm text-slate-500 dark:text-slate-400 max-w-xs mx-auto">Petugas kelurahan akan
                        meninjau dan memvalidasi pengajuan Anda.</p>
                </div>
                <!-- Step 3 -->
                <div class="relative z-10 text-center">
                    <div
                        class="w-24 h-24 bg-white dark:bg-slate-800 border-4 border-slate-50 dark:border-slate-900 rounded-full flex items-center justify-center mx-auto mb-6 shadow-xl ring-8 ring-background-light dark:ring-background-dark">
                        <span class="material-icons text-4xl text-primary">cloud_download</span>
                    </div>
                    <h4 class="text-lg font-bold text-slate-900 dark:text-white mb-2">3. Unduh Dokumen</h4>
                    <p class="text-sm text-slate-500 dark:text-slate-400 max-w-xs mx-auto">Setelah disetujui, surat
                        dapat langsung diunduh dalam format PDF atau diambil.</p>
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
