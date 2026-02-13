<!DOCTYPE html>

<html lang="id">

<head>

    <script src="https://cdn.tailwindcss.com"></script>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>Website Resmi Kelurahan - Profesional &amp; Melayani</title>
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
                        "accent-gold": "#d4af37",
                        "background-light": "#f6f6f8",
                        "background-dark": "#101622",
                    },
                    fontFamily: {
                        "display": ["Public Sans"]
                    },
                    borderRadius: { "DEFAULT": "0.25rem", "lg": "0.5rem", "xl": "0.75rem", "full": "9999px" },
                },
            },
        }
    </script>
</head>

<body class="font-display bg-background-light dark:bg-background-dark text-slate-800 dark:text-slate-200">
    <x-layout.navbar :activeRoute="'home'" :transparent="true" />
    <!-- Hero Section -->
    <section class="relative h-[600px] flex items-center justify-center overflow-hidden">
        <div class="absolute inset-0">
            <img alt="Kantor Kelurahan Modern" class="w-full h-full object-cover"
                data-alt="Modern government administrative building with clean architecture"
                src="https://lh3.googleusercontent.com/aida-public/AB6AXuBUC9Hwtv_EXSKYSAlBT4bHA7FQMlbje-rVBN6IoULW4hXdJtYK4wRVoGDkxXvj0EqHiuMEryN7T73OHY51E6Ohpos84Sb6PKodwGkqDigsKsRIJlb3jpiNKh3EWK7MANm5wN-dRDQuhwip0xvSAN7HX8i5QC34rVmFRc0QLlk0ct07U4oKQvd2TwctczmS9aRP1aMYOecH0BF9BXwZ8esnksvNjv1cE5-y3HjaDCJjvoej0k93Ezz1Wa4wivGeFgdwrWdIB-S6bhp-" />
            <div class="absolute inset-0 bg-gradient-to-r from-primary/90 to-primary/40"></div>
        </div>
        <div class="relative z-10 max-w-4xl px-4 text-center text-white">
            <h1 class="text-5xl font-extrabold mb-6 leading-tight">Selamat Datang di Website Resmi <br /><span
                    class="text-accent-gold">Kelurahan Kita</span></h1>
            <p class="text-xl mb-10 opacity-90 font-light max-w-2xl mx-auto">Akses informasi publik, layanan
                administrasi, dan kabar terkini lingkungan Kelurahan secara cepat, transparan, dan akuntabel.</p>
            <div class="relative max-w-2xl mx-auto">
                <div class="flex items-center bg-white rounded-xl shadow-2xl p-2">
                    <x-ui.icon name="search" color="text-slate-400" class="px-4" />
                    <x-ui.input 
                        name="search" 
                        placeholder="Cari layanan, berita, atau informasi publik..." 
                        class="border-none focus:ring-0 text-lg py-3" 
                    />
                    <x-ui.button variant="primary" size="md" class="shrink-0">CARI</x-ui.button>
                </div>
                <div class="mt-4 flex flex-wrap justify-center gap-2 text-sm">
                    <span class="opacity-80">Populer:</span>
                    <a class="bg-white/20 hover:bg-white/30 backdrop-blur-md px-3 py-1 rounded-full" href="#">Cek
                        KTP</a>
                    <a class="bg-white/20 hover:bg-white/30 backdrop-blur-md px-3 py-1 rounded-full" href="#">Izin
                        Usaha</a>
                    <a class="bg-white/20 hover:bg-white/30 backdrop-blur-md px-3 py-1 rounded-full" href="#">Bantuan
                        Sosial</a>
                </div>
            </div>
        </div>
    </section>
    <!-- Services Section (Layanan Unggulan) -->
    <section class="py-20 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <h2 class="text-3xl font-bold text-slate-900 dark:text-white mb-4">Layanan Unggulan</h2>
            <div class="h-1.5 w-24 bg-accent-gold mx-auto rounded-full"></div>
            <p class="mt-4 text-slate-600 dark:text-slate-400">Pilih jenis layanan masyarakat yang Anda butuhkan di
                bawah ini.</p>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
            <!-- Card 1 -->
            <x-ui.card class="group hover:shadow-xl hover:-translate-y-2 transition-all cursor-pointer">
                <div class="w-16 h-16 bg-primary/10 rounded-xl flex items-center justify-center mb-6 group-hover:bg-primary group-hover:text-white transition-colors">
                    <x-ui.icon name="badge" size="lg" color="group-hover:text-white" />
                </div>
                <h3 class="text-xl font-bold mb-3 text-slate-900 dark:text-white">Adm. Kependudukan</h3>
                <p class="text-slate-500 dark:text-slate-400 text-sm leading-relaxed mb-6">Pengurusan KTP, KK, Akta
                    Kelahiran, dan Surat Pindah domisili.</p>
                <div class="flex items-center text-primary font-bold text-sm">
                    LIHAT DETAIL <x-ui.icon name="arrow_forward" size="sm" class="ml-2" />
                </div>
            </x-ui.card>
            
            <!-- Card 2 -->
            <x-ui.card class="group hover:shadow-xl hover:-translate-y-2 transition-all cursor-pointer">
                <div class="w-16 h-16 bg-primary/10 rounded-xl flex items-center justify-center mb-6 group-hover:bg-primary group-hover:text-white transition-colors">
                    <x-ui.icon name="store" size="lg" color="group-hover:text-white" />
                </div>
                <h3 class="text-xl font-bold mb-3 text-slate-900 dark:text-white">Perizinan Usaha</h3>
                <p class="text-slate-500 dark:text-slate-400 text-sm leading-relaxed mb-6">Surat Izin Usaha Mikro (IUMK)
                    dan rekomendasi usaha lainnya.</p>
                <div class="flex items-center text-primary font-bold text-sm">
                    LIHAT DETAIL <x-ui.icon name="arrow_forward" size="sm" class="ml-2" />
                </div>
            </x-ui.card>
            
            <!-- Card 3 -->
            <x-ui.card class="group hover:shadow-xl hover:-translate-y-2 transition-all cursor-pointer">
                <div class="w-16 h-16 bg-primary/10 rounded-xl flex items-center justify-center mb-6 group-hover:bg-primary group-hover:text-white transition-colors">
                    <x-ui.icon name="volunteer_activism" size="lg" color="group-hover:text-white" />
                </div>
                <h3 class="text-xl font-bold mb-3 text-slate-900 dark:text-white">Bantuan Sosial</h3>
                <p class="text-slate-500 dark:text-slate-400 text-sm leading-relaxed mb-6">Informasi dan pendaftaran
                    bantuan sosial, BPJS PBI, dan BLT.</p>
                <div class="flex items-center text-primary font-bold text-sm">
                    LIHAT DETAIL <x-ui.icon name="arrow_forward" size="sm" class="ml-2" />
                </div>
            </x-ui.card>
            
            <!-- Card 4 -->
            <x-ui.card class="group hover:shadow-xl hover:-translate-y-2 transition-all cursor-pointer">
                <div class="w-16 h-16 bg-primary/10 rounded-xl flex items-center justify-center mb-6 group-hover:bg-primary group-hover:text-white transition-colors">
                    <x-ui.icon name="report_problem" size="lg" color="group-hover:text-white" />
                </div>
                <h3 class="text-xl font-bold mb-3 text-slate-900 dark:text-white">Pengaduan</h3>
                <p class="text-slate-500 dark:text-slate-400 text-sm leading-relaxed mb-6">Sampaikan keluhan dan laporan
                    warga terkait fasilitas umum atau keamanan.</p>
                <div class="flex items-center text-primary font-bold text-sm">
                    LIHAT DETAIL <x-ui.icon name="arrow_forward" size="sm" class="ml-2" />
                </div>
            </x-ui.card>
        </div>
    </section>
    <!-- News & Events Section -->
    <section class="py-20 bg-slate-50 dark:bg-slate-900/50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-end mb-12">
                <div>
                    <h2 class="text-3xl font-bold text-slate-900 dark:text-white mb-2">Berita &amp; Kegiatan</h2>
                    <p class="text-slate-600 dark:text-slate-400">Update terkini informasi dan aktivitas di lingkungan
                        kelurahan.</p>
                </div>
                <a class="text-primary font-bold flex items-center hover:underline" href="#">
                    LIHAT SEMUA BERITA <x-ui.icon name="chevron_right" class="ml-1" />
                </a>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <!-- News 1 -->
                <x-ui.card class="overflow-hidden hover:shadow-md transition-shadow" padding="sm">
                    <div class="relative h-48 overflow-hidden -mx-4 -mt-4 mb-4">
                        <img alt="Kegiatan Kerja Bakti"
                            class="w-full h-full object-cover hover:scale-105 transition-transform duration-500"
                            data-alt="Group of citizens participating in a community clean-up activity"
                            src="https://lh3.googleusercontent.com/aida-public/AB6AXuA-NUVdgS_8zMu_zJMe_E3NoeYBacdzhI8S0HwhsFC4cUGe6_YlReuP2SJZ9Jb5BlCJE6Xx48q-SBPKvn23-cuo38jEjeNEKGZFB3pglpMWQjgjyx_B7hKTLuE3N0N3BxP4OdEtpiYo5NxTs0Hj_PcGljtS1_VUD3Hn6YIg5C_H03im0O9iyOPInVPNwgfUMycxxwp8BTzww9yIfRU_FuoFV1gzWkrqrm9cBcGlDCYAoSY2J5NWDaVbcTq9iIzyYtnLhcpbNVCFNMgZ" />
                        <div class="absolute top-4 left-4">
                            <x-ui.badge variant="primary" size="sm">Kegiatan</x-ui.badge>
                        </div>
                    </div>
                    <div class="text-xs text-slate-400 mb-2 flex items-center">
                        <x-ui.icon name="calendar_today" size="sm" class="mr-1" /> 15 Oktober 2023
                    </div>
                    <h4 class="text-lg font-bold mb-3 line-clamp-2 hover:text-primary transition-colors cursor-pointer">
                        Warga Kompak Melaksanakan Kerja Bakti Rutin di RW 04
                    </h4>
                    <p class="text-slate-500 dark:text-slate-400 text-sm line-clamp-3 mb-4">
                        Dalam rangka menjaga kebersihan lingkungan dan mencegah banjir di musim hujan, warga RW 04 bersama petugas PPSU mengadakan pembersihan saluran air...
                    </p>
                    <a class="text-primary font-semibold text-sm" href="#">Baca Selengkapnya</a>
                </x-ui.card>
                
                <!-- News 2 -->
                <x-ui.card class="overflow-hidden hover:shadow-md transition-shadow" padding="sm">
                    <div class="relative h-48 overflow-hidden -mx-4 -mt-4 mb-4">
                        <img alt="Penyuluhan Kesehatan"
                            class="w-full h-full object-cover hover:scale-105 transition-transform duration-500"
                            data-alt="Health professional giving a presentation to a group of elderly people"
                            src="https://lh3.googleusercontent.com/aida-public/AB6AXuCxskVVt7SRXf3PMk4RBfatV8z64o2xNKV2zUoFVIDxq-547LDhg0MIc_CCfoZZMm4c9P-Ws9IS0rBvfhGJOMr6gIJznFVBQC8VmlAd7oiMu0GKkqYpdKebgUbUcorfyHdSdMClH7W-J8CZuOLPFGEs77609xcV_p_M7aV6sd55CwjHB0URupCTMfl1MalwdrZpXSq-Q2Vy_98oc7wCyqBYYN-dVPCNVSad3fUF1Z1e6hd_OU1WVbVcegDvU2_7iBacOE2Or3d7ev59" />
                        <div class="absolute top-4 left-4">
                            <x-ui.badge variant="success" size="sm">Kesehatan</x-ui.badge>
                        </div>
                    </div>
                    <div class="text-xs text-slate-400 mb-2 flex items-center">
                        <x-ui.icon name="calendar_today" size="sm" class="mr-1" /> 12 Oktober 2023
                    </div>
                    <h4 class="text-lg font-bold mb-3 line-clamp-2 hover:text-primary transition-colors cursor-pointer">
                        Penyuluhan Pencegahan Stunting Bagi Ibu Hamil di Posyandu Melati
                    </h4>
                    <p class="text-slate-500 dark:text-slate-400 text-sm line-clamp-3 mb-4">
                        Puskesmas setempat berkolaborasi dengan pihak kelurahan mengadakan penyuluhan gizi seimbang bagi ibu hamil sebagai upaya menekan angka stunting...
                    </p>
                    <a class="text-primary font-semibold text-sm" href="#">Baca Selengkapnya</a>
                </x-ui.card>
                
                <!-- News 3 -->
                <x-ui.card class="overflow-hidden hover:shadow-md transition-shadow" padding="sm">
                    <div class="relative h-48 overflow-hidden -mx-4 -mt-4 mb-4">
                        <img alt="Rapat Desa"
                            class="w-full h-full object-cover hover:scale-105 transition-transform duration-500"
                            data-alt="Administrative staff working on paperwork in an office setting"
                            src="https://lh3.googleusercontent.com/aida-public/AB6AXuDjKd9JhndPM2mtHfy84OjkN1y30q36GGARbCtor4w0o8apDpcEZU7IXrTRka07lsTF3WxU92uw7cdlqlU9zmWb73ijlo21Ue3GU7jACZkOhX5kFjlvwCsUhn9h8X9IiDDyllQwqJW3cq0xgptmbfbgWHgnSKmMZuNugFOT6uW3dWKQqF0t54xfS44A0-5XBzuntQdjkeVTajjQ2akjRu1wWZ-dvgf_Q-NJtzttIjxLhpFNDi-_O9gq6sck5InHL2NwaFiaCKJgUkIS" />
                        <div class="absolute top-4 left-4">
                            <x-ui.badge variant="warning" size="sm">Pengumuman</x-ui.badge>
                        </div>
                    </div>
                    <div class="text-xs text-slate-400 mb-2 flex items-center">
                        <x-ui.icon name="calendar_today" size="sm" class="mr-1" /> 10 Oktober 2023
                    </div>
                    <h4 class="text-lg font-bold mb-3 line-clamp-2 hover:text-primary transition-colors cursor-pointer">
                        Penyaluran Bantuan Langsung Tunai (BLT) Tahap II Telah Selesai
                    </h4>
                    <p class="text-slate-500 dark:text-slate-400 text-sm line-clamp-3 mb-4">
                        Bantuan tunai dari pemerintah pusat telah berhasil disalurkan kepada 450 Keluarga Penerima Manfaat (KPM) yang terdata di sistem kependudukan...
                    </p>
                    <a class="text-primary font-semibold text-sm" href="#">Baca Selengkapnya</a>
                </x-ui.card>
            </div>
        </div>
    </section>
    <!-- Profile Lurah Section -->
    <section class="py-20 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-primary rounded-3xl overflow-hidden flex flex-col lg:flex-row items-stretch">
            <div class="lg:w-1/3 relative min-h-[400px]">
                <img alt="Foto Lurah" class="absolute inset-0 w-full h-full object-cover object-top"
                    data-alt="Professional portrait of a male administrative leader in a formal suit"
                    src="https://lh3.googleusercontent.com/aida-public/AB6AXuDR0YJK7Jp0NyKOuae75fIbgc0pVz3fVmLmzSg6BBLe1YwvDkqqjEPsFrXgetRBKfz44xac94CzQuUBX7Tuhhg5k0_sYZiUClBwo6t1oShbt93_qf-g5xYviuW08YjIeKO8sYBjRYZN5RisdmC6COHKkPuFDK3gEWK-D1IrqZY9rLdpgT5lfnqtCtg_fej3_Fd8ja-HWZ_RvMKSZo_sv8Zoe_TqZQBz3ODPCWVn2O90UbZgHlifQrajeykOgldlDZBIEyFIasSmUYcq" />
                <div
                    class="absolute bottom-0 left-0 right-0 bg-gradient-to-t from-primary/80 to-transparent p-8 lg:hidden">
                    <h3 class="text-white text-2xl font-bold">Drs. H. Ahmad Fauzi, M.Si</h3>
                    <p class="text-accent-gold font-medium">Lurah Terpilih</p>
                </div>
            </div>
            <div class="lg:w-2/3 p-8 lg:p-16 flex flex-col justify-center">
                <div class="hidden lg:block mb-8">
                    <h3 class="text-white text-4xl font-extrabold mb-2">Sambutan Lurah</h3>
                    <div class="h-1.5 w-20 bg-accent-gold rounded-full"></div>
                </div>
                <blockquote class="text-white/90 text-xl italic leading-relaxed mb-8">
                    "Visi kami adalah mewujudkan Kelurahan yang mandiri, sejahtera, dan melayani dengan sepenuh hati
                    melalui digitalisasi birokrasi dan pemberdayaan masyarakat yang inklusif."
                </blockquote>
                <div class="text-white mb-10">
                    <h4 class="text-2xl font-bold">Drs. H. Ahmad Fauzi, M.Si</h4>
                    <p class="text-accent-gold font-medium uppercase tracking-wider text-sm">Kepala Kelurahan - NIP.
                        19750821 199803 1 002</p>
                </div>
                <div class="flex flex-wrap gap-4">
                    <x-ui.button variant="secondary" size="lg" icon="person_search" class="bg-white text-primary hover:bg-slate-100">
                        PROFIL LENGKAP
                    </x-ui.button>
                    <x-ui.button variant="outline" size="lg" class="border-white/30 text-white hover:bg-white/10">
                        VISI &amp; MISI
                    </x-ui.button>
                </div>
            </div>
        </div>
    </section>
    <!-- Footer -->
    <footer class="bg-slate-900 text-slate-300 pt-20 pb-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-4 gap-12 mb-16">
                <!-- Column 1: Identity -->
                <div class="col-span-1 lg:col-span-1">
                    <div class="flex items-center gap-3 mb-6">
                        <div class="bg-primary/20 p-2 rounded-lg">
                            <x-ui.icon name="account_balance" color="text-primary" size="lg" />
                        </div>
                        <h2 class="text-white font-bold text-xl">KELURAHAN<br />OFFICIAL</h2>
                    </div>
                    <p class="text-sm leading-relaxed mb-6 opacity-70">Situs web resmi penyelenggaraan pemerintahan
                        Kelurahan dalam upaya optimalisasi pelayanan publik yang transparan dan berbasis teknologi
                        informasi.</p>
                    <div class="flex space-x-4">
                        <a class="w-10 h-10 bg-white/5 flex items-center justify-center rounded-lg hover:bg-primary transition-colors"
                            href="#">
                            <x-ui.icon name="facebook" size="md" />
                        </a>
                        <a class="w-10 h-10 bg-white/5 flex items-center justify-center rounded-lg hover:bg-primary transition-colors"
                            href="#">
                            <x-ui.icon name="alternate_email" size="md" />
                        </a>
                        <a class="w-10 h-10 bg-white/5 flex items-center justify-center rounded-lg hover:bg-primary transition-colors"
                            href="#">
                            <x-ui.icon name="share" size="md" />
                        </a>
                    </div>
                </div>
                <!-- Column 2: Quick Links -->
                <div>
                    <h3 class="text-white font-bold text-lg mb-6 flex items-center">Tautan Cepat</h3>
                    <ul class="space-y-4 text-sm">
                        <li><a class="hover:text-primary transition-colors flex items-center" href="#">
                            <x-ui.icon name="arrow_forward_ios" size="sm" class="mr-2" /> Profil Kelurahan</a>
                        </li>
                        <li><a class="hover:text-primary transition-colors flex items-center" href="#">
                            <x-ui.icon name="arrow_forward_ios" size="sm" class="mr-2" /> Struktur Organisasi</a>
                        </li>
                        <li><a class="hover:text-primary transition-colors flex items-center" href="#">
                            <x-ui.icon name="arrow_forward_ios" size="sm" class="mr-2" /> Info Pelayanan Publik</a>
                        </li>
                        <li><a class="hover:text-primary transition-colors flex items-center" href="#">
                            <x-ui.icon name="arrow_forward_ios" size="sm" class="mr-2" /> Laporan Transparansi</a>
                        </li>
                        <li><a class="hover:text-primary transition-colors flex items-center" href="#">
                            <x-ui.icon name="arrow_forward_ios" size="sm" class="mr-2" /> Pengumuman</a>
                        </li>
                    </ul>
                </div>
                <!-- Column 3: Contacts & Hours -->
                <div>
                    <h3 class="text-white font-bold text-lg mb-6 flex items-center">Kontak Kami</h3>
                    <ul class="space-y-4 text-sm">
                        <li class="flex items-start gap-3">
                            <x-ui.icon name="place" color="text-primary" class="mt-0.5" />
                            <span>Jl. Pemerintahan Utama No. 123, <br />Kota Metropolitan, 12345</span>
                        </li>
                        <li class="flex items-center gap-3">
                            <x-ui.icon name="phone" color="text-primary" />
                            <span>(021) 555-0123</span>
                        </li>
                        <li class="flex items-center gap-3">
                            <x-ui.icon name="email" color="text-primary" />
                            <span>kelurahan.pusat@kota.go.id</span>
                        </li>
                        <li class="mt-6 p-4 bg-white/5 rounded-lg border border-white/10">
                            <div class="flex items-center gap-2 text-white font-semibold mb-2">
                                <x-ui.icon name="schedule" size="sm" /> Jam Operasional
                            </div>
                            <p class="text-xs opacity-70">Senin - Jumat: 08:00 - 16:00 WIB</p>
                            <p class="text-xs opacity-70">Sabtu &amp; Minggu: Tutup</p>
                        </li>
                    </ul>
                </div>
                <!-- Column 4: Map -->
                <div>
                    <h3 class="text-white font-bold text-lg mb-6 flex items-center">Lokasi Kantor</h3>
                    <div class="h-48 rounded-xl overflow-hidden bg-slate-800 border border-white/10">
                        <div class="w-full h-full bg-slate-700 relative">
                            <img alt="Map Placeholder" class="w-full h-full object-cover opacity-50 grayscale"
                                data-alt="Abstract map layout showing city streets and districts"
                                data-location="Jakarta, Indonesia"
                                src="https://lh3.googleusercontent.com/aida-public/AB6AXuDbt16sRBq568wSSU8Zj0Ho6_D0v_QUvR56U6_nL0CdWykXVeh_q9m5Qo-az9owDCKU0VHSOInIl9mCG4-5t1dSW1M-n0ILd30RoT237UveY_5gAzKJxxYI1yd5XkHq8eG1GsvlqSOCYaAIyLneyJvG6bH4fVPqTUreihbqBzK-suWefo7I6w0Wki9FuUhEsL0n8a-h8eZe1R_qrWxAig0GE5y2RVPE1SFc3Lf-o6_LMI0mXEPVLSY540WBd1wr1oABQKHT8FXoURrW" />
                            <div class="absolute inset-0 flex items-center justify-center">
                                <div class="bg-primary text-white p-2 rounded-full shadow-lg pulse">
                                    <x-ui.icon name="location_on" />
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div
                class="pt-8 border-t border-white/10 flex flex-col md:flex-row justify-between items-center gap-4 text-xs opacity-50">
                <p>© 2023 Pemerintah Kelurahan Resmi. Semua Hak Dilindungi.</p>
                <div class="flex gap-6">
                    <a class="hover:text-white transition-colors" href="#">Syarat &amp; Ketentuan</a>
                    <a class="hover:text-white transition-colors" href="#">Kebijakan Privasi</a>
                    <a class="hover:text-white transition-colors" href="#">Peta Situs</a>
                </div>
            </div>
        </div>
    </footer>
</body>

</html>
