@extends('layouts.public')

@section('title', $service->get('title') . ' | PT. Lingga Saka Gumi')
@section('meta_description', $service->get('description'))

@section('content')
    <x-web.header :company="$company" current-page="products" />

    <main>
        {{-- Hero detail layanan --}}
         <x-web.hero
            :company="$company"
            content-position="top"
            id="detail-layanan"
            :image="$service->get('image')"
            :image-alt="$service->get('image_alt')"
            :eyebrow="$service->get('eyebrow')"
            :title-first="$service->get('title_first')"
            :title-second="$service->get('title_second')"
            :description="$service->get('description')"
            primary-label="Konsultasikan Layanan"
            secondary-label="Kembali ke Layanan"
            secondary-href="{{ route('products') }}#layanan"
            secondary-arrow=""
        />

        {{-- Ringkasan informasi layanan --}}
        <x-web.service-highlights
            :items="$service->get('highlights', [])"
        />

        {{-- Penjelasan layanan --}}
        <section
            id="informasi-layanan"
            class="scroll-mt-28 bg-brand-cream text-stone-900"
        >
            <div class="mx-auto grid max-w-7xl gap-10 px-5 py-10 sm:px-8 sm:py-16 lg:grid-cols-2 lg:items-stretch lg:gap-16">
                <div class="relative min-h-[280px] overflow-hidden rounded-3xl bg-white shadow-lg ring-1 ring-black/5 sm:min-h-[380px] lg:min-h-0">
                    <img
                        src="{{ asset($service->get('image')) }}"
                        alt="{{ $service->get('image_alt') }}"
                        class="absolute inset-0 size-full object-cover"
                        loading="lazy"
                    >
                </div>

                <div>
                    <p class="text-xs font-bold uppercase tracking-[0.18em] text-brand-red sm:text-sm">
                        Tentang Layanan
                    </p>

                    <h2 class="mt-3 max-w-xl text-2xl font-bold leading-tight tracking-tight text-brand-wine sm:text-3xl lg:text-4xl">
                        {{ $service->get('detail_heading') }}
                    </h2>

                    <p class="mt-5 text-base leading-7 text-slate-600 sm:text-lg sm:leading-8">
                        {{ $service->get('detail_description') }}
                    </p>

                    <div class="mt-8">
                        <h3 class="text-xl font-bold text-brand-wine sm:text-2xl">
                            Informasi Layanan
                        </h3>

                        <ul class="mt-5 space-y-4">
                            @foreach ($service->get('information', []) as $information)
                                <li class="flex items-start gap-3">
                                    <span class="mt-0.5 flex size-6 shrink-0 items-center justify-center rounded-full bg-brand-wine text-xs font-bold text-white" aria-hidden="true">
                                        ✓
                                    </span>

                                    <p class="text-sm leading-6 text-slate-600 sm:text-base">
                                        {{ $information }}
                                    </p>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        </section>

        {{-- Alur konsultasi layanan --}}
        <section class="bg-white py-14 sm:py-16">
            <div class="mx-auto max-w-7xl px-5 sm:px-8">
                <div class="max-w-2xl">
                    <p class="text-xs font-bold uppercase tracking-[0.18em] text-brand-red sm:text-sm">
                        Tahapan Layanan
                    </p>

                    <h2 class="mt-2 text-2xl font-bold tracking-tight text-brand-wine sm:text-3xl">
                        Alur Layanan
                    </h2>

                    <p class="mt-3 text-sm leading-6 text-slate-600 sm:text-base">
                        Diskusikan kebutuhan Anda bersama tim kami untuk mengetahui langkah selanjutnya.
                    </p>
                </div>

                <ol class="mt-7 grid gap-4 border-t border-stone-300 pt-5 md:grid-cols-3 md:gap-6">
                @foreach ($service->get('steps', []) as $step)
                    <li class="flex items-start gap-3 rounded-xl border border-brand-wine/20 bg-white p-4 shadow-sm transition hover:border-brand-wine/40 hover:shadow-md">
                        <span class="flex size-10 shrink-0 items-center justify-center rounded-full bg-brand-wine text-xs font-bold text-white">
                            {{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}
                        </span>

                        <div>
                            <h3 class="text-sm font-bold text-stone-900">
                                {{ data_get($step, 'title') }}
                            </h3>

                            <p class="mt-1 text-sm leading-5 text-slate-600">
                                {{ data_get($step, 'description') }}
                            </p>
                        </div>
                    </li>
                @endforeach
            </ol>
            </div>
        </section>

        <x-web.contact-cta :company="$company" />
    </main>

    <x-web.footer :company="$company" />
@endsection