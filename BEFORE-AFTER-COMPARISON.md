# 🔄 Before & After Comparison

Perbandingan kode sebelum dan sesudah menggunakan komponen.

---

## 📊 Perbandingan Ukuran & Kompleksitas

### Statistik

| Metric | Before (Old) | After (New) | Improvement |
|--------|-------------|-------------|-------------|
| Lines of Code | ~300-450 | ~150-250 | ⬇️ 40-50% |
| Duplicated Code | High | Low | ✅ Reusable |
| Maintainability | Hard | Easy | ✅ Component-based |
| Consistency | Low | High | ✅ Standardized |
| Dark Mode Support | Manual | Built-in | ✅ Automatic |

---

## 💡 Contoh 1: Form Input

### BEFORE (Old Code)
```blade
<div class="space-y-2">
    <label class="text-sm font-semibold text-slate-700 dark:text-slate-300">
        Nama Lengkap
    </label>
    <input
        class="w-full p-3 rounded-lg border border-slate-200 dark:border-slate-800 dark:bg-slate-800 focus:border-primary focus:ring-1 focus:ring-primary transition-all"
        placeholder="Masukkan nama lengkap Anda"
        type="text"
        name="name"
    />
</div>
```

### AFTER (New Code)
```blade
<x-ui.input 
    name="name"
    label="Nama Lengkap"
    placeholder="Masukkan nama lengkap Anda"
    :required="true"
/>
```

**Benefits:**
- ✅ 15 lines → 5 lines (67% reduction)
- ✅ Konsisten di seluruh aplikasi
- ✅ Built-in validation & error handling
- ✅ Optional icon support
- ✅ Dark mode automatic

---

## 💡 Contoh 2: Hero Section

### BEFORE
```blade
<header class="bg-white dark:bg-background-dark py-12 md:py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h2 class="text-4xl md:text-5xl font-extrabold text-slate-900 dark:text-white mb-4">
            Hubungi <span class="text-primary">Kami</span>
        </h2>
        <div class="w-24 h-1.5 bg-primary mx-auto rounded-full mb-6"></div>
        <p class="max-w-2xl mx-auto text-slate-600 dark:text-slate-400 text-lg">
            Punya pertanyaan atau ingin memberikan saran untuk kemajuan Kelurahan kita?
        </p>
    </div>
</header>
```

### AFTER
```blade
<x-sections.hero size="lg">
    <x-slot:title>
        Hubungi <span class="text-primary">Kami</span>
    </x-slot:title>
    
    <x-slot:subtitle>
        Punya pertanyaan atau ingin memberikan saran untuk kemajuan Kelurahan kita?
    </x-slot:subtitle>
</x-sections.hero>
```

**Benefits:**
- ✅ 12 lines → 8 lines (33% reduction)
- ✅ Flexible size options (sm, md, lg, xl)
- ✅ Optional badge & action buttons
- ✅ Background variants (white, gradient, transparent)
- ✅ Automatic responsive

---

## 💡 Contoh 3: Contact Information

### BEFORE
```blade
<div class="flex items-start gap-4 group">
    <div class="w-12 h-12 rounded-lg bg-primary/10 flex items-center justify-center flex-shrink-0">
        <span class="material-icons text-primary">place</span>
    </div>
    <div class="flex-1">
        <h4 class="font-semibold text-slate-900 dark:text-white mb-1">Alamat</h4>
        <p class="text-slate-600 dark:text-slate-400">Jl. Merdeka No. 123, Pusat Kota</p>
    </div>
</div>
```

### AFTER
```blade
<x-sections.contact-info 
    icon="place"
    title="Alamat"
    content="Jl. Merdeka No. 123, Pusat Kota"
/>
```

**Benefits:**
- ✅ 11 lines → 4 lines (64% reduction)
- ✅ Optional link parameter for clickable content
- ✅ Consistent hover effects
- ✅ Icon color automatic

---

## 💡 Contoh 4: Card dengan Form

### BEFORE
```blade
<div class="bg-white dark:bg-slate-900 p-8 rounded-xl shadow-sm border border-primary/10">
    <div class="flex items-center gap-3 mb-8">
        <span class="material-icons-outlined text-primary">send</span>
        <div>
            <h2 class="text-2xl font-bold text-slate-800 dark:text-white">Kirim Pesan</h2>
            <p class="text-slate-500 dark:text-slate-400 text-sm mt-1">
                Silakan isi formulir di bawah ini
            </p>
        </div>
    </div>
    
    <form>
        <!-- Form content -->
    </form>
    
    <div class="mt-6 pt-6 border-t border-slate-100 dark:border-slate-800">
        <button type="submit" class="bg-primary text-white px-8 py-4 rounded-lg">
            Kirim
        </button>
    </div>
</div>
```

### AFTER
```blade
<x-ui.card variant="bordered" padding="lg">
    <x-slot:icon>send</x-slot:icon>
    <x-slot:title>Kirim Pesan</x-slot:title>
    
    <p class="text-slate-600 dark:text-slate-400 mb-8">
        Silakan isi formulir di bawah ini
    </p>
    
    <form>
        <!-- Form content -->
    </form>
    
    <x-slot:footer>
        <x-ui.button type="submit">Kirim</x-ui.button>
    </x-slot:footer>
</x-ui.card>
```

**Benefits:**
- ✅ 20 lines → 15 lines (25% reduction)
- ✅ Variants: default, bordered, elevated
- ✅ Flexible padding sizes
- ✅ Optional header icon & title
- ✅ Optional footer slot

---

## 💡 Contoh 5: Statistics Card

### BEFORE
```blade
<div class="bg-white dark:bg-slate-900 p-6 rounded-xl shadow-sm border border-slate-200">
    <div class="flex items-start justify-between">
        <div class="flex-1">
            <p class="text-sm font-medium text-slate-500 mb-2">Total Penduduk</p>
            <p class="text-3xl font-bold text-slate-900 dark:text-white mb-1">5,432</p>
            <p class="text-xs text-slate-500">Dari bulan lalu</p>
            <div class="mt-2 inline-flex items-center gap-1 text-sm font-semibold text-green-600">
                <span class="material-icons text-sm">trending_up</span>
                +12%
            </div>
        </div>
        <div class="w-12 h-12 rounded-lg bg-primary/10 flex items-center justify-center">
            <span class="material-icons text-primary">people</span>
        </div>
    </div>
</div>
```

### AFTER
```blade
<x-sections.stat-card 
    title="Total Penduduk"
    value="5,432"
    icon="people"
    trend="+12%"
    description="Dari bulan lalu"
    color="primary"
/>
```

**Benefits:**
- ✅ 18 lines → 7 lines (61% reduction)
- ✅ Automatic trend direction (up/down)
- ✅ Color variants (primary, success, warning, danger, info)
- ✅ Hover effects built-in
- ✅ Optional description

---

## 💡 Contoh 6: File Upload

### BEFORE
```blade
<div class="space-y-2">
    <label class="text-sm font-semibold text-slate-700">Upload KTP / KK</label>
    <div class="border-2 border-dashed border-slate-200 rounded-xl p-8 flex flex-col items-center">
        <div class="bg-white p-3 rounded-full shadow-sm mb-4">
            <span class="material-icons-outlined text-primary text-3xl">upload_file</span>
        </div>
        <p class="text-slate-600 font-medium">Klik untuk telusuri berkas</p>
        <p class="text-slate-400 text-xs mt-2 text-center">
            Format: JPG, PNG, atau PDF (Maksimal 2MB)
        </p>
        <input class="hidden" type="file" />
    </div>
</div>
```

### AFTER
```blade
<x-sections.file-upload 
    name="document"
    label="Upload KTP / KK"
    accept=".jpg,.png,.pdf"
    max-size="2MB"
    description="Format: JPG, PNG, atau PDF"
    :required="true"
/>
```

**Benefits:**
- ✅ 13 lines → 7 lines (46% reduction)
- ✅ Hover effects untuk UX
- ✅ Error state handling
- ✅ File type validation
- ✅ Accessible label

---

## 💡 Contoh 7: Navigation Bar

### BEFORE
```blade
<nav class="sticky top-0 z-50 bg-white/80 backdrop-blur-md border-b border-primary/10">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16 items-center">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-primary rounded-lg flex items-center justify-center">
                    <span class="material-icons text-white">account_balance</span>
                </div>
                <div>
                    <h1 class="font-bold text-lg text-primary">Kelurahan Digital</h1>
                    <p class="text-xs text-slate-500">Pemerintahan Kota Modern</p>
                </div>
            </div>
            <div class="hidden md:flex space-x-8">
                <a class="text-sm font-medium hover:text-primary" href="/">Profil</a>
                <a class="text-sm font-medium hover:text-primary" href="/data-kelurahan">Data Kelurahan</a>
                <!-- ...more links -->
            </div>
        </div>
    </div>
</nav>
```

### AFTER
```blade
<x-layout.navbar active-route="home" />
```

**Benefits:**
- ✅ 20 lines → 1 line (95% reduction!)
- ✅ Automatic active state styling
- ✅ Consistent across all pages
- ✅ Easy to modify globally
- ✅ Responsive mobile menu ready

---

## 💡 Contoh 8: Button with Icon

### BEFORE
```blade
<button class="bg-primary hover:bg-primary/90 text-white font-semibold px-8 py-4 rounded-lg transition-all flex items-center justify-center gap-2 shadow-lg">
    <span class="material-icons-outlined text-sm">send</span>
    Kirim Pesan
</button>
```

### AFTER
```blade
<x-ui.button icon="send" size="lg">
    Kirim Pesan
</x-ui.button>
```

**Benefits:**
- ✅ 3 lines → 3 lines (cleaner, more maintainable)
- ✅ Variants: primary, secondary, outline, ghost
- ✅ Sizes: sm, md, lg
- ✅ Icon position: left, right
- ✅ Loading state built-in

---

## 💡 Contoh 9: Head Section

### BEFORE
```blade
<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>Kontak & Saran - Kelurahan Resmi</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Public+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons+Outlined" rel="stylesheet" />
    <script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        "primary": "#0a61b8",
                        // ...more config
                    }
                }
            }
        }
    </script>
    <style>
        body {
            font-family: 'Public Sans', sans-serif;
        }
    </style>
</head>
```

### AFTER
```blade
<x-layout.head 
    title="Kontak & Saran - Kelurahan Resmi" 
    primary-color="#0a61b8"
    font-family="Public Sans"
/>
```

**Benefits:**
- ✅ 27 lines → 4 lines (85% reduction!)
- ✅ Consistent config across pages
- ✅ Easy to change primary color
- ✅ Easy to change fonts
- ✅ All dependencies loaded once

---

## 📈 Summary: Key Improvements

### 1. **Code Reduction**
- Average 40-60% less code per view
- Some sections reduced by up to 95%
- Easier to read and understand

### 2. **Consistency**
- Same components = same styling everywhere
- Update once, affects all pages
- No more copy-paste errors

### 3. **Maintainability**
- Change component once, update all usages
- Clear separation of concerns
- Easy to debug issues

### 4. **Reusability**
- Write once, use everywhere
- Combine components for complex UIs
- Extend with slots for flexibility

### 5. **Features**
- Built-in dark mode support
- Built-in responsive design
- Built-in accessibility features
- Built-in validation & error states

### 6. **Developer Experience**
- Less typing = faster development
- IntelliSense support in IDEs
- Clear prop names
- Self-documenting code

---

## 🚀 Real Project Impact

### Before Refactoring
```
kontak.blade.php: 319 lines
cek_data.blade.php: 266 lines
profil.blade.php: 365 lines
umkm.blade.php: 466 lines
TOTAL: 1,416 lines
```

### After Refactoring
```
kontak-new.blade.php: ~170 lines
cek_data-new.blade.php: ~180 lines
profil-new.blade.php: ~220 lines
umkm-new.blade.php: ~260 lines
TOTAL: 830 lines

+ 18 reusable components
```

### Result
- ⬇️ **41% less code** to maintain
- ✅ **18 reusable components** for future pages
- ✅ **Consistent design** across all pages
- ✅ **Faster development** for new features

---

## 💪 Next Level: Create More Components

You can create more specialized components:

```blade
{{-- Chat Widget --}}
<x-widgets.chat />

{{-- Notification Bell --}}
<x-widgets.notifications />

{{-- Data Table --}}
<x-tables.data-table :columns="$cols" :data="$rows" />

{{-- Modal Dialog --}}
<x-modals.confirm title="Delete?" />

{{-- Toast Notification --}}
<x-alerts.toast message="Success!" type="success" />
```

---

**Conclusion:** Komponen membuat kode lebih **clean**, **maintainable**, dan **scalable**! 🎉
