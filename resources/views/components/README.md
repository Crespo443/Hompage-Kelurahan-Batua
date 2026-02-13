# 📦 Dokumentasi Komponen Blade - Kelurahan Digital

Dokumentasi lengkap untuk semua komponen yang telah dibuat berdasarkan analisis dari view yang ada.

## 📁 Struktur Folder

```
resources/views/components/
├── layout/           # Komponen layout utama
│   ├── head.blade.php
│   ├── navbar.blade.php
│   ├── nav-link.blade.php
│   └── footer.blade.php
├── ui/              # Komponen UI dasar
│   ├── button.blade.php
│   ├── card.blade.php
│   ├── input.blade.php
│   ├── textarea.blade.php
│   ├── select.blade.php
│   ├── badge.blade.php
│   └── icon.blade.php
└── sections/        # Komponen section/bagian halaman
    ├── hero.blade.php
    ├── search-bar.blade.php
    ├── section-header.blade.php
    ├── stat-card.blade.php
    ├── contact-info.blade.php
    ├── file-upload.blade.php
    └── divider.blade.php
```

---

## 🎨 Layout Components

### 1. Head Component (`<x-layout.head>`)

**Deskripsi**: Komponen untuk semua meta tags, CSS, fonts, dan Tailwind configuration.

**Props**:
- `title` (string) - Judul halaman (default: "Kelurahan Digital Portal")
- `primaryColor` (string) - Warna primary (default: "#1152d4")
- `secondaryColor` (string) - Warna secondary (default: "#0a61b8")
- `fontFamily` (string) - Font family (default: "Public Sans")

**Contoh Penggunaan**:
```blade
<x-layout.head 
    title="Data Kelurahan | Portal Digital" 
    primary-color="#0a61b8"
    font-family="Public Sans"
/>
```

---

### 2. Navbar Component (`<x-layout.navbar>`)

**Deskripsi**: Komponen navigasi sticky dengan logo dan menu.

**Props**:
- `activeRoute` (string) - Route yang sedang aktif
- `transparent` (boolean) - Background transparan (default: false)

**Contoh Penggunaan**:
```blade
{{-- Basic --}}
<x-layout.navbar active-route="home" />

{{-- Dengan custom logo --}}
<x-layout.navbar active-route="kontak">
    <x-slot:logo>
        <h1 class="font-bold text-lg text-primary">Custom Brand</h1>
    </x-slot:logo>
</x-layout.navbar>
```

---

### 3. Nav Link Component (`<x-layout.nav-link>`)

**Deskripsi**: Link navigasi individual (digunakan dalam navbar).

**Props**:
- `href` (string) - URL tujuan
- `active` (boolean) - Status aktif

**Contoh Penggunaan**:
```blade
<x-layout.nav-link href="/profil" :active="true">
    Profil
</x-layout.nav-link>
```

---

### 4. Footer Component (`<x-layout.footer>`)

**Deskripsi**: Footer dengan informasi kontak dan media sosial.

**Props**:
- `address` (string) - Alamat kantor
- `phone` (string) - Nomor telepon
- `email` (string) - Email
- `year` (string) - Tahun copyright

**Contoh Penggunaan**:
```blade
{{-- Basic --}}
<x-layout.footer />

{{-- Custom --}}
<x-layout.footer 
    address="Jl. Custom No. 456"
    phone="(021) 9876-5432"
    email="custom@example.com"
>
    <x-slot:description>
        <p class="text-sm">Deskripsi custom untuk footer</p>
    </x-slot:description>
</x-layout.footer>
```

---

## 🎯 UI Components

### 1. Button Component (`<x-ui.button>`)

**Deskripsi**: Komponen tombol dengan berbagai variant dan ukuran.

**Props**:
- `variant` (string) - primary, secondary, outline, ghost (default: "primary")
- `size` (string) - sm, md, lg (default: "md")
- `type` (string) - button, submit, reset (default: "button")
- `icon` (string) - Nama icon Material
- `iconPosition` (string) - left, right (default: "right")
- `loading` (boolean) - Status loading (default: false)

**Contoh Penggunaan**:
```blade
{{-- Basic --}}
<x-ui.button>Click Me</x-ui.button>

{{-- Dengan variant dan size --}}
<x-ui.button variant="secondary" size="lg">
    Large Button
</x-ui.button>

{{-- Dengan icon --}}
<x-ui.button icon="send" icon-position="right">
    Kirim
</x-ui.button>

{{-- Loading state --}}
<x-ui.button :loading="true">
    Loading...
</x-ui.button>

{{-- Submit button --}}
<x-ui.button type="submit" variant="primary">
    Submit Form
</x-ui.button>
```

---

### 2. Card Component (`<x-ui.card>`)

**Deskripsi**: Komponen card untuk menampilkan konten.

**Props**:
- `variant` (string) - default, bordered, elevated (default: "default")
- `padding` (string) - sm, md, lg (default: "md")

**Slots**:
- `title` - Judul card
- `icon` - Icon card
- `footer` - Footer card

**Contoh Penggunaan**:
```blade
{{-- Basic --}}
<x-ui.card>
    Konten card disini
</x-ui.card>

{{-- Dengan title dan icon --}}
<x-ui.card variant="bordered" padding="lg">
    <x-slot:icon>description</x-slot:icon>
    <x-slot:title>Judul Card</x-slot:title>
    
    Konten card disini
    
    <x-slot:footer>
        <x-ui.button>Action</x-ui.button>
    </x-slot:footer>
</x-ui.card>
```

---

### 3. Input Component (`<x-ui.input>`)

**Deskripsi**: Field input dengan label dan validasi.

**Props**:
- `type` (string) - text, email, password, tel, etc. (default: "text")
- `name` (string) - Nama field
- `label` (string) - Label field
- `placeholder` (string) - Placeholder text
- `value` (string) - Nilai default
- `required` (boolean) - Field required
- `error` (string) - Pesan error
- `icon` (string) - Icon Material

**Contoh Penggunaan**:
```blade
<x-ui.input 
    name="email" 
    type="email" 
    label="Alamat Email"
    placeholder="Masukkan email Anda"
    icon="email"
    :required="true"
/>

{{-- Dengan error --}}
<x-ui.input 
    name="phone"
    label="Nomor HP"
    error="Nomor HP tidak valid"
/>
```

---

### 4. Textarea Component (`<x-ui.textarea>`)

**Deskripsi**: Field textarea untuk input teks panjang.

**Props**:
- `name` (string) - Nama field
- `label` (string) - Label field
- `placeholder` (string) - Placeholder text
- `value` (string) - Nilai default
- `rows` (integer) - Jumlah baris (default: 3)
- `required` (boolean) - Field required
- `error` (string) - Pesan error

**Contoh Penggunaan**:
```blade
<x-ui.textarea 
    name="message" 
    label="Pesan Anda"
    placeholder="Tuliskan pesan..."
    rows="5"
    :required="true"
/>
```

---

### 5. Select Component (`<x-ui.select>`)

**Deskripsi**: Dropdown select field.

**Props**:
- `name` (string) - Nama field
- `label` (string) - Label field
- `options` (array) - Array opsi dengan 'value' dan 'label'
- `placeholder` (string) - Placeholder text
- `selected` (string) - Value yang dipilih
- `required` (boolean) - Field required
- `error` (string) - Pesan error

**Contoh Penggunaan**:
```blade
<x-ui.select 
    name="category" 
    label="Kategori"
    :options="[
        ['value' => 'pindah', 'label' => 'Pindah Datang'],
        ['value' => 'lahir', 'label' => 'Kelahiran'],
        ['value' => 'mati', 'label' => 'Kematian'],
    ]"
    placeholder="Pilih Kategori"
    :required="true"
/>
```

---

### 6. Badge Component (`<x-ui.badge>`)

**Deskripsi**: Badge/tag untuk status atau kategori.

**Props**:
- `variant` (string) - default, primary, success, warning, danger, info
- `size` (string) - sm, md, lg (default: "md")
- `icon` (string) - Icon Material

**Contoh Penggunaan**:
```blade
<x-ui.badge>Default</x-ui.badge>
<x-ui.badge variant="success">Aktif</x-ui.badge>
<x-ui.badge variant="warning" icon="warning">Pending</x-ui.badge>
<x-ui.badge variant="danger" size="sm">Error</x-ui.badge>
```

---

### 7. Icon Component (`<x-ui.icon>`)

**Deskripsi**: Wrapper untuk Material Icons.

**Props**:
- `name` (string) - Nama icon
- `type` (string) - default, outlined, round
- `size` (string) - sm, md, lg, xl
- `color` (string) - Class Tailwind untuk warna

**Contoh Penggunaan**:
```blade
<x-ui.icon name="home" />
<x-ui.icon name="send" type="outlined" size="lg" color="text-primary" />
<x-ui.icon name="check" type="round" size="xl" color="text-green-600" />
```

---

## 📐 Section Components

### 1. Hero Component (`<x-sections.hero>`)

**Deskripsi**: Section hero/header untuk bagian atas halaman.

**Props**:
- `title` (string) - Judul utama
- `subtitle` (string) - Subjudul
- `centered` (boolean) - Align center (default: true)
- `background` (string) - white, gradient, transparent
- `size` (string) - sm, md, lg, xl

**Slots**:
- `title` - Custom title dengan HTML
- `subtitle` - Custom subtitle
- `badge` - Badge di atas title
- `actions` - Tombol action

**Contoh Penggunaan**:
```blade
{{-- Basic --}}
<x-sections.hero 
    title="Selamat Datang"
    subtitle="Di Portal Kelurahan Digital"
/>

{{-- Full custom --}}
<x-sections.hero background="gradient" size="xl">
    <x-slot:badge>
        <x-ui.badge variant="primary">New Feature</x-ui.badge>
    </x-slot:badge>
    
    <x-slot:title>
        Welcome to <span class="text-primary">Our Portal</span>
    </x-slot:title>
    
    <x-slot:subtitle>
        Layanan digital untuk masyarakat modern
    </x-slot:subtitle>
    
    <x-slot:actions>
        <x-ui.button size="lg">Get Started</x-ui.button>
        <x-ui.button variant="outline" size="lg">Learn More</x-ui.button>
    </x-slot:actions>
</x-sections.hero>
```

---

### 2. Search Bar Component (`<x-sections.search-bar>`)

**Deskripsi**: Form pencarian dengan icon dan button.

**Props**:
- `placeholder` (string) - Placeholder text
- `action` (string) - URL action form
- `method` (string) - GET atau POST
- `name` (string) - Nama input field
- `icon` (string) - Icon Material
- `buttonText` (string) - Text button
- `size` (string) - sm, md, lg
- `shadow` (boolean) - Tambah shadow (default: true)

**Contoh Penggunaan**:
```blade
<x-sections.search-bar 
    placeholder="Cari data kependudukan..."
    action="/search"
    button-text="Cari"
    size="lg"
/>
```

---

### 3. Section Header Component (`<x-sections.section-header>`)

**Deskripsi**: Header untuk setiap section dengan judul dan garis dekoratif.

**Props**:
- `title` (string) - Judul section
- `subtitle` (string) - Subjudul
- `centered` (boolean) - Align center (default: true)
- `size` (string) - sm, md, lg

**Contoh Penggunaan**:
```blade
<x-sections.section-header 
    title="Layanan Kami"
    subtitle="Berbagai layanan untuk kemudahan Anda"
    size="lg"
/>
```

---

### 4. Stat Card Component (`<x-sections.stat-card>`)

**Deskripsi**: Card untuk menampilkan statistik/data.

**Props**:
- `title` (string) - Judul stat
- `value` (string) - Nilai/angka
- `icon` (string) - Icon Material
- `trend` (string) - Trend (+12%, -5%, etc.)
- `description` (string) - Deskripsi tambahan
- `color` (string) - primary, success, warning, danger, info

**Contoh Penggunaan**:
```blade
<x-sections.stat-card 
    title="Total Penduduk"
    value="5,432"
    icon="people"
    trend="+12%"
    description="Dari bulan lalu"
    color="primary"
/>

<x-sections.stat-card 
    title="Surat Terbit"
    value="1,234"
    icon="description"
    trend="+8%"
    color="success"
/>
```

---

### 5. Contact Info Component (`<x-sections.contact-info>`)

**Deskripsi**: Menampilkan informasi kontak dengan icon.

**Props**:
- `icon` (string) - Icon Material
- `title` (string) - Judul
- `content` (string) - Konten/info
- `link` (string) - URL jika clickable

**Contoh Penggunaan**:
```blade
<x-sections.contact-info 
    icon="place"
    title="Alamat"
    content="Jl. Merdeka No. 123, Jakarta"
/>

<x-sections.contact-info 
    icon="email"
    title="Email"
    content="info@kelurahan.go.id"
    link="mailto:info@kelurahan.go.id"
/>

<x-sections.contact-info 
    icon="call"
    title="Telepon"
    content="(021) 1234-5678"
    link="tel:02112345678"
/>
```

---

### 6. File Upload Component (`<x-sections.file-upload>`)

**Deskripsi**: Komponen untuk upload file dengan drag & drop area.

**Props**:
- `name` (string) - Nama field
- `label` (string) - Label field
- `accept` (string) - File types yang diterima
- `maxSize` (string) - Ukuran maksimal file
- `description` (string) - Deskripsi format
- `required` (boolean) - Field required
- `error` (string) - Pesan error

**Contoh Penggunaan**:
```blade
<x-sections.file-upload 
    name="ktp"
    label="Upload KTP"
    accept=".jpg,.png,.pdf"
    max-size="2MB"
    description="Format: JPG, PNG, atau PDF"
    :required="true"
/>
```

---

### 7. Divider Component (`<x-sections.divider>`)

**Deskripsi**: Garis pemisah dengan optional text.

**Props**:
- `text` (string) - Text di tengah divider

**Contoh Penggunaan**:
```blade
{{-- Simple divider --}}
<x-sections.divider />

{{-- Dengan text --}}
<x-sections.divider text="Atau" />
<x-sections.divider text="Dan" />
```

---

## 🚀 Contoh Penggunaan Lengkap

### Contoh 1: Halaman Simple dengan Hero dan Form

```blade
<!DOCTYPE html>
<html lang="id">
<x-layout.head title="Kontak Kami" />

<body class="bg-background-light dark:bg-background-dark">
    <x-layout.navbar active-route="kontak" />
    
    <x-sections.hero 
        title="Hubungi Kami"
        subtitle="Kami siap melayani Anda"
        background="gradient"
    />
    
    <main class="max-w-4xl mx-auto px-4 py-12">
        <x-ui.card padding="lg">
            <x-slot:title>Form Kontak</x-slot:title>
            <x-slot:icon>email</x-slot:icon>
            
            <form class="space-y-6">
                <x-ui.input 
                    name="name"
                    label="Nama Lengkap"
                    placeholder="Masukkan nama Anda"
                    :required="true"
                />
                
                <x-ui.input 
                    name="email"
                    type="email"
                    label="Email"
                    placeholder="email@example.com"
                    icon="email"
                    :required="true"
                />
                
                <x-ui.textarea 
                    name="message"
                    label="Pesan"
                    placeholder="Tuliskan pesan Anda..."
                    rows="5"
                    :required="true"
                />
                
                <x-ui.button type="submit" size="lg" icon="send">
                    Kirim Pesan
                </x-ui.button>
            </form>
        </x-ui.card>
    </main>
    
    <x-layout.footer />
</body>
</html>
```

### Contoh 2: Dashboard dengan Stats

```blade
<!DOCTYPE html>
<html lang="id">
<x-layout.head title="Data Kelurahan" />

<body class="bg-background-light dark:bg-background-dark">
    <x-layout.navbar active-route="data-kelurahan" />
    
    <x-sections.hero 
        title="Data Kelurahan"
        subtitle="Statistik dan informasi terkini"
        size="md"
    >
        <x-slot:actions>
            <x-sections.search-bar 
                placeholder="Cari data..."
                button-text="Cari"
            />
        </x-slot:actions>
    </x-sections.hero>
    
    <main class="max-w-7xl mx-auto px-4 py-12">
        <x-sections.section-header 
            title="Statistik Penduduk"
            subtitle="Data real-time kependudukan"
        />
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-12">
            <x-sections.stat-card 
                title="Total Penduduk"
                value="5,432"
                icon="people"
                trend="+12%"
                color="primary"
            />
            
            <x-sections.stat-card 
                title="Laki-laki"
                value="2,716"
                icon="male"
                color="info"
            />
            
            <x-sections.stat-card 
                title="Perempuan"
                value="2,716"
                icon="female"
                color="success"
            />
        </div>
    </main>
    
    <x-layout.footer />
</body>
</html>
```

---

## 💡 Tips Penggunaan

1. **Konsistensi Warna**: Gunakan prop `primary-color` di `<x-layout.head>` untuk mengatur warna utama aplikasi secara konsisten.

2. **Dark Mode**: Semua komponen sudah mendukung dark mode dengan class `dark:`. Pastikan menggunakan class `dark:bg-background-dark` di body.

3. **Responsif**: Semua komponen sudah responsif. Gunakan class Tailwind seperti `md:`, `lg:` untuk custom responsive behavior.

4. **Icons**: Gunakan nama icon dari [Material Icons](https://fonts.google.com/icons). Semua varian (default, outlined, round) tersedia.

5. **Kombinasi Komponen**: Komponen dirancang untuk dikombinasikan. Misalnya, gunakan `<x-ui.button>` di dalam `<x-ui.card>`.

6. **Custom Styling**: Semua komponen menerima attribute class tambahan melalui `{{ $attributes }}`.

---

## 📝 Catatan

- Semua komponen menggunakan Tailwind CSS dari CDN
- Material Icons sudah terintegrasi
- Dark mode support built-in
- Komponen bersifat modular dan reusable
- Tidak perlu mengubah kode view yang sudah ada, komponen ini sebagai alternatif

---

## 🔄 Update Log

- **v1.0.0** (2024): Initial release dengan 18 komponen
  - 4 Layout components
  - 7 UI components
  - 7 Section components

---

## 📧 Support

Jika ada pertanyaan atau saran, silakan hubungi tim development.
