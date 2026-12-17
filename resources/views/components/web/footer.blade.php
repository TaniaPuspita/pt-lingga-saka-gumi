{{-- Props: data perusahaan sebagai sumber cadangan. --}}
@props(['company'])

@php
    $footerContent = app(\App\Services\FooterContentService::class)->getForPublic();
    $contactContent = app(\App\Services\ContactPageContentService::class)->getForPublic();

    $companyName = $contactContent->location_company_name ?: $company['name'];
    $phone = $contactContent->contact_phone ?: $company['phone'];
    $email = $contactContent->contact_email ?: $company['email'];
    $address = $contactContent->contact_address ?: $company['address'];
    $whatsapp = $contactContent->contact_whatsapp ?: $company['whatsapp'];
@endphp

<footer {{ $attributes->merge([
    'id' => 'kontak',
    'class' => 'scroll-mt-6 bg-brand-dark text-white',
]) }}>
    <div class="mx-auto grid max-w-7xl grid-cols-1 gap-x-8 gap-y-8 px-5 py-10 sm:grid-cols-2 sm:px-8 lg:grid-cols-12">
        <div class="lg:col-span-3">
            <a
                href="{{ route('home') }}#beranda"
                class="inline-flex items-center gap-3 rounded-md font-bold focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white"
                aria-label="{{ $companyName }} — Beranda"
            >
                <x-ui.logo
                    alt="Logo PT. Lingga Saka Gumi"
                    class="size-10 shrink-0"
                />
                <span class="text-sm leading-5 text-white">
                    {{ $companyName }}
                </span>
            </a>

            <p class="mt-4 max-w-xs text-sm leading-6 text-white/75">
                {{ $footerContent->company_description }}
            </p>
        </div>

        <div class="lg:col-span-2">
            <h2 class="font-bold">{{ $footerContent->navigation_heading }}</h2>

            <nav aria-label="Navigasi footer">
                <ul class="mt-4 grid grid-cols-2 gap-x-4 gap-y-2 text-sm text-white/75 lg:grid-cols-1">
                    <li>
                        <a href="{{ route('home') }}#beranda" class="transition hover:text-white focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white">
                            Beranda
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('about') }}" class="transition hover:text-white focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white">
                            Tentang Kami
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('home') }}#produk" class="transition hover:text-white focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white">
                            Produk &amp; Layanan
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('home') }}#galeri" class="transition hover:text-white focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white">
                            Galeri
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('contact') }}" class="transition hover:text-white focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white">
                            Kontak
                        </a>
                    </li>
                </ul>
            </nav>
        </div>

        <div class="lg:col-span-4">
            <h2 class="font-bold">{{ $footerContent->contact_heading }}</h2>

            <ul class="mt-4 space-y-3 break-words text-sm leading-6 text-white/75">
                <li>
                    <a
                        href="tel:{{ $phone }}"
                        class="transition hover:text-white focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white"
                    >
                        {{ $footerContent->contact_phone_label }}: {{ $phone }}
                    </a>
                </li>
                <li>
                    <a
                        href="mailto:{{ $email }}"
                        class="transition hover:text-white focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white"
                    >
                        {{ $footerContent->contact_email_label }}: {{ $email }}
                    </a>
                </li>
                <li>{{ $address }}</li>
            </ul>
        </div>

        <div class="lg:col-span-3">
            <h2 class="font-bold">{{ $footerContent->action_heading }}</h2>

            <p class="mt-4 text-sm leading-6 text-white/75">
                {{ $footerContent->action_description }}
            </p>

            <a
                href="https://wa.me/{{ $whatsapp }}"
                target="_blank"
                rel="noopener noreferrer"
                class="mt-4 inline-flex rounded-full bg-white px-4 py-2.5 text-sm font-bold text-brand-dark transition hover:bg-stone-100 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white focus-visible:ring-offset-2 focus-visible:ring-offset-brand-dark"
            >
                {{ $footerContent->action_button_label }}
            </a>
        </div>
    </div>

    <div class="border-t border-white/20 px-5 py-4 text-center text-xs text-white/70">
        © {{ now()->year }} {{ $companyName }}. {{ $footerContent->copyright_text }}
    </div>
</footer>