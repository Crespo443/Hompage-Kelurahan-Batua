{{--
    Footer Component

    Usage:
    <x-layout.footer />

    With custom content:
    <x-layout.footer>
        <x-slot:description>Custom description</x-slot:description>
    </x-layout.footer>
--}}

@props([
    'address' => 'Jl. Merdeka No. 123, Pusat Kota',
    'phone' => '(021) 1234-5678',
    'email' => 'info@kelurahan-digital.go.id',
    'year' => '2024',
])

<footer class="bg-white dark:bg-slate-950 border-t border-slate-200 dark:border-slate-900 py-12 mt-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid md:grid-cols-3 gap-12">
            {{-- Brand Section --}}
            <div>
                <div class="flex items-center gap-3 mb-6">
                    <div class="w-8 h-8 bg-primary rounded flex items-center justify-center">
                        <span class="material-icons text-white text-sm">account_balance</span>
                    </div>
                    <h4 class="font-bold text-lg text-primary">Kelurahan Digital</h4>
                </div>
                @isset($description)
                    {{ $description }}
                @else
                    <p class="text-slate-500 text-sm leading-relaxed">
                        Memberikan kemudahan akses informasi dan layanan publik bagi seluruh warga demi terwujudnya
                        masyarakat yang sejahtera.
                    </p>
                @endisset
            </div>

            {{-- Contact Information --}}
            <div>
                <h5 class="font-bold mb-6">Hubungi Kami</h5>
                <ul class="space-y-4 text-sm text-slate-500">
                    <li class="flex items-start gap-3">
                        <span class="material-icons text-primary text-sm mt-0.5">place</span>
                        <span>{{ $address }}</span>
                    </li>
                    <li class="flex items-center gap-3">
                        <span class="material-icons text-primary text-sm">call</span>
                        <span>{{ $phone }}</span>
                    </li>
                    <li class="flex items-center gap-3">
                        <span class="material-icons text-primary text-sm">email</span>
                        <span>{{ $email }}</span>
                    </li>
                </ul>
            </div>

            {{-- Social Media --}}
            <div>
                <h5 class="font-bold mb-6">Media Sosial</h5>
                <div class="flex gap-4">
                    <a class="w-10 h-10 rounded-full bg-slate-100 dark:bg-slate-900 flex items-center justify-center text-slate-600 hover:bg-primary hover:text-white transition-all"
                       href="#" aria-label="Facebook">
                        <span class="material-icons text-sm">facebook</span>
                    </a>
                    <a class="w-10 h-10 rounded-full bg-slate-100 dark:bg-slate-900 flex items-center justify-center text-slate-600 hover:bg-primary hover:text-white transition-all"
                       href="#" aria-label="Website">
                        <span class="material-icons text-sm">language</span>
                    </a>
                    <a class="w-10 h-10 rounded-full bg-slate-100 dark:bg-slate-900 flex items-center justify-center text-slate-600 hover:bg-primary hover:text-white transition-all"
                       href="#" aria-label="Instagram">
                        <span class="material-icons text-sm">camera_alt</span>
                    </a>
                </div>
            </div>
        </div>

        {{-- Copyright --}}
        <div class="border-t border-slate-100 dark:border-slate-900 mt-12 pt-8 text-center text-slate-400 text-xs">
            © {{ $year }} Kelurahan Digital. Hak Cipta Dilindungi Undang-Undang.
        </div>
    </div>
</footer>
