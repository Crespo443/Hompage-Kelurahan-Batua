<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>Pusat Publikasi &amp; Informasi Kelurahan | Portal Resmi</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&amp;display=swap"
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
                        "primary": "#0F172A",
                        "secondary": "#1E293B",
                        "accent": "#2563EB",
                        "background-light": "#FFFFFF",
                        "border-color": "#E2E8F0"
                    },
                    fontFamily: {
                        "sans": ["Inter", "sans-serif"]
                    }
                },
            },
        }
    </script>
    <style type="text/tailwindcss">
        @layer base {
            body {
                @apply bg-white text-slate-900;
            }
        }

        .line-clamp-2 {
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }
    </style>
</head>

<body class="font-sans antialiased">
    <!-- ================= NAVBAR ================= -->
    <nav class="sticky top-0 z-50 bg-white/80 dark:bg-background-dark/80 backdrop-blur-md border-b border-primary/10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16 items-center">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 bg-primary rounded-lg flex items-center justify-center">
                        <span class="material-icons text-white"
                            style="background:#1152d4;width:40px;height:40px;display:flex;align-items:center;justify-content:center;border-radius:0.5rem;">account_balance</span>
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
    <main>
        <!-- =============== HERO SECTION =============== -->
        <section class="bg-white pt-20 pb-20">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
                <h2 class="text-3xl md:text-5xl font-extrabold text-slate-900 mb-4">Pusat Publikasi &amp; Informasi
                    Kelurahan</h2>
                <p class="text-slate-500 text-lg md:text-xl max-w-3xl mx-auto mb-10 leading-relaxed">
                    Akses berita terbaru, pengumuman resmi, dan dokumentasi kegiatan warga dalam satu platform yang
                    transparan dan akuntabel.
                </p>
                <div class="max-w-2xl mx-auto relative">
                    <div class="absolute inset-y-0 left-0 pl-5 flex items-center pointer-events-none">
                        <span class="material-symbols-outlined text-slate-400">search</span>
                    </div>
                    <input
                        class="block w-full pl-14 pr-32 py-5 bg-white border border-slate-200 rounded-2xl shadow-sm focus:ring-2 focus:ring-blue-500 focus:border-transparent text-slate-900 placeholder-slate-400 text-lg transition-all"
                        placeholder="Cari berita, pengumuman, atau artikel kegiatan..." type="text" />
                    <div class="absolute inset-y-0 right-2 flex items-center">
                        <button
                            class="bg-blue-600 text-white px-8 py-3 rounded-xl font-bold hover:bg-blue-700 transition-all shadow-sm">CARI</button>
                    </div>
                </div>
            </div>
        </section>
        <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mb-20">
            <!-- =============== MAIN CONTENT =============== -->
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
                <div class="lg:col-span-8">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div
                            class="bg-white rounded-2xl p-8 border border-slate-100 shadow-sm hover:shadow-md transition-all group flex flex-col h-full">
                            <div
                                class="w-14 h-14 bg-blue-50 rounded-2xl flex items-center justify-center mb-6 group-hover:bg-blue-600 transition-colors">
                                <span
                                    class="material-symbols-outlined text-blue-600 group-hover:text-white text-3xl">newspaper</span>
                            </div>
                            <h3 class="text-xl font-bold text-slate-900 mb-3">Berita Terkini</h3>
                            <p class="text-slate-500 text-sm leading-relaxed mb-6 flex-grow">
                                Update terbaru mengenai perkembangan pembangunan, kebijakan lokal, dan peristiwa penting
                                di lingkungan kelurahan.
                            </p>
                            <button
                                class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2.5 rounded-lg font-bold text-xs uppercase tracking-wider transition-all w-full md:w-fit">
                                Lihat Selengkapnya
                            </button>
                        </div>
                        <div
                            class="bg-white rounded-2xl p-8 border border-slate-100 shadow-sm hover:shadow-md transition-all group flex flex-col h-full">
                            <div
                                class="w-14 h-14 bg-orange-50 rounded-2xl flex items-center justify-center mb-6 group-hover:bg-orange-600 transition-colors">
                                <span
                                    class="material-symbols-outlined text-orange-600 group-hover:text-white text-3xl">campaign</span>
                            </div>
                            <h3 class="text-xl font-bold text-slate-900 mb-3">Pengumuman</h3>
                            <p class="text-slate-500 text-sm leading-relaxed mb-6 flex-grow">
                                Informasi resmi dari pemerintah kelurahan terkait administrasi, jadwal layanan, dan
                                pemberitahuan mendesak.
                            </p>
                            <button
                                class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2.5 rounded-lg font-bold text-xs uppercase tracking-wider transition-all w-full md:w-fit">
                                Lihat Selengkapnya
                            </button>
                        </div>
                        <div
                            class="bg-white rounded-2xl p-8 border border-slate-100 shadow-sm hover:shadow-md transition-all group flex flex-col h-full">
                            <div
                                class="w-14 h-14 bg-green-50 rounded-2xl flex items-center justify-center mb-6 group-hover:bg-green-600 transition-colors">
                                <span
                                    class="material-symbols-outlined text-green-600 group-hover:text-white text-3xl">calendar_month</span>
                            </div>
                            <h3 class="text-xl font-bold text-slate-900 mb-3">Agenda Kegiatan</h3>
                            <p class="text-slate-500 text-sm leading-relaxed mb-6 flex-grow">
                                Jadwal acara kemasyarakatan, rapat warga, kegiatan posyandu, hingga perayaan hari besar
                                di wilayah kita.
                            </p>
                            <button
                                class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2.5 rounded-lg font-bold text-xs uppercase tracking-wider transition-all w-full md:w-fit">
                                Lihat Selengkapnya
                            </button>
                        </div>
                        <div
                            class="bg-white rounded-2xl p-8 border border-slate-100 shadow-sm hover:shadow-md transition-all group flex flex-col h-full">
                            <div
                                class="w-14 h-14 bg-purple-50 rounded-2xl flex items-center justify-center mb-6 group-hover:bg-purple-600 transition-colors">
                                <span
                                    class="material-symbols-outlined text-purple-600 group-hover:text-white text-3xl">photo_library</span>
                            </div>
                            <h3 class="text-xl font-bold text-slate-900 mb-3">Galeri Foto</h3>
                            <p class="text-slate-500 text-sm leading-relaxed mb-6 flex-grow">
                                Dokumentasi visual momen-momen kebersamaan dan kemajuan infrastruktur fisik di Kelurahan
                                Maju Jaya.
                            </p>
                            <button
                                class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2.5 rounded-lg font-bold text-xs uppercase tracking-wider transition-all w-full md:w-fit">
                                Lihat Selengkapnya
                            </button>
                        </div>
                        <div
                            class="bg-white rounded-2xl p-8 border border-slate-100 shadow-sm hover:shadow-md transition-all group flex flex-col h-full">
                            <div
                                class="w-14 h-14 bg-emerald-50 rounded-2xl flex items-center justify-center mb-6 group-hover:bg-emerald-600 transition-colors">
                                <span
                                    class="material-symbols-outlined text-emerald-600 group-hover:text-white text-3xl">analytics</span>
                            </div>
                            <h3 class="text-xl font-bold text-slate-900 mb-3">Laporan Transparansi</h3>
                            <p class="text-slate-500 text-sm leading-relaxed mb-6 flex-grow">
                                Publikasi data statistik kependudukan, realisasi anggaran, dan laporan akuntabilitas
                                kinerja pemerintah.
                            </p>
                            <button
                                class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2.5 rounded-lg font-bold text-xs uppercase tracking-wider transition-all w-full md:w-fit">
                                Lihat Selengkapnya
                            </button>
                        </div>
                        <div
                            class="bg-white rounded-2xl p-8 border border-slate-100 shadow-sm hover:shadow-md transition-all group flex flex-col h-full">
                            <div
                                class="w-14 h-14 bg-indigo-50 rounded-2xl flex items-center justify-center mb-6 group-hover:bg-indigo-600 transition-colors">
                                <span
                                    class="material-symbols-outlined text-indigo-600 group-hover:text-white text-3xl">folder_zip</span>
                            </div>
                            <h3 class="text-xl font-bold text-slate-900 mb-3">Pusat Unduhan</h3>
                            <p class="text-slate-500 text-sm leading-relaxed mb-6 flex-grow">
                                Unduh dokumen publik, formulir layanan, Peraturan Kelurahan, hingga infografis warta
                                resmi.
                            </p>
                            <button
                                class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2.5 rounded-lg font-bold text-xs uppercase tracking-wider transition-all w-full md:w-fit">
                                Lihat Selengkapnya
                            </button>
                        </div>
                    </div>
                </div>
                <div class="lg:col-span-4">
                    <!-- =============== WIDGET =============== -->
                    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden mb-8">
                        <div class="bg-slate-50/50 p-6 border-b border-slate-100">
                            <h3 class="text-lg font-bold text-slate-900 flex items-center gap-2">
                                <span class="material-symbols-outlined text-blue-600">event_upcoming</span>
                                Agenda Mendatang
                            </h3>
                            <p class="text-xs text-slate-500 mt-1">Status dan jadwal kegiatan terkini</p>
                        </div>
                        <div class="p-6 space-y-6">
                            <div class="flex gap-4">
                                <div class="flex flex-col items-center">
                                    <div class="w-3 h-3 rounded-full bg-blue-600 mt-1.5 ring-4 ring-blue-50"></div>
                                    <div class="w-0.5 h-full bg-slate-100 my-1"></div>
                                </div>
                                <div class="pb-2">
                                    <span
                                        class="text-[10px] font-bold text-blue-600 uppercase tracking-widest block mb-1">Besok
                                        • 09:00 WIB</span>
                                    <h4 class="text-sm font-bold text-slate-900 leading-snug">Posyandu Balita RW 04
                                    </h4>
                                    <p class="text-xs text-slate-500 mt-1">Lokasi: Balai RW 04, Jl. Kenanga</p>
                                </div>
                            </div>
                            <div class="flex gap-4">
                                <div class="flex flex-col items-center">
                                    <div class="w-3 h-3 rounded-full bg-slate-200 mt-1.5"></div>
                                    <div class="w-0.5 h-full bg-slate-100 my-1"></div>
                                </div>
                                <div class="pb-2">
                                    <span
                                        class="text-[10px] font-bold text-slate-400 uppercase tracking-widest block mb-1">28
                                        Okt • 07:30 WIB</span>
                                    <h4 class="text-sm font-bold text-slate-900 leading-snug">Kerja Bakti Lingkungan
                                    </h4>
                                    <p class="text-xs text-slate-500 mt-1">Lokasi: Seluruh Wilayah Kelurahan</p>
                                </div>
                            </div>
                            <div class="flex gap-4">
                                <div class="flex flex-col items-center">
                                    <div class="w-3 h-3 rounded-full bg-slate-200 mt-1.5"></div>
                                </div>
                                <div>
                                    <span
                                        class="text-[10px] font-bold text-slate-400 uppercase tracking-widest block mb-1">30
                                        Okt • 19:30 WIB</span>
                                    <h4 class="text-sm font-bold text-slate-900 leading-snug">Rapat Persiapan HUT</h4>
                                    <p class="text-xs text-slate-500 mt-1">Lokasi: Aula Kantor Kelurahan</p>
                                </div>
                            </div>
                        </div>
                        <div class="p-6 pt-0">
                            <button
                                class="w-full py-3 bg-slate-50 hover:bg-slate-100 text-slate-600 text-sm font-bold rounded-xl transition-all flex items-center justify-center gap-2 border border-slate-100">
                                <span class="material-icons text-lg">calendar_today</span> Lihat Kalender Lengkap
                            </button>
                        </div>
                    </div>
                    <div class="bg-blue-600 rounded-2xl p-8 text-white relative overflow-hidden shadow-sm">
                        <div class="relative z-10">
                            <h3 class="text-xl font-bold mb-2">Langganan Warta</h3>
                            <p class="text-blue-100 text-sm mb-6">Dapatkan berita dan pengumuman terbaru langsung di
                                email Anda.</p>
                            <input
                                class="w-full bg-blue-500 border border-blue-400 rounded-xl px-4 py-3 text-sm placeholder-blue-200 text-white mb-3 focus:ring-white outline-none"
                                placeholder="Alamat Email" type="email" />
                            <button
                                class="w-full py-3 bg-white text-blue-600 font-bold rounded-xl hover:bg-blue-50 transition-colors shadow-sm">BERLANGGANAN</button>
                        </div>
                        <span
                            class="material-symbols-outlined absolute -right-4 -bottom-4 text-white/10 text-9xl rotate-12">mail</span>
                    </div>
                </div>
            </div>
        </section>
        <section class="bg-white py-20 border-y border-slate-100">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex flex-col md:flex-row md:items-end justify-between mb-10 gap-4">
                    <div>
                        <h3 class="text-2xl font-bold text-slate-900 flex items-center gap-3">
                            <span class="material-symbols-outlined text-blue-600">article</span> Rilis Dokumen Terbaru
                        </h3>
                        <p class="text-slate-500 mt-2">Daftar publikasi dan dokumen resmi yang baru dirilis.</p>
                    </div>
                    <a class="text-blue-600 font-bold text-sm uppercase tracking-wider hover:underline"
                        href="#">Lihat Semua Dokumen</a>
                </div>
                <div class="border border-slate-100 rounded-2xl overflow-hidden shadow-sm">
                    <div class="overflow-x-auto">
                        <table class="w-full text-left">
                            <thead>
                                <tr class="bg-slate-50 border-b border-slate-100">
                                    <th class="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-widest">
                                        Nama Dokumen</th>
                                    <th class="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-widest">
                                        Kategori</th>
                                    <th class="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-widest">
                                        Tgl Terbit</th>
                                    <th
                                        class="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-widest text-right">
                                        Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                <tr class="hover:bg-slate-50/50 transition-colors">
                                    <td class="px-6 py-5">
                                        <div class="flex items-center gap-4">
                                            <div
                                                class="w-10 h-10 bg-red-50 rounded-lg flex items-center justify-center">
                                                <span
                                                    class="material-symbols-outlined text-red-500">picture_as_pdf</span>
                                            </div>
                                            <div>
                                                <p class="font-bold text-slate-900">Laporan Akuntabilitas Kinerja
                                                    2023.pdf</p>
                                                <p class="text-xs text-slate-400">Ukuran: 3.4 MB</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-5">
                                        <span
                                            class="px-3 py-1 bg-emerald-100 text-emerald-700 text-[10px] font-bold uppercase rounded-full">Transparansi</span>
                                    </td>
                                    <td class="px-6 py-5 text-sm text-slate-500">22 Okt 2023</td>
                                    <td class="px-6 py-5 text-right">
                                        <button
                                            class="text-blue-600 font-bold text-xs uppercase hover:text-blue-800">Unduh</button>
                                    </td>
                                </tr>
                                <tr class="hover:bg-slate-50/50 transition-colors">
                                    <td class="px-6 py-5">
                                        <div class="flex items-center gap-4">
                                            <div
                                                class="w-10 h-10 bg-blue-50 rounded-lg flex items-center justify-center">
                                                <span
                                                    class="material-symbols-outlined text-blue-500">description</span>
                                            </div>
                                            <div>
                                                <p class="font-bold text-slate-900">Surat Edaran Keamanan
                                                    Lingkungan.pdf</p>
                                                <p class="text-xs text-slate-400">Ukuran: 850 KB</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-5">
                                        <span
                                            class="px-3 py-1 bg-orange-100 text-orange-700 text-[10px] font-bold uppercase rounded-full">Pengumuman</span>
                                    </td>
                                    <td class="px-6 py-5 text-sm text-slate-500">18 Okt 2023</td>
                                    <td class="px-6 py-5 text-right">
                                        <button
                                            class="text-blue-600 font-bold text-xs uppercase hover:text-blue-800">Unduh</button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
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
