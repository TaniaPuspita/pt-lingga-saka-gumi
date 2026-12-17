{{-- resources/views/components/ui/flash-message.blade.php --}}
{{-- Props: duration (ms sebelum hilang, default 5000). Membaca session 'success' dan 'error'. --}}
@props(['duration' => 5000])

@foreach (['success' => 'border-emerald-200 bg-emerald-50 text-emerald-800', 'error' => 'border-red-200 bg-red-50 text-red-800'] as $key => $classes)
    @if (session()->has($key))
        <div
            x-data="{ show: true }"
            x-init="setTimeout(() => show = false, {{ $duration }})"
            x-show="show"
            x-transition.opacity.duration.300ms
            role="{{ $key === 'error' ? 'alert' : 'status' }}"
            class="mb-5 flex items-start justify-between gap-4 rounded-xl border px-4 py-3 text-sm {{ $classes }}"
        >
            <p>{{ session($key) }}</p>

            <button type="button" @click="show = false" class="shrink-0 opacity-60 hover:opacity-100" aria-label="Tutup">
                <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path stroke-linecap="round" d="M6 6l12 12M18 6 6 18"/>
                </svg>
            </button>
        </div>
    @endif
@endforeach