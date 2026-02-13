<!DOCTYPE html>
<html lang="id">

{{-- HEAD COMPONENT --}}
<x-layout.head
    title="Layanan Data Kependudukan | Kelurahan Portal"
    primary-color="#0a61b8"
    font-family="Public Sans"
/>

<body class="font-display bg-background-light dark:bg-background-dark text-slate-800 dark:text-slate-200 transition-colors duration-200 min-h-screen flex flex-col">

    {{-- NAVIGATION --}}
    <x-layout.navbar active-route="cek-data" />

    {{-- HERO SECTION --}}
    <x-sections.hero size="xl" background="white">
        <x-slot:title>Layanan Data Kependudukan Digital</x-slot:title>

        <x-slot:subtitle>
            Cek dan perbarui data kependudukan Anda dengan mudah melalui portal layanan digital kami.
        </x-slot:subtitle>
    </x-sections.hero>

    <main class="flex-grow">

        {{-- CEK DATA SECTION --}}
        <section class="py-12 px-4">
            <div class="max-w-4xl mx-auto">
                <x-ui.card variant="bordered" padding="lg">
                    <x-slot:icon>person_search</x-slot:icon>
                    <x-slot:title>Cek Data Warga</x-slot:title>

                    <p class="text-slate-500 dark:text-slate-400 mb-6">
                        Masukkan NIK Anda untuk melihat data kependudukan
                    </p>

                    <form class="space-y-6" method="POST" action="#">
                        @csrf

                        <x-ui.input
                            name="nik"
                            label="NIK (Nomor Induk Kependudukan)"
                            placeholder="Masukkan 16 Digit NIK Anda"
                            icon="badge"
                            :required="true"
                        />

                        <p class="text-sm text-slate-400 dark:text-slate-500">
                            *Pastikan NIK yang Anda masukkan sesuai dengan KTP atau Kartu Keluarga.
                        </p>

                        <x-slot:footer>
                            <x-ui.button type="submit" size="lg" icon="search" class="w-full md:w-auto">
                                Cek Data
                            </x-ui.button>
                        </x-slot:footer>
                    </form>
                </x-ui.card>
            </div>
        </section>

        {{-- DIVIDER --}}
        <x-sections.divider text="Atau" class="max-w-4xl mx-auto px-4" />

        {{-- FORM INPUT DATA SECTION --}}
        <section class="pb-12 px-4">
            <div class="max-w-4xl mx-auto">
                <x-ui.card variant="bordered" padding="lg">
                    <x-slot:icon>app_registration</x-slot:icon>
                    <x-slot:title>Formulir Input Data Mandiri</x-slot:title>

                    <p class="text-slate-500 dark:text-slate-400 mb-8">
                        Lengkapi formulir di bawah ini untuk mengajukan pembaruan data.
                    </p>

                    <form class="space-y-6" method="POST" action="#">
                        @csrf

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <x-ui.input
                                name="name"
                                label="Nama Lengkap"
                                placeholder="Sesuai KTP"
                                icon="person"
                                :required="true"
                            />

                            <x-ui.input
                                name="phone"
                                type="tel"
                                label="Nomor HP (WhatsApp)"
                                placeholder="Contoh: 081234567890"
                                icon="phone"
                                :required="true"
                            />
                        </div>

                        <x-ui.select
                            name="category"
                            label="Kategori Data"
                            :options="[
                                ['value' => 'pindah', 'label' => 'Pindah Datang / Domisili'],
                                ['value' => 'lahir', 'label' => 'Laporan Kelahiran'],
                                ['value' => 'mati', 'label' => 'Laporan Kematian'],
                                ['value' => 'alamat', 'label' => 'Perubahan Alamat'],
                                ['value' => 'lainnya', 'label' => 'Lain-lain'],
                            ]"
                            placeholder="Pilih Kategori Pembaruan"
                            :required="true"
                        />

                        <x-ui.textarea
                            name="address"
                            label="Alamat Lengkap"
                            placeholder="Tuliskan alamat domisili saat ini"
                            rows="4"
                            :required="true"
                        />

                        <x-sections.file-upload
                            name="document"
                            label="Unggah Scan KTP / KK"
                            accept=".jpg,.jpeg,.png,.pdf"
                            max-size="2MB"
                            description="Format: JPG, PNG, atau PDF"
                            :required="true"
                        />

                        <x-slot:footer>
                            <div class="flex justify-end gap-4">
                                <x-ui.button variant="outline" type="button">
                                    Reset
                                </x-ui.button>
                                <x-ui.button type="submit" size="lg" icon="send">
                                    Kirim Data Mandiri
                                </x-ui.button>
                            </div>
                        </x-slot:footer>
                    </form>
                </x-ui.card>
            </div>
        </section>

        {{-- INFO SECTION --}}
        <section class="pb-20 px-4">
            <div class="max-w-4xl mx-auto">
                <x-sections.section-header
                    title="Informasi Penting"
                    subtitle="Hal yang perlu Anda ketahui"
                    size="md"
                />

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <x-ui.card padding="md">
                        <div class="text-center">
                            <div class="w-16 h-16 bg-primary/10 rounded-full flex items-center justify-center mx-auto mb-4">
                                <x-ui.icon name="security" size="lg" color="text-primary" />
                            </div>
                            <h3 class="font-bold mb-2">Keamanan Data</h3>
                            <p class="text-sm text-slate-600 dark:text-slate-400">
                                Data Anda aman dan terenkripsi
                            </p>
                        </div>
                    </x-ui.card>

                    <x-ui.card padding="md">
                        <div class="text-center">
                            <div class="w-16 h-16 bg-primary/10 rounded-full flex items-center justify-center mx-auto mb-4">
                                <x-ui.icon name="schedule" size="lg" color="text-primary" />
                            </div>
                            <h3 class="font-bold mb-2">Proses Cepat</h3>
                            <p class="text-sm text-slate-600 dark:text-slate-400">
                                Maksimal 3 hari kerja
                            </p>
                        </div>
                    </x-ui.card>

                    <x-ui.card padding="md">
                        <div class="text-center">
                            <div class="w-16 h-16 bg-primary/10 rounded-full flex items-center justify-center mx-auto mb-4">
                                <x-ui.icon name="support_agent" size="lg" color="text-primary" />
                            </div>
                            <h3 class="font-bold mb-2">Dukungan 24/7</h3>
                            <p class="text-sm text-slate-600 dark:text-slate-400">
                                Kami siap membantu Anda
                            </p>
                        </div>
                    </x-ui.card>
                </div>
            </div>
        </section>

    </main>

    {{-- FOOTER --}}
    <x-layout.footer />

</body>

</html>
