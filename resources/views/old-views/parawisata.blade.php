<!DOCTYPE html>

<html lang="id">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>Wisata Kelurahan - Jelajahi Pesona Lokal</title>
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

<body
    class="bg-background-light dark:bg-background-dark text-slate-800 dark:text-slate-200 transition-colors duration-300">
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
    <header class="bg-white dark:bg-background-dark py-20 border-b border-slate-50 dark:border-slate-800">
        <div class="max-w-4xl mx-auto px-4 text-center">
            <h1 class="text-4xl md:text-5xl font-extrabold text-slate-900 dark:text-white mb-6 leading-tight">
                Jelajahi Pesona <span class="text-primary">Wisata Kelurahan</span> Kami
            </h1>
            <p class="text-lg text-slate-500 dark:text-slate-400 mb-10 max-w-2xl mx-auto">
                Temukan keindahan alam, kekayaan budaya, dan cita rasa kuliner autentik langsung di jantung kelurahan
                kami.
            </p>
            <div class="relative max-w-2xl mx-auto">
                <div
                    class="flex items-center bg-background-light dark:bg-slate-800/50 p-2 rounded-xl border border-slate-200 dark:border-slate-700 shadow-xl shadow-slate-200/50 dark:shadow-none">
                    <span class="material-icons text-slate-400 ml-3">search</span>
                    <input
                        class="w-full bg-transparent border-none focus:ring-0 text-slate-700 dark:text-slate-200 px-4 py-3 text-lg placeholder:text-slate-400"
                        placeholder="Cari destinasi, kuliner, atau event..." type="text" />
                    <button
                        class="bg-primary text-white px-8 py-3 rounded-lg font-semibold hover:bg-primary/90 transition-all">
                        Cari
                    </button>
                </div>
            </div>
        </div>
    </header>
    <!-- Main Content Layout -->
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <div class="flex flex-col lg:flex-row gap-12">
            <!-- Destination Grid (Left Side) -->
            <div class="lg:w-2/3">
                <div class="flex items-center justify-between mb-8">
                    <h2 class="text-2xl font-bold text-slate-900 dark:text-white">Destinasi Populer</h2>
                    <div class="flex gap-2">
                        <button
                            class="p-2 border border-slate-200 dark:border-slate-700 rounded-lg hover:bg-slate-50 dark:hover:bg-slate-800 transition-colors">
                            <span class="material-icons text-slate-600 dark:text-slate-400">grid_view</span>
                        </button>
                        <button
                            class="p-2 border border-slate-200 dark:border-slate-700 rounded-lg hover:bg-slate-50 dark:hover:bg-slate-800 transition-colors">
                            <span class="material-icons text-slate-600 dark:text-slate-400">list</span>
                        </button>
                    </div>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <!-- Card 1 -->
                    <div
                        class="group bg-white dark:bg-slate-800 rounded-xl overflow-hidden border border-slate-100 dark:border-slate-700 hover:shadow-2xl hover:shadow-slate-200/50 dark:hover:shadow-none transition-all duration-300 flex flex-col">
                        <div class="relative aspect-[16/10] overflow-hidden">
                            <img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                                data-alt="Hutan pinus yang rimbun dan asri"
                                src="https://lh3.googleusercontent.com/aida-public/AB6AXuAx4BAlh-i2bGA6cdzzBppKuycdApxc7w4pOD_BwEBsI4NqEDE2i169Xlx7oD4TAjLrMv9TpGxMawzPJuKqdxYACYdbgDg1GZTgHzidT0oLRqmU33qrJoFyFo9iUCcoHke2ZeELwbntqWBJC2kAjFIF6xtHymTRFOiO3NHyBMeZtjdSlqoGTl-JBf_P2yvosUQwHIFKChNRl90AUoTEyfw8DaC3AUameTfLxW-4SRctPySoUQZP0jlo-r58166UbM4Fu5u7pZTZ6Y-M" />
                            <div
                                class="absolute top-4 left-4 bg-white/90 dark:bg-slate-900/90 backdrop-blur-sm px-3 py-1 rounded-full text-xs font-bold text-primary">
                                ALAM</div>
                        </div>
                        <div class="p-6 flex flex-col flex-grow">
                            <h3
                                class="text-xl font-bold text-slate-900 dark:text-white mb-2 group-hover:text-primary transition-colors">
                                Hutan Pinus Desa</h3>
                            <p class="text-slate-500 dark:text-slate-400 text-sm mb-6 flex-grow leading-relaxed">
                                Nikmati udara segar dan pemandangan hijau yang menenangkan di kawasan konservasi hutan
                                pinus lokal kami.
                            </p>
                            <a class="inline-flex items-center justify-center bg-primary text-white px-4 py-2.5 rounded-lg font-medium hover:bg-primary/90 transition-all text-sm"
                                href="#">
                                Lihat Detail
                            </a>
                        </div>
                    </div>
                    <!-- Card 2 -->
                    <div
                        class="group bg-white dark:bg-slate-800 rounded-xl overflow-hidden border border-slate-100 dark:border-slate-700 hover:shadow-2xl hover:shadow-slate-200/50 dark:hover:shadow-none transition-all duration-300 flex flex-col">
                        <div class="relative aspect-[16/10] overflow-hidden">
                            <img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                                data-alt="Aneka ragam masakan tradisional nusantara"
                                src="https://lh3.googleusercontent.com/aida-public/AB6AXuCK5Z634oQ1NLYrdwiPRR5t82TGLPO8t5EHKbOP6Bvr9w82q8cJvMYXDKpFCN-LhAHEzXkXaUTkqCIx8ilqMK_xfFwZRLfU1vKgPel9Wq1hilTF5CaFMAsyrF-M7j0KElDiPiPge8UoPRXybZquRgXveApDRKLGYNeJA_N0oQITHIV6odM-SIiNdiG7LFhGvFIfZ0EhvNPzwqEQE6jOU0Vi0MM0aGq3uuP36IquPzIldxC3WDedcjaIhfjMpQj_gWEC_BRtgFwNMqaU" />
                            <div
                                class="absolute top-4 left-4 bg-white/90 dark:bg-slate-900/90 backdrop-blur-sm px-3 py-1 rounded-full text-xs font-bold text-primary">
                                KULINER</div>
                        </div>
                        <div class="p-6 flex flex-col flex-grow">
                            <h3
                                class="text-xl font-bold text-slate-900 dark:text-white mb-2 group-hover:text-primary transition-colors">
                                Sentra Kuliner Lokal</h3>
                            <p class="text-slate-500 dark:text-slate-400 text-sm mb-6 flex-grow leading-relaxed">
                                Jelajahi berbagai hidangan khas kelurahan yang menggugah selera dengan bumbu warisan
                                turun-temurun.
                            </p>
                            <a class="inline-flex items-center justify-center bg-primary text-white px-4 py-2.5 rounded-lg font-medium hover:bg-primary/90 transition-all text-sm"
                                href="#">
                                Lihat Detail
                            </a>
                        </div>
                    </div>
                    <!-- Card 3 -->
                    <div
                        class="group bg-white dark:bg-slate-800 rounded-xl overflow-hidden border border-slate-100 dark:border-slate-700 hover:shadow-2xl hover:shadow-slate-200/50 dark:hover:shadow-none transition-all duration-300 flex flex-col">
                        <div class="relative aspect-[16/10] overflow-hidden">
                            <img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                                data-alt="Bangunan bersejarah dengan arsitektur klasik"
                                src="https://lh3.googleusercontent.com/aida-public/AB6AXuAXROqUyqvSJP9e0zH4-4xRSdzLW7uLrm5tFwHVDdsJO5GnBOrJ1jcLZy5ZS1FLa1abYzMBnyggN0RSFmMlsJEjapjoFolUd98lQse5kG1DyNAzTJsi-c__xLKcYmK7Ajzz2NTLwp0_WW_ahI2k_VBOdNnY18tjUwSRBlkgX88-lx90w9wGJ27isBnjm09oEYPLDb_PBWiQm4anR66a7P0vkRkbDbZh5tb2HNQ0I1Pj6OhACl3SEjOgYzKvLYOyFes6Y7rfZuJs3NJh" />
                            <div
                                class="absolute top-4 left-4 bg-white/90 dark:bg-slate-900/90 backdrop-blur-sm px-3 py-1 rounded-full text-xs font-bold text-primary">
                                SEJARAH</div>
                        </div>
                        <div class="p-6 flex flex-col flex-grow">
                            <h3
                                class="text-xl font-bold text-slate-900 dark:text-white mb-2 group-hover:text-primary transition-colors">
                                Situs Cagar Budaya</h3>
                            <p class="text-slate-500 dark:text-slate-400 text-sm mb-6 flex-grow leading-relaxed">
                                Menelusuri jejak sejarah dan arsitektur kuno yang masih terawat dengan baik di wilayah
                                kelurahan.
                            </p>
                            <a class="inline-flex items-center justify-center bg-primary text-white px-4 py-2.5 rounded-lg font-medium hover:bg-primary/90 transition-all text-sm"
                                href="#">
                                Lihat Detail
                            </a>
                        </div>
                    </div>
                    <!-- Card 4 -->
                    <div
                        class="group bg-white dark:bg-slate-800 rounded-xl overflow-hidden border border-slate-100 dark:border-slate-700 hover:shadow-2xl hover:shadow-slate-200/50 dark:hover:shadow-none transition-all duration-300 flex flex-col">
                        <div class="relative aspect-[16/10] overflow-hidden">
                            <img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                                data-alt="Taman kota dengan bunga warna-warni"
                                src="https://lh3.googleusercontent.com/aida-public/AB6AXuDxtdwFV-h-eeKTf74MjYBjjWodw9viiTORrY6HgwX8239VK9Jxj_7ww4omBGJOdEnJU8E3RktP9NCTx80BQl5FOwxrE_IWs8kb1KCndiEQz0volxRc8dyn_FVxlzyYLcnPLy62phecoEbSSGzAiFUSi5vAm_k9MMVXi-6A3UjgPr2zvFdqwcuY2mcLeOc5gL1EvPKNmqV-rdsatDgL-mTKAzWRaaJjaXmhWtpvxMdNOJVwruRDleGgB4YA2e_GmAts6BRGcOy29gP-" />
                            <div
                                class="absolute top-4 left-4 bg-white/90 dark:bg-slate-900/90 backdrop-blur-sm px-3 py-1 rounded-full text-xs font-bold text-primary">
                                REKREASI</div>
                        </div>
                        <div class="p-6 flex flex-col flex-grow">
                            <h3
                                class="text-xl font-bold text-slate-900 dark:text-white mb-2 group-hover:text-primary transition-colors">
                                Taman Teratai Kelurahan</h3>
                            <p class="text-slate-500 dark:text-slate-400 text-sm mb-6 flex-grow leading-relaxed">
                                Area terbuka hijau yang ideal untuk piknik keluarga dan olahraga ringan di sore hari.
                            </p>
                            <a class="inline-flex items-center justify-center bg-primary text-white px-4 py-2.5 rounded-lg font-medium hover:bg-primary/90 transition-all text-sm"
                                href="#">
                                Lihat Detail
                            </a>
                        </div>
                    </div>
                    <!-- Card 5 -->
                    <div
                        class="group bg-white dark:bg-slate-800 rounded-xl overflow-hidden border border-slate-100 dark:border-slate-700 hover:shadow-2xl hover:shadow-slate-200/50 dark:hover:shadow-none transition-all duration-300 flex flex-col">
                        <div class="relative aspect-[16/10] overflow-hidden">
                            <img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                                data-alt="Proses membatik tradisional tangan"
                                src="https://lh3.googleusercontent.com/aida-public/AB6AXuAklObp0FubFT-pTXIvGgluKOcEVOTHltetyFTgq9-Zwd9eUJksQRLidJTICo9AXr1I4ePqOil183j-icpRlo6FfVh6M2oBhnSrbpXEzuTNriPTL7Fmz9jMstRwjNMlWMsyjN7ghdu2Qr9N8TxuiUh-06ESbKLlf1RzJBuhfkEntBbqOgfDyVxS4pweLDe0LfZrTh4Bj_5AL2XB2t52GhraxZ3BqhU3djCDMq_SWtUPF3RxnikDRU39T48rdX1tEqAujksQaNGnwME_" />
                            <div
                                class="absolute top-4 left-4 bg-white/90 dark:bg-slate-900/90 backdrop-blur-sm px-3 py-1 rounded-full text-xs font-bold text-primary">
                                KERAJINAN</div>
                        </div>
                        <div class="p-6 flex flex-col flex-grow">
                            <h3
                                class="text-xl font-bold text-slate-900 dark:text-white mb-2 group-hover:text-primary transition-colors">
                                Sentra Batik Tulis</h3>
                            <p class="text-slate-500 dark:text-slate-400 text-sm mb-6 flex-grow leading-relaxed">
                                Lihat langsung proses pembuatan kain batik tradisional oleh pengrajin lokal berbakat
                                kami.
                            </p>
                            <a class="inline-flex items-center justify-center bg-primary text-white px-4 py-2.5 rounded-lg font-medium hover:bg-primary/90 transition-all text-sm"
                                href="#">
                                Lihat Detail
                            </a>
                        </div>
                    </div>
                    <!-- Card 6 -->
                    <div
                        class="group bg-white dark:bg-slate-800 rounded-xl overflow-hidden border border-slate-100 dark:border-slate-700 hover:shadow-2xl hover:shadow-slate-200/50 dark:hover:shadow-none transition-all duration-300 flex flex-col">
                        <div class="relative aspect-[16/10] overflow-hidden">
                            <img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                                data-alt="Pemandangan danau atau embung desa"
                                src="https://lh3.googleusercontent.com/aida-public/AB6AXuDusGsxnHFojvYNMYy7t0w4QmfvjN0roc5c9UcZ7ZSiyqoolP0qWb7BipbvgwNpGdk-olQRT31MtP6L3oYOPqVe8t4ljtqoS-46bVlokxVdOTprFOv-7AuK8uy3VALic9jHFux8XECE1qH5oX2GWP_eprmTi0oMT3fsTK1POpnerCtHGss4Cry_DN0uFuxZtRSxV3_M6oUDGnbsrBiYdfBOlriBpN5AczZVW6uK0e6kD9a3zTT4Ir-666nsfQhGqJT6Cn_Zp5dz9KT2" />
                            <div
                                class="absolute top-4 left-4 bg-white/90 dark:bg-slate-900/90 backdrop-blur-sm px-3 py-1 rounded-full text-xs font-bold text-primary">
                                WISATA AIR</div>
                        </div>
                        <div class="p-6 flex flex-col flex-grow">
                            <h3
                                class="text-xl font-bold text-slate-900 dark:text-white mb-2 group-hover:text-primary transition-colors">
                                Embung Tirta Kencana</h3>
                            <p class="text-slate-500 dark:text-slate-400 text-sm mb-6 flex-grow leading-relaxed">
                                Waduk kecil yang asri dengan fasilitas memancing dan spot foto matahari terbenam yang
                                indah.
                            </p>
                            <a class="inline-flex items-center justify-center bg-primary text-white px-4 py-2.5 rounded-lg font-medium hover:bg-primary/90 transition-all text-sm"
                                href="#">
                                Lihat Detail
                            </a>
                        </div>
                    </div>
                </div>
                <!-- Pagination Placeholder -->
                <div class="mt-12 flex justify-center">
                    <nav class="inline-flex -space-x-px">
                        <a class="px-4 py-2 bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-slate-400 rounded-l-lg hover:bg-slate-50"
                            href="#">Prev</a>
                        <a class="px-4 py-2 bg-primary text-white border border-primary font-medium"
                            href="#">1</a>
                        <a class="px-4 py-2 bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-slate-600 dark:text-slate-300 hover:bg-slate-50"
                            href="#">2</a>
                        <a class="px-4 py-2 bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-slate-600 dark:text-slate-300 hover:bg-slate-50"
                            href="#">3</a>
                        <a class="px-4 py-2 bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-slate-600 dark:text-slate-300 rounded-r-lg hover:bg-slate-50"
                            href="#">Next</a>
                    </nav>
                </div>
            </div>
            <!-- Sidebar (Right Side) -->
            <aside class="lg:w-1/3 space-y-8">
                <!-- Recommendations Widget -->
                <div
                    class="bg-white dark:bg-slate-800 rounded-xl p-6 border border-slate-100 dark:border-slate-700 shadow-sm">
                    <h3 class="text-lg font-bold text-slate-900 dark:text-white mb-6 flex items-center gap-2">
                        <span class="material-icons text-yellow-500">auto_awesome</span>
                        Rekomendasi Pekan Ini
                    </h3>
                    <div class="space-y-6">
                        <!-- Recommendation Item 1 -->
                        <div class="flex gap-4 group cursor-pointer">
                            <div class="w-20 h-20 rounded-lg overflow-hidden flex-shrink-0">
                                <img class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-300"
                                    data-alt="Pemandangan lembah pegunungan"
                                    src="https://lh3.googleusercontent.com/aida-public/AB6AXuCqHc6Rx7gyP4ANreaZnzUFL8B6STqNICRmjVui4LQNbatXQQ-HVdFlwXf21sEH94cEErgcHEpbTKIRHth8tHbsbH9kc1gWPyEQujbyaMWo-KtW7tNE2CgTnB6-2mXJNLXDKkiQCkPXltP4IH5Z18l_vuFwvzNf18nv7-4HyVrJsUVV9n0javtkyMS9tt6TwP1-V-LtM_E-ix-0JL7lp45-L5dW1Bo-O6CtemiGyBBZijYtXRt1HkSks4ScbbCwDj18h8TUbpHKg-z1" />
                            </div>
                            <div>
                                <h4
                                    class="font-bold text-slate-900 dark:text-white group-hover:text-primary transition-colors text-sm line-clamp-1">
                                    Bukit Pandang Sunrise</h4>
                                <div class="flex items-center gap-1 my-1">
                                    <span class="material-icons text-yellow-400 text-[14px]">star</span>
                                    <span class="text-xs font-semibold text-slate-600 dark:text-slate-400">4.9</span>
                                    <span class="text-xs text-slate-400">(128 ulasan)</span>
                                </div>
                                <span class="text-xs text-primary font-medium">Rp 15.000 / orang</span>
                            </div>
                        </div>
                        <!-- Recommendation Item 2 -->
                        <div class="flex gap-4 group cursor-pointer">
                            <div class="w-20 h-20 rounded-lg overflow-hidden flex-shrink-0">
                                <img class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-300"
                                    data-alt="Makanan penutup manis tradisional"
                                    src="https://lh3.googleusercontent.com/aida-public/AB6AXuCvXLKiNUq3zRfmD_bl7TJ-lQNFEor6uPVPvcw1qm8lD9eWgS034kkFvkBj9JsnmpD-E66tqmNlsg63PwM1ejk1fMAZFacwLtyA5HEQ2c0ZY72b5a1jiaxQbPMCbkuQwYI1wvSIBIHIZDodnG8Su44qjf3-okQbXyGwEUSfx8aP6fkrJyCddDplHoutoa-Thf04Ki6uWlwPEgFdem_UWL48hWoBA6nguTTaYWJScxD0qu3LteKio0m1DG6zGwG_Fuk9XZTqEzubwR6z" />
                            </div>
                            <div>
                                <h4
                                    class="font-bold text-slate-900 dark:text-white group-hover:text-primary transition-colors text-sm line-clamp-1">
                                    Kedai Kopi Luwak Desa</h4>
                                <div class="flex items-center gap-1 my-1">
                                    <span class="material-icons text-yellow-400 text-[14px]">star</span>
                                    <span class="text-xs font-semibold text-slate-600 dark:text-slate-400">4.7</span>
                                    <span class="text-xs text-slate-400">(210 ulasan)</span>
                                </div>
                                <span class="text-xs text-primary font-medium">Buka 08.00 - 20.00</span>
                            </div>
                        </div>
                        <!-- Recommendation Item 3 -->
                        <div class="flex gap-4 group cursor-pointer">
                            <div class="w-20 h-20 rounded-lg overflow-hidden flex-shrink-0">
                                <img class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-300"
                                    data-alt="Pasar tradisional yang ramai"
                                    src="https://lh3.googleusercontent.com/aida-public/AB6AXuAOL6IxHVE0E5mjhkQz0qlB-QyX12VRjMvl9Qm6FEEHlAvKqjUtb6yS3C8uJs2fYH5yIQmoaodzoz8L-x2LdI7tJa8ScTrKsBTnB4e-Uqe39kl9h2y3yCZxpUilUApWNrBSWwlQzQEfJXYW2fM4fiMYBFub8qSG-n-1h8n8CXtS3hF0d5q1qXd8SOm0kHNdGXdpVIjYtrQl3Gl23VMvqnZfc77FAprM0FzI51CV2FgMuAa1q3duTTEcLher6qJ3mINqXaXoUi2J4Hxw" />
                            </div>
                            <div>
                                <h4
                                    class="font-bold text-slate-900 dark:text-white group-hover:text-primary transition-colors text-sm line-clamp-1">
                                    Pasar Seni Akhir Pekan</h4>
                                <div class="flex items-center gap-1 my-1">
                                    <span class="material-icons text-yellow-400 text-[14px]">star</span>
                                    <span class="text-xs font-semibold text-slate-600 dark:text-slate-400">4.8</span>
                                    <span class="text-xs text-slate-400">(89 ulasan)</span>
                                </div>
                                <span class="text-xs text-primary font-medium">Event Sab-Min</span>
                            </div>
                        </div>
                    </div>
                    <button
                        class="w-full mt-8 py-3 border border-slate-200 dark:border-slate-700 text-slate-600 dark:text-slate-300 rounded-lg text-sm font-semibold hover:bg-slate-50 dark:hover:bg-slate-700 transition-colors">
                        Lihat Semua Rekomendasi
                    </button>
                </div>
                <!-- Newsletter / Info Box -->
                <div class="bg-primary/5 dark:bg-primary/10 rounded-xl p-8 border border-primary/10">
                    <h3 class="text-lg font-bold text-slate-900 dark:text-white mb-3">Ingin Update Terbaru?</h3>
                    <p class="text-sm text-slate-600 dark:text-slate-400 mb-6 leading-relaxed">
                        Dapatkan informasi mengenai event budaya dan promo wisata kelurahan langsung di email Anda.
                    </p>
                    <div class="space-y-3">
                        <input
                            class="w-full bg-white dark:bg-slate-800 border-slate-200 dark:border-slate-700 rounded-lg px-4 py-2 text-sm focus:ring-primary focus:border-primary"
                            placeholder="Alamat Email" type="email" />
                        <button
                            class="w-full bg-primary text-white py-2.5 rounded-lg text-sm font-bold hover:bg-primary/90 transition-all">
                            Berlangganan
                        </button>
                    </div>
                </div>
                <!-- Location Map Widget -->
                <div
                    class="bg-white dark:bg-slate-800 rounded-xl p-6 border border-slate-100 dark:border-slate-700 shadow-sm overflow-hidden">
                    <h3 class="text-lg font-bold text-slate-900 dark:text-white mb-4">Lokasi Kami</h3>
                    <div
                        class="w-full aspect-video rounded-lg overflow-hidden bg-slate-100 dark:bg-slate-900 relative">
                        <!-- Placeholder for map -->
                        <div class="absolute inset-0 flex items-center justify-center">
                            <span class="material-icons text-slate-300 text-5xl">location_on</span>
                        </div>
                        <img class="w-full h-full object-cover opacity-50" data-alt="Peta wilayah kelurahan"
                            data-location="Jakarta"
                            src="https://lh3.googleusercontent.com/aida-public/AB6AXuCL6soMkHBbI4u4py2YI-t5vg0_2Nl4aHPSH0OBx15YMsQWOux9EOtLbH-JTG0lxOptXDg1NXVmgCaqzMoVnoi4dOstBdULn4-uDaJIjSmqNHSNq8i__giRsS68QEOJr67uLsnBi9QGTIHA7Zf242T4Vtl884MT-2DvqNrWxPCx5hEmvOczIvSu3b60swmuS4MFSp5umPBVIRUTd5S_v4SkRmxW-O4KWcaTDFGRCfol-6uwesQGbssCHGAei8f6AWmeeMRQzhHWL_J9" />
                    </div>
                    <p class="mt-4 text-xs text-slate-500 dark:text-slate-400">
                        Jl. Utama Kelurahan No. 123, Kecamatan Jaya, Kota Berdikari.
                    </p>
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
