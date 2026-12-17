@extends('layouts.app')

@section('breadcrumb', 'Komunikasi / Riwayat Aktivitas')

@section('content')
    <div class="mx-auto max-w-7xl space-y-6">
        <header>
            <p class="text-sm font-semibold uppercase tracking-wider text-brand-red">
                Komunikasi
            </p>

            <h1 class="mt-2 text-2xl font-bold text-brand-wine sm:text-3xl">
                Riwayat Aktivitas
            </h1>

            <p class="mt-2 text-sm leading-6 text-stone-600 sm:text-base">
                Daftar perubahan dan tindakan yang tercatat di CMS.
            </p>
        </header>

        <section class="overflow-hidden rounded-xl border border-[#EADDD6] bg-white shadow-sm">
            <div class="border-b border-[#F0E5E0] px-5 py-4 sm:px-6">
                <h2 class="font-semibold text-stone-800">
                    Semua aktivitas
                </h2>
                <p class="mt-1 text-sm text-stone-500">
                    Menampilkan {{ $activities->count() }} aktivitas di halaman ini.
                </p>
            </div>

            <div class="divide-y divide-[#F0E5E0] px-5 sm:px-6">
                @forelse ($activities as $activity)
                    <article class="flex gap-3 py-5">
                        <span
                            class="mt-1.5 size-2.5 shrink-0 rounded-full bg-[#A94F56]"
                            aria-hidden="true"
                        ></span>

                        <div class="min-w-0 flex-1">
                            <p class="text-sm font-semibold text-stone-800">
                                {{ $activity->module }}
                                <span class="font-normal text-stone-500">
                                    · {{ $activity->action }}
                                </span>
                            </p>

                            <p class="mt-1 text-sm leading-6 text-stone-600">
                                {{ $activity->description }}
                            </p>

                            <p class="mt-2 text-xs text-stone-500">
                                {{ $activity->user_name ?: 'Admin' }}
                                · {{ $activity->created_at?->format('d/m/Y H:i') }}
                            </p>
                        </div>
                    </article>
                @empty
                    <div class="py-12 text-center">
                        <p class="font-semibold text-stone-700">
                            Belum ada aktivitas tercatat
                        </p>
                        <p class="mt-1 text-sm text-stone-500">
                            Aktivitas CMS akan muncul di halaman ini setelah perubahan disimpan.
                        </p>
                    </div>
                @endforelse
            </div>

            @if ($activities->hasPages())
                <div class="border-t border-[#F0E5E0] px-5 py-4 sm:px-6">
                    {{ $activities->links() }}
                </div>
            @endif
        </section>
    </div>
@endsection