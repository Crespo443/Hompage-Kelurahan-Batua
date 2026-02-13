# 🚀 Implementasi Komponen - Panduan Penggunaan

Panduan lengkap untuk menggunakan komponen-komponen yang telah dibuat di project Laravel Anda.

---

## 📦 Yang Telah Dibuat

### ✅ Komponen Blade (18 komponen)
- **Layout Components** (4): head, navbar, nav-link, footer
- **UI Components** (7): button, card, input, textarea, select, badge, icon
- **Section Components** (7): hero, search-bar, section-header, stat-card, contact-info, file-upload, divider

### ✅ View Examples (4 halaman refactored)
- `kontak-new.blade.php` - Halaman kontak dengan form
- `cek_data-new.blade.php` - Halaman cek data kependudukan
- `profil-new.blade.php` - Halaman profil kelurahan
- `umkm-new.blade.php` - Halaman UMKM dengan listing

---

## 🔧 Setup & Konfigurasi

### 1. Tailwind CSS Configuration

File `resources/css/app.css` sudah dikonfigurasi dengan:
```css
@import 'tailwindcss';

@theme {
    --font-sans: 'Public Sans', 'Instrument Sans', ...;
    --color-primary: #1152d4;
    --color-secondary: #0a61b8;
    --color-background-light: #f5f7f8;
    --color-background-dark: #101922;
}
```

### 2. Vite Configuration

File `vite.config.js` sudah menggunakan Tailwind v4:
```javascript
import tailwindcss from '@tailwindcss/vite';

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/css/app.css', 'resources/js/app.js'],
        }),
        tailwindcss(),
    ],
});
```

### 3. Package.json

Dependencies sudah terinstall:
- `tailwindcss`: ^4.0.0
- `@tailwindcss/vite`: ^4.0.0
- `vite`: ^7.0.7

---

## 🎯 Cara Menggunakan

### Opsi 1: Gunakan Vite Assets (Recommended)

Jika ingin menggunakan Tailwind dengan build system:

1. **Build untuk Development:**
   ```bash
   npm run dev
   ```

2. **Build untuk Production:**
   ```bash
   npm run build
   ```

3. **Gunakan di Blade:**
   ```blade
   <!DOCTYPE html>
   <html>
   <head>
       @vite(['resources/css/app.css', 'resources/js/app.js'])
   </head>
   <body>
       {{-- Your content --}}
   </body>
   </html>
   ```

### Opsi 2: Gunakan CDN (Seperti sekarang)

Komponen sudah dikonfigurasi untuk menggunakan Tailwind CDN:

```blade
<x-layout.head title="My Page" primary-color="#1152d4" />
```

Komponen `head.blade.php` otomatis load:
- Tailwind CSS CDN
- Google Fonts (Public Sans)
- Material Icons
- Custom Tailwind Config

---

## 📝 Contoh Implementasi

### 1. Halaman Kontak (kontak-new.blade.php)

**Fitur yang digunakan:**
- ✅ Layout: head, navbar, footer
- ✅ Sections: hero, contact-info
- ✅ UI: card, input, textarea, select, button, icon

**Cara pakai:**
```blade
<x-layout.head title="Kontak" />
<body>
    <x-layout.navbar active-route="kontak" />
    
    <x-sections.hero>
        <x-slot:title>Hubungi Kami</x-slot:title>
    </x-sections.hero>
    
    <main>
        <x-sections.contact-info 
            icon="place"
            title="Alamat"
            content="Jl. Merdeka No. 123"
        />
        
        <x-ui.card>
            <x-ui.input name="name" label="Nama" />
            <x-ui.button type="submit">Kirim</x-ui.button>
        </x-ui.card>
    </main>
    
    <x-layout.footer />
</body>
```

### 2. Halaman UMKM (umkm-new.blade.php)

**Fitur yang digunakan:**
- ✅ Stat cards untuk statistik
- ✅ Badge untuk kategori
- ✅ Card grid untuk listing UMKM
- ✅ Search bar dengan filter

**Highlights:**
```blade
{{-- Statistics --}}
<x-sections.stat-card 
    title="Total UMKM"
    value="234"
    icon="store"
    trend="+12%"
    color="primary"
/>

{{-- UMKM Card --}}
<x-ui.card variant="bordered">
    <x-ui.badge variant="warning">Kuliner</x-ui.badge>
    <h3>Warung Makan</h3>
    <x-slot:footer>
        <x-ui.button>Hubungi</x-ui.button>
    </x-slot:footer>
</x-ui.card>
```

### 3. Halaman Cek Data (cek_data-new.blade.php)

**Fitur yang digunakan:**
- ✅ Form dengan file upload
- ✅ Divider dengan text
- ✅ Info cards

**Highlights:**
```blade
{{-- Search Form --}}
<x-ui.input 
    name="nik"
    label="NIK"
    icon="badge"
    :required="true"
/>

<x-sections.divider text="Atau" />

{{-- Upload Form --}}
<x-sections.file-upload 
    name="document"
    label="Upload KTP"
    accept=".jpg,.png,.pdf"
/>
```

### 4. Halaman Profil (profil-new.blade.php)

**Fitur yang digunakan:**
- ✅ Statistics dengan berbagai colors
- ✅ Visi & Misi cards
- ✅ Struktur organisasi dengan badges
- ✅ Service cards

---

## 🔄 Migrasi dari View Lama ke Baru

### Step-by-step:

1. **Backup file lama:**
   ```bash
   # Optional: rename old files
   mv kontak.blade.php kontak-old.blade.php
   ```

2. **Copy file baru:**
   ```bash
   # Rename new files
   mv kontak-new.blade.php kontak.blade.php
   ```

3. **Update routes jika perlu:**
   ```php
   // routes/web.php
   Route::get('/kontak', function () {
       return view('kontak'); // Will use kontak.blade.php
   });
   ```

4. **Test di browser:**
   - Cek responsive design
   - Test dark mode (jika ada toggle)
   - Test form submission

---

## 🎨 Customization

### Mengubah Warna Primary

Di setiap view, ubah prop `primary-color`:

```blade
<x-layout.head 
    title="My Page" 
    primary-color="#ff6b6b"  {{-- Red --}}
/>
```

### Mengubah Font

```blade
<x-layout.head 
    title="My Page" 
    font-family="Inter"  {{-- Change to Inter --}}
/>
```

### Menambah Custom CSS/JS

```blade
<x-layout.head title="My Page">
    <style>
        .my-custom-class {
            /* custom styles */
        }
    </style>
    
    <script>
        // custom JavaScript
    </script>
</x-layout.head>
```

---

## 🚀 Build & Deploy

### Development

```bash
# Terminal 1: Run Vite dev server
npm run dev

# Terminal 2: Run Laravel server
php artisan serve
```

### Production

```bash
# 1. Build assets
npm run build

# 2. Clear cache
php artisan config:clear
php artisan view:clear
php artisan route:clear

# 3. Optimize
php artisan config:cache
php artisan view:cache
php artisan route:cache

# 4. Deploy to server
```

---

## 📂 File Structure

```
resources/
├── css/
│   └── app.css (Tailwind config)
├── js/
│   └── app.js
└── views/
    ├── components/
    │   ├── layout/
    │   │   ├── head.blade.php
    │   │   ├── navbar.blade.php
    │   │   ├── nav-link.blade.php
    │   │   └── footer.blade.php
    │   ├── ui/
    │   │   ├── button.blade.php
    │   │   ├── card.blade.php
    │   │   ├── input.blade.php
    │   │   ├── textarea.blade.php
    │   │   ├── select.blade.php
    │   │   ├── badge.blade.php
    │   │   └── icon.blade.php
    │   ├── sections/
    │   │   ├── hero.blade.php
    │   │   ├── search-bar.blade.php
    │   │   ├── section-header.blade.php
    │   │   ├── stat-card.blade.php
    │   │   ├── contact-info.blade.php
    │   │   ├── file-upload.blade.php
    │   │   └── divider.blade.php
    │   ├── README.md
    │   ├── QUICK-REFERENCE.md
    │   └── TEMPLATE-EXAMPLE.blade.php
    │
    ├── kontak-new.blade.php (Example)
    ├── cek_data-new.blade.php (Example)
    ├── profil-new.blade.php (Example)
    └── umkm-new.blade.php (Example)
```

---

## 🎯 Best Practices

### 1. Konsistensi
- Gunakan komponen yang sama di seluruh aplikasi
- Gunakan warna primary yang sama
- Gunakan ukuran spacing yang konsisten

### 2. Accessibility
- Selalu isi `label` di form inputs
- Gunakan `aria-label` untuk icon buttons
- Pastikan contrast ratio cukup untuk dark mode

### 3. Performance
- Gunakan Vite untuk production (minify assets)
- Lazy load images di card listings
- Gunakan pagination untuk data banyak

### 4. Responsive
- Test di berbagai ukuran screen
- Gunakan grid responsive (grid-cols-1 md:grid-cols-3)
- Hide navigation items di mobile jika perlu

---

## ⚠️ Troubleshooting

### Issue: Komponen tidak ditemukan
**Solution:** Pastikan file ada di `resources/views/components/`

### Issue: Styling tidak muncul
**Solution:** 
1. Clear cache: `php artisan view:clear`
2. Refresh browser dengan Ctrl+Shift+R
3. Check Tailwind CDN loaded

### Issue: Icon tidak tampil
**Solution:** Pastikan Material Icons fonts loaded di `<x-layout.head>`

### Issue: Dark mode tidak berfungsi
**Solution:** Tambah class `dark` di `<html>` tag atau buat toggle JavaScript

---

## 📚 Resources

- [Tailwind CSS v4 Docs](https://tailwindcss.com/docs)
- [Laravel Blade Components](https://laravel.com/docs/blade#components)
- [Material Icons](https://fonts.google.com/icons)
- [Component README](./components/README.md)
- [Quick Reference](./components/QUICK-REFERENCE.md)

---

## 🎓 Next Steps

1. **Test semua view baru:**
   - Kontak: `/kontak` → rename file dari `-new` ke original
   - Cek Data: `/cek-data`
   - Profil: `/profil`
   - UMKM: `/umkm`

2. **Refactor view lainnya:**
   - data_kelurahan.blade.php
   - parawisata.blade.php
   - publikasi.blade.php
   - pengaduan.blade.php
   - surat_online.blade.php

3. **Tambah fitur:**
   - Dark mode toggle
   - Loading states
   - Toast notifications
   - Modal dialogs

4. **Optimize:**
   - Build dengan Vite production
   - Minify assets
   - Add caching headers
   - Image optimization

---

**Version:** 1.0.0  
**Created:** February 2026  
**Status:** ✅ Ready to Use
