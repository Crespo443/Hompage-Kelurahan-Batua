<!DOCTYPE html>

<html lang="id">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>Pusat UMKM &amp; Ekonomi Kreatif Kelurahan</title>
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
                        "primary": "#0d7ff2",
                        "background-light": "#f5f7f8",
                        "background-dark": "#101922",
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

<body class="bg-background-light dark:bg-background-dark font-display text-slate-800 dark:text-slate-200">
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
                    <a class="text-sm font-medium hover:text-primary transition-colors" href="/data-kelurahan">DataKelurahan</a>
                    <a class="text-sm font-medium hover:text-primary transition-colors" href="/cek-data">Cek Data</a>
                    <a class="text-sm font-medium hover:text-primary transition-colors" href="/surat-online">Surat Online</a>
                    <a class="text-sm font-medium hover:text-primary transition-colors" href="/publikasi">Publikasi</a>
                    <a class="text-sm font-medium hover:text-primary transition-colors" href="/parawisata">Parawisata</a>
                    <a class="text-sm font-medium hover:text-primary transition-colors" href="/umkm">Umkm</a>
                    <a class="text-sm font-medium hover:text-primary transition-colors" href="/pengaduan">Pengaduan</a>
                    <a class="text-sm font-medium hover:text-primary transition-colors" href="/kontak">Kontak</a>

                </div>
            </div>
    </nav>
    <!-- Hero Section -->
    <section
        class="relative bg-white dark:bg-background-dark pt-16 pb-24 border-b border-slate-100 dark:border-slate-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h2 class="text-4xl md:text-5xl font-extrabold text-slate-900 dark:text-white mb-6">
                Dukung Produk Lokal <span class="text-primary">Kelurahan Kami</span>
            </h2>
            <p class="text-lg text-slate-500 dark:text-slate-400 max-w-2xl mx-auto mb-10">
                Temukan berbagai produk berkualitas dari pengrajin, kuliner, dan jasa kreatif terbaik di lingkungan
                sekitar kita.
            </p>
            <div class="max-w-3xl mx-auto relative group">
                <div class="absolute inset-y-0 left-5 flex items-center pointer-events-none">
                    <span
                        class="material-icons text-slate-400 group-focus-within:text-primary transition-colors">search</span>
                </div>
                <input
                    class="w-full pl-14 pr-32 py-5 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-2xl focus:ring-2 focus:ring-primary focus:border-transparent outline-none transition-all shadow-sm"
                    placeholder="Cari produk atau nama UMKM..." type="text" />
                <button
                    class="absolute right-3 top-2.5 bottom-2.5 bg-primary text-white px-8 rounded-xl font-semibold hover:bg-blue-600 transition-all">Cari</button>
            </div>
            <div class="mt-8 flex flex-wrap justify-center gap-3">
                <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider block w-full mb-2">Pencarian
                    Populer:</span>
                <span
                    class="px-4 py-1.5 bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300 rounded-full text-sm hover:bg-primary/10 hover:text-primary cursor-pointer transition-colors border border-slate-200 dark:border-slate-700">Keripik
                    Tempe</span>
                <span
                    class="px-4 py-1.5 bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300 rounded-full text-sm hover:bg-primary/10 hover:text-primary cursor-pointer transition-colors border border-slate-200 dark:border-slate-700">Batik
                    Tulis</span>
                <span
                    class="px-4 py-1.5 bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300 rounded-full text-sm hover:bg-primary/10 hover:text-primary cursor-pointer transition-colors border border-slate-200 dark:border-slate-700">Service
                    Laptop</span>
                <span
                    class="px-4 py-1.5 bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300 rounded-full text-sm hover:bg-primary/10 hover:text-primary cursor-pointer transition-colors border border-slate-200 dark:border-slate-700">Kopi
                    Lokal</span>
            </div>
        </div>
    </section>
    <!-- Main Content -->
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <div class="flex flex-col lg:flex-row gap-12">
            <!-- Product Grid -->
            <div class="lg:w-3/4">
                <div class="flex justify-between items-end mb-8">
                    <div>
                        <h3 class="text-2xl font-bold text-slate-900 dark:text-white">Daftar UMKM Terdaftar</h3>
                        <p class="text-slate-500 dark:text-slate-400">Menampilkan produk dan layanan unggulan kelurahan
                        </p>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="text-sm text-slate-500">Urutkan:</span>
                        <select
                            class="bg-white dark:bg-slate-900 border-slate-200 dark:border-slate-700 rounded-lg text-sm focus:ring-primary focus:border-primary">
                            <option>Terbaru</option>
                            <option>Paling Populer</option>
                            <option>Nama A-Z</option>
                        </select>
                    </div>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    <!-- Card 1 -->
                    <div
                        class="group bg-white dark:bg-slate-900 rounded-xl border border-slate-200 dark:border-slate-800 overflow-hidden hover:shadow-xl hover:-translate-y-1 transition-all duration-300">
                        <div class="h-48 overflow-hidden relative">
                            <img class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500"
                                data-alt="Tampilan produk kopi susu tradisional"
                                src="https://lh3.googleusercontent.com/aida-public/AB6AXuCrYGAhg8Hz7cfFTwmuzLQgPYa0mmUSxRR7nrTe2kOaLrkuSNtF7mAphn8hhmxFW38K5_k0VJZCeuPdFX9L4agu33Twy2xto_ac2joh5pkroxxG_A-rDls2-27nAl7n79B0Gv0lYm0QN4H5q6Sh8ERWkiDsKFPb_fcV-83SY5coG5gQCj5VA23oeFgVagKc5ngpobEpD2Hbh4V0QeSvJHM18XA1huivKvwaKDhQqZvHSnImoXYjM2-XyfUY_JHU6kcWsmPkqd2x1N_Z" />
                            <span
                                class="absolute top-3 left-3 bg-primary text-white text-[10px] font-bold px-2.5 py-1 rounded uppercase tracking-wider">Kuliner
                                Khas</span>
                        </div>
                        <div class="p-6">
                            <h4 class="font-bold text-lg text-slate-900 dark:text-white mb-1">Kedai Kopi Rakyat</h4>
                            <p class="text-slate-500 dark:text-slate-400 text-sm mb-4 line-clamp-2">Kopi asli racikan
                                warga dengan biji pilihan dan suasana tradisional yang hangat.</p>
                            <div class="flex items-center justify-between mb-4">
                                <span class="text-primary font-bold">Rp 15.000+</span>
                                <div class="flex items-center text-amber-500">
                                    <span class="material-icons text-sm">star</span>
                                    <span class="text-xs font-semibold ml-1">4.8 (120)</span>
                                </div>
                            </div>
                            <button
                                class="w-full py-2.5 bg-primary text-white text-sm font-semibold rounded-lg hover:bg-blue-600 transition-all flex items-center justify-center gap-2">
                                <span class="material-icons text-sm">shopping_bag</span> Lihat Produk
                            </button>
                        </div>
                    </div>
                    <!-- Card 2 -->
                    <div
                        class="group bg-white dark:bg-slate-900 rounded-xl border border-slate-200 dark:border-slate-800 overflow-hidden hover:shadow-xl hover:-translate-y-1 transition-all duration-300">
                        <div class="h-48 overflow-hidden relative">
                            <img class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500"
                                data-alt="Tas anyaman kerajinan tangan lokal"
                                src="https://lh3.googleusercontent.com/aida-public/AB6AXuAeMKvE2J9xx-cZltwAL5vxGJmju98DIntrbTyzFt5yktKUprDbuL7nZwJnbVYuUK679EE37xdqNLFQPq6ujjqm3b4DgJY1hdJZ6Yad1sJ6aT0SsLBzaMamBhdyxmvY5sivrk8nGQUpK8lmJizR1XdhhwbYdrdt2TvAtQGHQ1kMNw8_hBETjo-mEyF3jzdMjwa_NPqrQl9khKrKm22Aq5WGETom6e3sGX_vqL0wsbCM2ZkkX_YJ1F4B3XwubZOAj9jX-zKdo0ktMLJc" />
                            <span
                                class="absolute top-3 left-3 bg-indigo-500 text-white text-[10px] font-bold px-2.5 py-1 rounded uppercase tracking-wider">Kerajinan</span>
                        </div>
                        <div class="p-6">
                            <h4 class="font-bold text-lg text-slate-900 dark:text-white mb-1">Anyaman Lestari</h4>
                            <p class="text-slate-500 dark:text-slate-400 text-sm mb-4 line-clamp-2">Tas dan aksesoris
                                dari anyaman bambu berkualitas tinggi karya ibu-ibu PKK.</p>
                            <div class="flex items-center justify-between mb-4">
                                <span class="text-primary font-bold">Rp 45.000+</span>
                                <div class="flex items-center text-amber-500">
                                    <span class="material-icons text-sm">star</span>
                                    <span class="text-xs font-semibold ml-1">4.9 (85)</span>
                                </div>
                            </div>
                            <button
                                class="w-full py-2.5 bg-primary text-white text-sm font-semibold rounded-lg hover:bg-blue-600 transition-all flex items-center justify-center gap-2">
                                <span class="material-icons text-sm">shopping_bag</span> Lihat Produk
                            </button>
                        </div>
                    </div>
                    <!-- Card 3 -->
                    <div
                        class="group bg-white dark:bg-slate-900 rounded-xl border border-slate-200 dark:border-slate-800 overflow-hidden hover:shadow-xl hover:-translate-y-1 transition-all duration-300">
                        <div class="h-48 overflow-hidden relative">
                            <img class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500"
                                data-alt="Desain grafis pada layar monitor"
                                src="https://lh3.googleusercontent.com/aida-public/AB6AXuAeTm5hYTfIOYXfY6ilgLyud3JuXIZ4DVQDtcZW_MnJfAPVftTiIiF1SUuGavnWildzP2JeyGYfizHseEwTDvk9EQUkZlqPIC6sCN2_fwUQc68_cMIFfNMHUEypDsPisrExw8i0TnZDIZQPbnulABu4suybRVESmofulhdBJMalmnoKUQrRlZmuzDz0oh2UPXLY9wCzmlvxdIgV_MfpOa3_fN6Ib8e1yJ7B1uibbHdjvBXDEXlHVzQO_ie40r77YmjuJnjwMJ9l94gS" />
                            <span
                                class="absolute top-3 left-3 bg-rose-500 text-white text-[10px] font-bold px-2.5 py-1 rounded uppercase tracking-wider">Jasa
                                Kreatif</span>
                        </div>
                        <div class="p-6">
                            <h4 class="font-bold text-lg text-slate-900 dark:text-white mb-1">Studio Desain Muda</h4>
                            <p class="text-slate-500 dark:text-slate-400 text-sm mb-4 line-clamp-2">Jasa desain logo,
                                banner, dan cetak cepat untuk kebutuhan branding usaha Anda.</p>
                            <div class="flex items-center justify-between mb-4">
                                <span class="text-primary font-bold">Mulai Rp 50k</span>
                                <div class="flex items-center text-amber-500">
                                    <span class="material-icons text-sm">star</span>
                                    <span class="text-xs font-semibold ml-1">5.0 (42)</span>
                                </div>
                            </div>
                            <button
                                class="w-full py-2.5 bg-primary text-white text-sm font-semibold rounded-lg hover:bg-blue-600 transition-all flex items-center justify-center gap-2">
                                <span class="material-icons text-sm">whatsapp</span> Hubungi Penjual
                            </button>
                        </div>
                    </div>
                    <!-- Card 4 -->
                    <div
                        class="group bg-white dark:bg-slate-900 rounded-xl border border-slate-200 dark:border-slate-800 overflow-hidden hover:shadow-xl hover:-translate-y-1 transition-all duration-300">
                        <div class="h-48 overflow-hidden relative">
                            <img class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500"
                                data-alt="Kain batik motif kontemporer"
                                src="https://lh3.googleusercontent.com/aida-public/AB6AXuCoJkW2yM5ztMnoLFbF9XLN2V4BC8WIpN_4YOIEd0ZyOu4iNMoIJzUsgCB1v_X3mCfqjjUHVZy6ZJnS3UsyUn9Yg3a5zMhuGIY5HP-fGstVvmTaBfSJvqJIz9xbuI_E5qnZbrGI6INRnN9snr4XMJT-JYrBgDRF2mLvQacW9SedjzVuqlgLGxpIROLSiw2UAJJVNDG_hmeQIFz-UoEITntxqeXGx_r_eu3eEap7J_ln0eWCfALkX4_jV2CbklSBn1PeAc9I4FcyHSrd" />
                            <span
                                class="absolute top-3 left-3 bg-emerald-500 text-white text-[10px] font-bold px-2.5 py-1 rounded uppercase tracking-wider">Fashion</span>
                        </div>
                        <div class="p-6">
                            <h4 class="font-bold text-lg text-slate-900 dark:text-white mb-1">Batik Sekar Jagad</h4>
                            <p class="text-slate-500 dark:text-slate-400 text-sm mb-4 line-clamp-2">Koleksi batik tulis
                                dan cap eksklusif dengan motif khas kelurahan kami.</p>
                            <div class="flex items-center justify-between mb-4">
                                <span class="text-primary font-bold">Rp 125.000+</span>
                                <div class="flex items-center text-amber-500">
                                    <span class="material-icons text-sm">star</span>
                                    <span class="text-xs font-semibold ml-1">4.7 (215)</span>
                                </div>
                            </div>
                            <button
                                class="w-full py-2.5 bg-primary text-white text-sm font-semibold rounded-lg hover:bg-blue-600 transition-all flex items-center justify-center gap-2">
                                <span class="material-icons text-sm">shopping_bag</span> Lihat Produk
                            </button>
                        </div>
                    </div>
                    <!-- Card 5 -->
                    <div
                        class="group bg-white dark:bg-slate-900 rounded-xl border border-slate-200 dark:border-slate-800 overflow-hidden hover:shadow-xl hover:-translate-y-1 transition-all duration-300">
                        <div class="h-48 overflow-hidden relative">
                            <img class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500"
                                data-alt="Keranjang sayuran organik segar"
                                src="https://lh3.googleusercontent.com/aida-public/AB6AXuAGn7sFmTUxN31RF9ssygZSX1LEOAeWT6CNYsruTCl8WfZDH9s2JLjqewpncdZE5qR3JhEBcrTMNpe3rPkguAkTzyaH2SlJjn9CTNfT-aeXygVmVeHp54ZtIM45lyQ2IxKMjr0yGE0vQ0wnEi7-W3FXUj3gGK9l1klnD8_njvFgRVRnbKsUnMutB99FM__Eso5RlB2PxMp_TBb2XQ6RGxI1liE-yTynJgsrGkVNeLUZwI0w94LCf59foy7JlABukYTGdyNcYr0Kmm-V" />
                            <span
                                class="absolute top-3 left-3 bg-amber-500 text-white text-[10px] font-bold px-2.5 py-1 rounded uppercase tracking-wider">Pertanian</span>
                        </div>
                        <div class="p-6">
                            <h4 class="font-bold text-lg text-slate-900 dark:text-white mb-1">Sayur Organik Hijau</h4>
                            <p class="text-slate-500 dark:text-slate-400 text-sm mb-4 line-clamp-2">Sayuran segar hasil
                                hidroponik komunitas warga tanpa pestisida kimia.</p>
                            <div class="flex items-center justify-between mb-4">
                                <span class="text-primary font-bold">Rp 5.000+</span>
                                <div class="flex items-center text-amber-500">
                                    <span class="material-icons text-sm">star</span>
                                    <span class="text-xs font-semibold ml-1">4.9 (340)</span>
                                </div>
                            </div>
                            <button
                                class="w-full py-2.5 bg-primary text-white text-sm font-semibold rounded-lg hover:bg-blue-600 transition-all flex items-center justify-center gap-2">
                                <span class="material-icons text-sm">shopping_bag</span> Lihat Produk
                            </button>
                        </div>
                    </div>
                    <!-- Card 6 -->
                    <div
                        class="group bg-white dark:bg-slate-900 rounded-xl border border-slate-200 dark:border-slate-800 overflow-hidden hover:shadow-xl hover:-translate-y-1 transition-all duration-300">
                        <div class="h-48 overflow-hidden relative">
                            <img class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500"
                                data-alt="Toko kue dan bakery minimalis"
                                src="https://lh3.googleusercontent.com/aida-public/AB6AXuDuAGUlQ1f8p4siypCuEzdmc5Uys6cL8JEidGkolyOg_-CM3lx_q8kkWtASzGYSw5pgekYBRoSkznVw13YqhmEsjbZ4eVmGQ5ZMsYuA6Pb9i7vRRZze2Ed1EAOKmhu3PUI3IEjrlQQZWa4J17xwUq4nWuQaj_vreZoIqvGp10nT_38MA56l9x8ldX-bvWGOck-cftL4P0ofhRNflR4Kr4KTnld1Vqk2KaoxTrXMZyH9fi6evu0Ihuhg6Qpz4W0Tx6m7I3AtFgFX9jZe" />
                            <span
                                class="absolute top-3 left-3 bg-primary text-white text-[10px] font-bold px-2.5 py-1 rounded uppercase tracking-wider">Kuliner
                                Khas</span>
                        </div>
                        <div class="p-6">
                            <h4 class="font-bold text-lg text-slate-900 dark:text-white mb-1">Mama Bakery</h4>
                            <p class="text-slate-500 dark:text-slate-400 text-sm mb-4 line-clamp-2">Berbagai macam kue
                                basah dan roti hangat yang diproduksi setiap pagi.</p>
                            <div class="flex items-center justify-between mb-4">
                                <span class="text-primary font-bold">Rp 3.000+</span>
                                <div class="flex items-center text-amber-500">
                                    <span class="material-icons text-sm">star</span>
                                    <span class="text-xs font-semibold ml-1">4.6 (88)</span>
                                </div>
                            </div>
                            <button
                                class="w-full py-2.5 bg-primary text-white text-sm font-semibold rounded-lg hover:bg-blue-600 transition-all flex items-center justify-center gap-2">
                                <span class="material-icons text-sm">shopping_bag</span> Lihat Produk
                            </button>
                        </div>
                    </div>
                </div>
                <div class="mt-12 flex justify-center">
                    <button
                        class="px-8 py-3 bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-xl font-semibold text-slate-600 dark:text-slate-300 hover:border-primary hover:text-primary transition-all shadow-sm">Muat
                        Lebih Banyak</button>
                </div>
            </div>
            <!-- Sidebar Widget -->
            <aside class="lg:w-1/4 space-y-8">
                <!-- Promo Banner Widget -->
                <div class="bg-primary rounded-2xl p-6 text-white overflow-hidden relative">
                    <div class="relative z-10">
                        <h4 class="text-xl font-bold mb-2">Daftarkan UMKM Anda!</h4>
                        <p class="text-blue-100 text-sm mb-6">Dapatkan akses ke pasar yang lebih luas dan fitur promosi
                            khusus warga.</p>
                        <button
                            class="w-full py-2.5 bg-white text-primary font-bold rounded-lg hover:bg-blue-50 transition-all">Daftar
                            Sekarang</button>
                    </div>
                    <span
                        class="material-icons absolute -bottom-6 -right-6 text-8xl text-white/10 rotate-12">trending_up</span>
                </div>
                <!-- Featured Section -->
                <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 p-6">
                    <h4 class="text-lg font-bold text-slate-900 dark:text-white mb-6 flex items-center gap-2">
                        <span class="material-icons text-primary">auto_awesome</span>
                        Produk Unggulan
                    </h4>
                    <div class="space-y-6">
                        <div class="flex items-center gap-4 group cursor-pointer">
                            <div class="w-16 h-16 rounded-lg overflow-hidden flex-shrink-0">
                                <img class="w-full h-full object-cover" data-alt="Kue kering lebaran premium"
                                    src="https://lh3.googleusercontent.com/aida-public/AB6AXuDT_kSlAE5P7Py34u4oepYri5lvywVhDKNVUmzRntYHFwUNh2QURUUmX5uv4uyHKmnellhkwPtsu9eXZ4N3HnjKckG9lgKR-juc-aQCknxJY6nOEdWZiTrak0yFH1qer6A2wMpGIN-EBakTo5aTIOlqs5Lk2SjhM51K4NQ04rYOtpQu7sfXWBv9IQ5zq6XKUXIO-SOLVj-8UNvLQMFWjG5Btz96hInci8s-wau5zFEi1_9Y8by7IjYHRK4EKbmIcchptOzY8feQNyRW" />
                            </div>
                            <div class="flex-grow">
                                <h5
                                    class="text-sm font-bold text-slate-900 dark:text-white group-hover:text-primary transition-colors">
                                    Cookies Premium Choco</h5>
                                <p class="text-xs text-slate-500">Rp 65.000</p>
                                <div class="flex items-center text-[10px] text-amber-500 mt-1">
                                    <span class="material-icons text-[10px]">star</span>
                                    <span class="ml-0.5">5.0</span>
                                </div>
                            </div>
                        </div>
                        <div class="flex items-center gap-4 group cursor-pointer">
                            <div class="w-16 h-16 rounded-lg overflow-hidden flex-shrink-0">
                                <img class="w-full h-full object-cover" data-alt="Mangkuk kayu kerajinan"
                                    src="https://lh3.googleusercontent.com/aida-public/AB6AXuDtjpq6fvyt1QOBWCzccBagF-X1OZWNQc4DTJfanb4fSfCbzvFS5RyEyE9UEFzfgC-XmbDoGXU7X_K7Xos5vhbgcPxKxgWzVv1SQDbOe8nk-HbDwjibTQpOOcS-Bv42sPkGKvgDAXU3usqZ8583ySvoUhCg11EOENOHjCLQ2gylVGR1Q6oaoWULzuinPIKWVAcOOLuBUqxJSH6AW8XH13tPY23U_5bh3Xzv0SbKyVwNkdv-Wt5IKgXOioyho6VVZKZsXLd92z7kMJXG" />
                            </div>
                            <div class="flex-grow">
                                <h5
                                    class="text-sm font-bold text-slate-900 dark:text-white group-hover:text-primary transition-colors">
                                    Mangkuk Kayu Jati</h5>
                                <p class="text-xs text-slate-500">Rp 45.000</p>
                                <div class="flex items-center text-[10px] text-amber-500 mt-1">
                                    <span class="material-icons text-[10px]">star</span>
                                    <span class="ml-0.5">4.9</span>
                                </div>
                            </div>
                        </div>
                        <div class="flex items-center gap-4 group cursor-pointer">
                            <div class="w-16 h-16 rounded-lg overflow-hidden flex-shrink-0">
                                <img class="w-full h-full object-cover" data-alt="Botol parfum artisan"
                                    src="https://lh3.googleusercontent.com/aida-public/AB6AXuAZ0CtEz_93mNbnTfEabd4tqxeRLi1LIdC0x421ggVcMmqCFKJEmIG2GbY-NO-4U3EdmX0pFaCO4w3oem9s_BMMAKayCxONBok3JoafzR9IVUPZreRA5IEHTbdyCM3cbnNrIEld4UpP0RhhUZFLsfNjfcB9r145hcZbiU9O50TFQSqm0x6YGpOtcEoMM65zADhkxAj2h6DvqA_HJj9QGdAWaMh0MAk5lTcEGQw3tSb7M52gPKw7sJhficUHuIYR_eLX0RjH-eBijobc" />
                            </div>
                            <div class="flex-grow">
                                <h5
                                    class="text-sm font-bold text-slate-900 dark:text-white group-hover:text-primary transition-colors">
                                    Parfum Artisan Kelurahan</h5>
                                <p class="text-xs text-slate-500">Rp 85.000</p>
                                <div class="flex items-center text-[10px] text-amber-500 mt-1">
                                    <span class="material-icons text-[10px]">star</span>
                                    <span class="ml-0.5">4.8</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <button
                        class="w-full mt-6 py-2 text-sm font-semibold text-slate-500 hover:text-primary transition-colors border-t border-slate-100 dark:border-slate-800 pt-4">Lihat
                        Semua Unggulan</button>
                </div>
                <!-- Statistics Card -->
                <div
                    class="bg-slate-50 dark:bg-slate-900/50 rounded-2xl p-6 border border-slate-200 dark:border-slate-800">
                    <h4 class="text-sm font-bold text-slate-500 dark:text-slate-400 uppercase tracking-widest mb-4">
                        Statistik UMKM</h4>
                    <div class="space-y-4">
                        <div class="flex justify-between items-center">
                            <span class="text-sm text-slate-600 dark:text-slate-400">Total Usaha</span>
                            <span class="text-sm font-bold text-slate-900 dark:text-white">124</span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-sm text-slate-600 dark:text-slate-400">Produk Terjual</span>
                            <span class="text-sm font-bold text-slate-900 dark:text-white">1.4k+</span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-sm text-slate-600 dark:text-slate-400">Rating Rata-rata</span>
                            <span class="text-sm font-bold text-slate-900 dark:text-white">4.8/5</span>
                        </div>
                    </div>
                </div>
            </aside>
        </div>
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
