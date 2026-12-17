@props([
    'action',
    'buttonLabel' => 'Hapus',
])

<form
    method="POST"
    action="{{ $action }}"
    class="inline"
    onsubmit="return confirm('Yakin ingin menghapus kartu produk ini?')"
>
    @csrf
    @method('DELETE')

    <button
        type="submit"
        class="inline-flex items-center justify-center rounded-lg border border-red-200 px-3 py-2 text-sm font-semibold text-red-700 transition hover:bg-red-50 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-red-500 focus-visible:ring-offset-2"
    >
        {{ $buttonLabel }}
    </button>
</form>