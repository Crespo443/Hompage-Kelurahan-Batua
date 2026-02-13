# 📋 Quick Reference - Komponen Blade

Referensi cepat untuk semua komponen yang tersedia.

---

## 🎨 Layout Components

### Head
```blade
<x-layout.head title="Page Title" primary-color="#1152d4" />
```

### Navbar
```blade
<x-layout.navbar active-route="home" />
```

### Footer
```blade
<x-layout.footer />
```

---

## 🎯 UI Components

### Button
```blade
<x-ui.button>Text</x-ui.button>
<x-ui.button variant="primary|secondary|outline|ghost">Text</x-ui.button>
<x-ui.button size="sm|md|lg">Text</x-ui.button>
<x-ui.button icon="send">Text</x-ui.button>
<x-ui.button :loading="true">Text</x-ui.button>
```

### Card
```blade
<x-ui.card>Content</x-ui.card>
<x-ui.card variant="default|bordered|elevated">Content</x-ui.card>
<x-ui.card padding="sm|md|lg">
    <x-slot:icon>icon_name</x-slot:icon>
    <x-slot:title>Title</x-slot:title>
    Content
    <x-slot:footer>Footer</x-slot:footer>
</x-ui.card>
```

### Input
```blade
<x-ui.input name="field" label="Label" placeholder="Text" />
<x-ui.input type="email|tel|password" :required="true" />
<x-ui.input icon="email" error="Error message" />
```

### Textarea
```blade
<x-ui.textarea name="field" label="Label" rows="5" />
<x-ui.textarea :required="true" error="Error message" />
```

### Select
```blade
<x-ui.select 
    name="field" 
    label="Label"
    :options="[
        ['value' => '1', 'label' => 'Option 1'],
        ['value' => '2', 'label' => 'Option 2'],
    ]"
/>
```

### Badge
```blade
<x-ui.badge>Default</x-ui.badge>
<x-ui.badge variant="primary|success|warning|danger|info">Text</x-ui.badge>
<x-ui.badge size="sm|md|lg">Text</x-ui.badge>
<x-ui.badge icon="check">Text</x-ui.badge>
```

### Icon
```blade
<x-ui.icon name="home" />
<x-ui.icon name="send" type="outlined|round" />
<x-ui.icon name="star" size="sm|md|lg|xl" color="text-primary" />
```

---

## 📐 Section Components

### Hero
```blade
<x-sections.hero 
    title="Title"
    subtitle="Subtitle"
    background="white|gradient|transparent"
    size="sm|md|lg|xl"
/>

{{-- Or with slots --}}
<x-sections.hero>
    <x-slot:title>Custom Title</x-slot:title>
    <x-slot:subtitle>Custom Subtitle</x-slot:subtitle>
    <x-slot:badge><x-ui.badge>New</x-ui.badge></x-slot:badge>
    <x-slot:actions><x-ui.button>CTA</x-ui.button></x-slot:actions>
</x-sections.hero>
```

### Search Bar
```blade
<x-sections.search-bar 
    placeholder="Search..."
    action="/search"
    button-text="Search"
    size="sm|md|lg"
/>
```

### Section Header
```blade
<x-sections.section-header 
    title="Section Title"
    subtitle="Description"
    size="sm|md|lg"
/>
```

### Stat Card
```blade
<x-sections.stat-card 
    title="Total Users"
    value="5,432"
    icon="people"
    trend="+12%"
    description="From last month"
    color="primary|success|warning|danger|info"
/>
```

### Contact Info
```blade
<x-sections.contact-info 
    icon="place"
    title="Address"
    content="123 Main St"
    link="https://maps.google.com"
/>
```

### File Upload
```blade
<x-sections.file-upload 
    name="file"
    label="Upload File"
    accept=".jpg,.png,.pdf"
    max-size="2MB"
    :required="true"
/>
```

### Divider
```blade
<x-sections.divider />
<x-sections.divider text="Or" />
```

---

## 🎨 Color Variants

**Buttons & Badges:**
- `primary` (blue)
- `secondary` (gray)
- `success` (green)
- `warning` (yellow)
- `danger` (red)
- `info` (blue)
- `outline` (border only)
- `ghost` (transparent)

---

## 📏 Size Options

**Buttons, Badges, Icons:**
- `sm` (small)
- `md` (medium - default)
- `lg` (large)
- `xl` (extra large - icons only)

**Hero, Section Header:**
- `sm`, `md`, `lg`, `xl`

**Card Padding:**
- `sm`, `md`, `lg`

---

## 🎨 Common Props

### All Components
```blade
{{ $attributes }}  // Accepts any HTML attributes
class="custom-class"  // Can add custom classes
id="my-id"  // Can add IDs
data-*=""  // Can add data attributes
```

### Form Components
```blade
:required="true"  // Make field required
error="Error message"  // Show error message
value="Default value"  // Set default value
```

---

## 🚀 Common Patterns

### Full Page Layout
```blade
<x-layout.head title="Page Title" />
<body class="bg-background-light dark:bg-background-dark">
    <x-layout.navbar active-route="home" />
    <main><!-- Content --></main>
    <x-layout.footer />
</body>
```

### Form with Validation
```blade
<form class="space-y-6">
    <x-ui.input 
        name="name" 
        label="Name" 
        :required="true"
        error="{{ $errors->first('name') }}"
        value="{{ old('name') }}"
    />
    <x-ui.button type="submit">Submit</x-ui.button>
</form>
```

### Grid Layout
```blade
<div class="grid grid-cols-1 md:grid-cols-3 gap-6">
    <x-sections.stat-card title="Stat 1" value="100" />
    <x-sections.stat-card title="Stat 2" value="200" />
    <x-sections.stat-card title="Stat 3" value="300" />
</div>
```

### Card with Content
```blade
<x-ui.card variant="bordered" padding="lg">
    <x-slot:icon>description</x-slot:icon>
    <x-slot:title>Card Title</x-slot:title>
    
    <p>Card content here</p>
    
    <x-slot:footer>
        <x-ui.button>Action</x-ui.button>
    </x-slot:footer>
</x-ui.card>
```

---

## 🎨 Tailwind Classes

### Common Classes Used
```
Colors: text-primary, bg-primary, border-primary
Dark Mode: dark:bg-slate-900, dark:text-white
Spacing: p-4, px-6, py-8, m-4, mx-auto
Flex: flex, flex-col, items-center, justify-between, gap-4
Grid: grid, grid-cols-3, gap-6
Text: text-lg, font-bold, leading-tight
Rounded: rounded-lg, rounded-xl, rounded-full
Shadow: shadow-sm, shadow-lg, shadow-xl
Transitions: transition-all, duration-200, hover:scale-110
```

### Responsive Breakpoints
```
sm: (min-width: 640px)
md: (min-width: 768px)
lg: (min-width: 1024px)
xl: (min-width: 1280px)
```

---

## 📦 Icons Library

Material Icons adalah library icon yang digunakan. Beberapa icon populer:

```
Navigation: home, menu, arrow_back, arrow_forward
User: person, people, account_circle, badge
Action: search, send, delete, edit, save, close
Content: description, folder, attachment, image
Communication: email, phone, chat, notifications
Status: check_circle, error, warning, info
Place: place, map, location_on
```

Lihat semua icon di: https://fonts.google.com/icons

---

## 💡 Best Practices

1. **Gunakan slot untuk konten kompleks:**
   ```blade
   <x-ui.card>
       <x-slot:title>Title with <span class="text-primary">HTML</span></x-slot:title>
   </x-ui.card>
   ```

2. **Kombinasikan komponen:**
   ```blade
   <x-sections.hero>
       <x-slot:actions>
           <x-sections.search-bar />
       </x-slot:actions>
   </x-sections.hero>
   ```

3. **Gunakan prop untuk opsi sederhana:**
   ```blade
   <x-ui.button variant="primary" size="lg" icon="send">
   ```

4. **Tambahkan custom classes saat diperlukan:**
   ```blade
   <x-ui.button class="w-full mb-4">
   ```

5. **Manfaatkan dark mode:**
   ```blade
   <body class="bg-background-light dark:bg-background-dark">
   ```

---

## 🔍 Troubleshooting

**Komponen tidak muncul?**
- Pastikan file ada di `resources/views/components/`
- Laravel otomatis mengenali struktur folder

**Styling tidak sesuai?**
- Pastikan Tailwind CDN sudah di-load di `<x-layout.head>`
- Refresh cache browser (Ctrl + Shift + R)

**Icon tidak tampil?**
- Pastikan Material Icons fonts sudah di-load
- Gunakan nama icon yang valid dari Material Icons

**Dark mode tidak berfungsi?**
- Tambahkan class `dark` di tag `<html>` untuk enable dark mode
- Gunakan JavaScript untuk toggle: `document.documentElement.classList.toggle('dark')`

---

## 📚 Resources

- [Tailwind CSS Docs](https://tailwindcss.com/docs)
- [Material Icons](https://fonts.google.com/icons)
- [Laravel Blade Components](https://laravel.com/docs/blade#components)

---

**Version:** 1.0.0  
**Last Updated:** 2024
