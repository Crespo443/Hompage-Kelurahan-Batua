<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>Layanan Data Kependudukan | Kelurahan Portal</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Public+Sans:wght@300;400;500;600;700&amp;display=swap"
        rel="stylesheet" />
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons+Outlined" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap"rel="stylesheet" />
    <script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        "primary": "#0a61b8",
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
    class="font-display bg-background-light dark:bg-background-dark text-slate-800 dark:text-slate-200 transition-colors duration-200 min-h-screen flex flex-col">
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
        </div>
    </nav>
    <br>
    <br>
    <main class="flex-grow">
        <!-- Hero Header -->
        <header class="bg-white dark:bg-background-dark py-12 md:py-20 mb-16 text-center">
            <h2 class="text-4xl md:text-5xl font-extrabold text-slate-900 dark:text-white mb-4">Layanan Data Kependudukan Digital</h2>
            <div class="w-24 h-1.5 bg-primary mx-auto rounded-full mb-6"></div>
            <p class="max-w-2xl mx-auto text-slate-600 dark:text-slate-400 text-lg">
                Cek dan perbarui data kependudukan Anda dengan mudah melalui portal layanan digital kami.
            </p>
        </header>
        <!-- Form Section (Cek Data Warga) -->
        <section class="py-24 px-4">
            <div class="max-w-4xl mx-auto">
                <div class="bg-white dark:bg-slate-900 p-8 rounded-xl shadow-sm border border-primary/10 text-center">
                    <div class="mb-8 flex items-center justify-center gap-3">
                        <span class="material-icons-outlined text-primary">person_search</span>
                        <h2 class="text-2xl font-bold text-slate-800 dark:text-white">Cek Data Warga</h2>
                    </div>
                    <div class="flex flex-col md:flex-row gap-4">
                        <div class="flex-grow relative">
                            <label class="sr-only" for="nik">NIK Anda</label>
                            <input
                                class="w-full pl-4 pr-4 py-4 rounded-lg border-2 border-slate-100 dark:border-slate-800 dark:bg-slate-800 focus:border-primary focus:ring-0 transition-all text-lg"
                                id="nik" placeholder="Masukkan 16 Digit NIK Anda" type="text" />
                        </div>
                        <button
                            class="bg-primary hover:bg-primary/90 text-white font-semibold px-8 py-4 rounded-lg transition-all flex items-center justify-center gap-2 shadow-lg shadow-primary/20">
                            <span class="material-icons-outlined text-sm">search</span>
                            Cek Data
                        </button>
                    </div>
                    <p class="mt-4 text-sm text-slate-400 dark:text-slate-500">
                        *Pastikan NIK yang Anda masukkan sesuai dengan KTP atau Kartu Keluarga.
                    </p>
                </div>
            </div>
        </section>
        <!-- Divider -->
        <div class="max-w-4xl mx-auto px-4 flex items-center gap-4 py-8">
            <div class="h-px flex-grow bg-slate-200 dark:bg-slate-800"></div>
            <span class="text-slate-400 font-medium text-sm tracking-widest uppercase">Atau</span>
            <div class="h-px flex-grow bg-slate-200 dark:bg-slate-800"></div>
        </div>
        <!-- Form Section (Input Data Mandiri) -->
        <section class="pb-24 px-4">
            <div class="max-w-4xl mx-auto">
                <div class="bg-white dark:bg-slate-900 p-8 rounded-xl shadow-sm border border-primary/10">
                    <div class="flex items-center gap-3 mb-8">
                        <span class="material-icons-outlined text-primary">app_registration</span>
                        <div>
                            <h2 class="text-2xl font-bold text-slate-800 dark:text-white">Formulir Input Data Mandiri
                            </h2>
                            <p class="text-slate-500 dark:text-slate-400 text-sm mt-1">Lengkapi formulir di bawah ini
                                untuk
                                mengajukan pembaruan data.</p>
                        </div>
                    </div>
                    <form class="space-y-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Full Name -->
                            <div class="space-y-2">
                                <label class="text-sm font-semibold text-slate-700 dark:text-slate-300">Nama
                                    Lengkap</label>
                                <input
                                    class="w-full p-3 rounded-lg border border-slate-200 dark:border-slate-800 dark:bg-slate-800 focus:border-primary focus:ring-1 focus:ring-primary transition-all"
                                    placeholder="Sesuai KTP" type="text" />
                            </div>
                            <!-- Phone Number -->
                            <div class="space-y-2">
                                <label class="text-sm font-semibold text-slate-700 dark:text-slate-300">Nomor HP
                                    (WhatsApp)</label>
                                <input
                                    class="w-full p-3 rounded-lg border border-slate-200 dark:border-slate-800 dark:bg-slate-800 focus:border-primary focus:ring-1 focus:ring-primary transition-all"
                                    placeholder="Contoh: 081234567890" type="tel" />
                            </div>
                            <!-- Category Dropdown -->
                            <div class="space-y-2 md:col-span-2">
                                <label class="text-sm font-semibold text-slate-700 dark:text-slate-300">Kategori
                                    Data</label>
                                <select
                                    class="w-full p-3 rounded-lg border border-slate-200 dark:border-slate-800 dark:bg-slate-800 focus:border-primary focus:ring-1 focus:ring-primary transition-all appearance-none">
                                    <option disabled="" selected="" value="">Pilih Kategori Pembaruan
                                    </option>
                                    <option value="pindah">Pindah Datang / Domisili</option>
                                    <option value="lahir">Laporan Kelahiran</option>
                                    <option value="mati">Laporan Kematian</option>
                                    <option value="alamat">Perubahan Alamat</option>
                                    <option value="lainnya">Lain-lain</option>
                                </select>
                            </div>
                            <!-- Address -->
                            <div class="space-y-2 md:col-span-2">
                                <label class="text-sm font-semibold text-slate-700 dark:text-slate-300">Alamat
                                    Lengkap</label>
                                <textarea
                                    class="w-full p-3 rounded-lg border border-slate-200 dark:border-slate-800 dark:bg-slate-800 focus:border-primary focus:ring-1 focus:ring-primary transition-all"
                                    placeholder="Tuliskan alamat domisili saat ini" rows="3"></textarea>
                            </div>
                            <!-- File Upload -->
                            <div class="space-y-2 md:col-span-2">
                                <label class="text-sm font-semibold text-slate-700 dark:text-slate-300">Unggah Scan KTP
                                    /
                                    KK</label>
                                <div
                                    class="border-2 border-dashed border-slate-200 dark:border-slate-800 rounded-xl p-8 flex flex-col items-center justify-center bg-slate-50 dark:bg-slate-800/50 hover:border-primary/50 transition-colors group">
                                    <div
                                        class="bg-white dark:bg-slate-800 p-3 rounded-full shadow-sm mb-4 group-hover:scale-110 transition-transform">
                                        <span class="material-icons-outlined text-primary text-3xl">upload_file</span>
                                    </div>
                                    <p class="text-slate-600 dark:text-slate-300 font-medium">Klik untuk telusuri
                                        berkas</p>
                                    <p class="text-slate-400 dark:text-slate-500 text-xs mt-2 text-center">Format: JPG,
                                        PNG,
                                        atau PDF (Maksimal 2MB)</p>
                                    <input class="hidden" type="file" />
                                </div>
                            </div>
                        </div>
                        <div class="pt-6 border-t border-slate-100 dark:border-slate-800 flex justify-end">
                            <button
                                class="bg-primary hover:bg-primary/90 text-white font-bold px-10 py-4 rounded-lg transition-all shadow-md"
                                type="submit">
                                Kirim Data Mandiri
                            </button>
                        </div>
                    </form>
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
