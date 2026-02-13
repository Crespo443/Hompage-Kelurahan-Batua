<!DOCTYPE html>

<html lang="id">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>E-Lapor Kelurahan | Portal Pengaduan Masyarakat</title>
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

<body class="bg-background-light dark:bg-background-dark text-slate-800 dark:text-slate-200 antialiased">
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
    <section class="relative overflow-hidden pt-20 pb-16 lg:pt-32 lg:pb-24">
        <div class="absolute inset-0 z-0">
            <div
                class="absolute top-0 right-0 -translate-y-1/2 translate-x-1/4 w-[500px] h-[500px] bg-primary/5 rounded-full blur-3xl">
            </div>
            <div
                class="absolute bottom-0 left-0 translate-y-1/2 -translate-x-1/4 w-[400px] h-[400px] bg-primary/10 rounded-full blur-3xl">
            </div>
        </div>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="text-center max-w-3xl mx-auto">
                <span
                    class="inline-block px-4 py-1.5 mb-6 text-sm font-semibold tracking-wide text-primary uppercase bg-primary/10 rounded-full">
                    Layanan Aspirasi Masyarakat
                </span>
                <h1 class="text-4xl md:text-6xl font-extrabold text-slate-900 dark:text-white mb-6 leading-tight">
                    Sampaikan Aspirasi &amp; <span class="text-primary">Keluhan Anda</span>
                </h1>
                <p class="text-lg text-slate-600 dark:text-slate-400 mb-10 leading-relaxed">
                    Mewujudkan transparansi dan pelayanan publik yang lebih baik. Laporan Anda akan ditindaklanjuti
                    secara profesional oleh petugas Kelurahan kami.
                </p>
                <div class="flex flex-col sm:flex-row justify-center gap-4">
                    <a class="px-8 py-4 bg-primary text-white text-lg font-semibold rounded-xl hover:bg-primary/90 shadow-xl shadow-primary/25 transition-all flex items-center justify-center"
                        href="#lapor">
                        <span class="material-icons mr-2">edit_note</span>
                        Ajukan Pengaduan Sekarang
                    </a>
                    <a class="px-8 py-4 bg-white dark:bg-slate-800 text-slate-700 dark:text-white text-lg font-semibold rounded-xl border border-slate-200 dark:border-slate-700 hover:border-primary transition-all flex items-center justify-center"
                        href="#panduan">
                        Lihat Panduan
                    </a>
                </div>
            </div>
        </div>
    </section>
    <!-- Instruction Section (Panduan) -->
    <section class="py-20 bg-white dark:bg-slate-900/50" id="panduan">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-3xl font-bold text-slate-900 dark:text-white mb-4">Panduan Pengaduan</h2>
                <div class="w-20 h-1 bg-primary mx-auto rounded-full"></div>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <!-- Step 1 -->
                <div
                    class="group p-8 rounded-2xl bg-background-light dark:bg-slate-800 border border-transparent hover:border-primary/20 transition-all">
                    <div
                        class="w-14 h-14 bg-primary/10 text-primary rounded-xl flex items-center justify-center mb-6 group-hover:bg-primary group-hover:text-white transition-all">
                        <span class="material-icons text-3xl">assignment</span>
                    </div>
                    <h3 class="text-xl font-bold mb-3">Tulis Laporan</h3>
                    <p class="text-slate-600 dark:text-slate-400">Laporkan keluhan atau aspirasi anda dengan jelas,
                        lengkap dengan judul dan deskripsi detail.</p>
                </div>
                <!-- Step 2 -->
                <div
                    class="group p-8 rounded-2xl bg-background-light dark:bg-slate-800 border border-transparent hover:border-primary/20 transition-all">
                    <div
                        class="w-14 h-14 bg-primary/10 text-primary rounded-xl flex items-center justify-center mb-6 group-hover:bg-primary group-hover:text-white transition-all">
                        <span class="material-icons text-3xl">add_a_photo</span>
                    </div>
                    <h3 class="text-xl font-bold mb-3">Lampirkan Bukti</h3>
                    <p class="text-slate-600 dark:text-slate-400">Sertakan foto atau dokumen pendukung untuk mempercepat
                        proses verifikasi di lapangan.</p>
                </div>
                <!-- Step 3 -->
                <div
                    class="group p-8 rounded-2xl bg-background-light dark:bg-slate-800 border border-transparent hover:border-primary/20 transition-all">
                    <div
                        class="w-14 h-14 bg-primary/10 text-primary rounded-xl flex items-center justify-center mb-6 group-hover:bg-primary group-hover:text-white transition-all">
                        <span class="material-icons text-3xl">query_stats</span>
                    </div>
                    <h3 class="text-xl font-bold mb-3">Pantau Progress</h3>
                    <p class="text-slate-600 dark:text-slate-400">Cek status tindak lanjut laporan secara real-time
                        melalui kode unik yang Anda dapatkan.</p>
                </div>
            </div>
        </div>
    </section>
    <!-- Complaint Form Section -->
    <section class="py-20" id="lapor">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div
                class="bg-white dark:bg-slate-800 rounded-3xl shadow-2xl shadow-slate-200 dark:shadow-none overflow-hidden border border-slate-100 dark:border-slate-700">
                <div class="bg-primary p-8 text-white">
                    <h2 class="text-2xl font-bold mb-2">Formulir Pengaduan</h2>
                    <p class="text-white/80">Silakan isi formulir di bawah ini dengan informasi yang akurat.</p>
                </div>
                <form class="p-8 lg:p-12 space-y-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-semibold text-slate-700 dark:text-slate-300 mb-2">Subjek
                                Laporan</label>
                            <input
                                class="w-full px-4 py-3 rounded-xl border border-slate-200 dark:border-slate-600 bg-white dark:bg-slate-700 focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none transition-all"
                                placeholder="Contoh: Lampu Jalan Padam" type="text" />
                        </div>
                        <div>
                            <label
                                class="block text-sm font-semibold text-slate-700 dark:text-slate-300 mb-2">Kategori</label>
                            <select
                                class="w-full px-4 py-3 rounded-xl border border-slate-200 dark:border-slate-600 bg-white dark:bg-slate-700 focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none transition-all appearance-none">
                                <option disabled="" selected="" value="">Pilih Kategori</option>
                                <option value="infrastruktur">Infrastruktur</option>
                                <option value="keamanan">Keamanan &amp; Ketertiban</option>
                                <option value="kebersihan">Kebersihan Lingkungan</option>
                                <option value="layanan">Layanan Administrasi</option>
                                <option value="sosial">Masalah Sosial</option>
                            </select>
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 dark:text-slate-300 mb-2">Isi
                            Laporan</label>
                        <textarea
                            class="w-full px-4 py-3 rounded-xl border border-slate-200 dark:border-slate-600 bg-white dark:bg-slate-700 focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none transition-all resize-none"
                            placeholder="Jelaskan detail keluhan, lokasi kejadian, dan informasi penting lainnya..." rows="5"></textarea>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 dark:text-slate-300 mb-2">Lampiran
                            Bukti (Foto/File)</label>
                        <div class="relative group">
                            <input class="hidden" id="file-upload" type="file" />
                            <label
                                class="flex flex-col items-center justify-center w-full h-40 border-2 border-dashed border-slate-200 dark:border-slate-600 rounded-2xl cursor-pointer bg-slate-50 dark:bg-slate-700/50 hover:bg-primary/5 hover:border-primary transition-all"
                                for="file-upload">
                                <span
                                    class="material-icons text-4xl text-slate-400 group-hover:text-primary mb-2">cloud_upload</span>
                                <span class="text-sm text-slate-500 dark:text-slate-400">Klik untuk unggah atau seret
                                    file ke sini</span>
                                <span class="text-xs text-slate-400 mt-1">Format: JPG, PNG, PDF (Maks. 5MB)</span>
                            </label>
                        </div>
                    </div>
                    <div class="flex items-start gap-3 p-4 bg-primary/5 rounded-xl border border-primary/10">
                        <span class="material-icons text-primary text-xl">info</span>
                        <p class="text-xs text-slate-600 dark:text-slate-400">Dengan mengirimkan laporan ini, Anda
                            setuju bahwa data yang diberikan adalah benar dan bersedia untuk dihubungi oleh petugas
                            untuk verifikasi lebih lanjut.</p>
                    </div>
                    <div class="pt-4">
                        <button
                            class="w-full py-4 bg-primary text-white text-lg font-bold rounded-xl hover:bg-primary/90 shadow-xl shadow-primary/20 transition-all flex items-center justify-center"
                            type="submit">
                            Kirim Laporan
                        </button>
                    </div>
                </form>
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
