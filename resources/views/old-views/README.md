# Old Views - Backup

📦 **Folder ini berisi backup dari view file Laravel yang lama**

## Isi Folder

File-file berikut adalah versi original sebelum refactoring dengan component system:

1. `cek_data.blade.php` - Halaman cek data penduduk
2. `data_kelurahan.blade.php` - Halaman data kelurahan
3. `kontak.blade.php` - Halaman kontak
4. `parawisata.blade.php` - Halaman pariwisata
5. `pengaduan.blade.php` - Halaman pengaduan
6. `profil.blade.php` - Halaman profil kelurahan
7. `publikasi.blade.php` - Halaman publikasi
8. `surat_online.blade.php` - Halaman surat online
9. `umkm.blade.php` - Halaman UMKM

**Total:** 9 file, 3,323 baris kode

## Status Refactoring

### ✅ Sudah Direfactor (4 file)
- `kontak.blade.php` → Aktif di parent folder, menggunakan 10 components
- `cek_data.blade.php` → Aktif di parent folder, menggunakan 12 components  
- `profil.blade.php` → Aktif di parent folder, menggunakan 11 components
- `umkm.blade.php` → Aktif di parent folder, menggunakan 13 components

### ⏳ Belum Direfactor (5 file)
- `data_kelurahan.blade.php`
- `parawisata.blade.php`
- `publikasi.blade.php`
- `pengaduan.blade.php`
- `surat_online.blade.php`

## Cara Restore

Jika ingin kembali ke versi lama:

```bash
# Pindah ke folder views
cd resources/views

# Copy file yang diinginkan
cp old-views/kontak.blade.php kontak.blade.php
```

Atau restore semua:

```bash
cp old-views/*.blade.php .
```

## Keuntungan Component System

File refactored menggunakan component system memiliki:
- **47% Code Reduction** rata-rata
- **Reusable Components** - DRY principle
- **Easier Maintenance** - Update sekali, apply ke semua
- **Consistent Design** - Uniform UI/UX
- **Better Organization** - Separation of concerns

## Komponen Yang Digunakan

### Layout Components
- `x-layout.head` - Head section dengan Tailwind & fonts
- `x-layout.navbar` - Navigation bar
- `x-layout.footer` - Footer site

### UI Components  
- `x-ui.button` - Tombol dengan variants
- `x-ui.card` - Container card
- `x-ui.input` - Input field
- `x-ui.textarea` - Textarea field
- `x-ui.select` - Select dropdown
- `x-ui.badge` - Status badge
- `x-ui.icon` - Material icons wrapper

### Section Components
- `x-sections.hero` - Hero section
- `x-sections.search-bar` - Search form
- `x-sections.section-header` - Section titles
- `x-sections.stat-card` - Statistics cards
- `x-sections.contact-info` - Contact info cards
- `x-sections.file-upload` - File upload area
- `x-sections.divider` - Horizontal dividers

## Dokumentasi

Dokumentasi lengkap tersedia di:
- `../components/README.md` - Component documentation
- `../components/QUICK-REFERENCE.md` - Quick reference guide
- `../components/TEMPLATE-EXAMPLE.blade.php` - Template example
- `../../IMPLEMENTATION-GUIDE.md` - Implementation guide
- `../../BEFORE-AFTER-COMPARISON.md` - Before/after comparison
- `../../PROJECT-SUMMARY.md` - Project summary

---

**Tanggal Backup:** 2024
**Versi Laravel:** 11.x
**Catatan:** File-file ini disimpan untuk referensi dan restore jika diperlukan
