{{-- Props: data perusahaan untuk tautan WhatsApp cadangan. --}}
@props(['company'])

@php
    $ctaContent = app(\App\Services\CtaContentService::class)->getForPublic();
    $contactContent = app(\App\Services\ContactPageContentService::class)->getForPublic();

    $whatsapp = $contactContent->contact_whatsapp ?: $company['whatsapp'];
@endphp

<section class="bg-stone-50 px-5 py-8 sm:px-8 sm:py-10">
    <div class="mx-auto flex max-w-7xl flex-col gap-5 rounded-2xl bg-gradient-to-r from-brand-dark to-brand-red px-5 py-7 text-white sm:flex-row sm:items-center sm:justify-between sm:px-8 sm:py-8">
        <div class="max-w-2xl">
            <h2 class="text-xl font-bold sm:text-2xl">
                {{ $ctaContent->heading }}
            </h2>

            <p class="mt-2 text-sm leading-6 text-white/85">
                {{ $ctaContent->description }}
            </p>
        </div>

        <a
            href="https://wa.me/{{ $whatsapp }}"
            class="inline-flex w-full shrink-0 items-center justify-center rounded-full bg-white px-5 py-3 text-sm font-bold text-brand-dark transition hover:bg-stone-100 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white focus-visible:ring-offset-2 focus-visible:ring-offset-brand-dark sm:w-auto"
        >
            {{ $ctaContent->button_label }}
        </a>
    </div>
</section>