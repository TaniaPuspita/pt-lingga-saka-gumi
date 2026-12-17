@props([
    'headers' => [],
])

<div class="overflow-x-auto rounded-xl border border-stone-200 bg-white">
    <table class="min-w-full divide-y divide-stone-200 text-left text-sm">
        <thead class="bg-stone-50 text-xs uppercase tracking-wide text-stone-500">
            <tr>
                @foreach ($headers as $header)
                    <th scope="col" class="px-4 py-3 font-semibold">
                        {{ $header }}
                    </th>
                @endforeach
            </tr>
        </thead>

        <tbody class="divide-y divide-stone-100">
            {{ $slot }}
        </tbody>
    </table>
</div>