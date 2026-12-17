@extends('layouts.guest')

@section('title', 'Masuk CMS | PT. Lingga Saka Gumi')

@section('content')
    <div class="rounded-2xl border border-stone-200 bg-white p-5 shadow-xl shadow-brand-dark/5 sm:p-7">
        <span class="inline-flex rounded-full bg-brand-wine/10 px-3 py-1.5 text-xs font-bold uppercase tracking-wide text-brand-wine">
            Akses administrator
        </span>

        <h2 class="mt-4 text-2xl font-bold tracking-tight text-brand-wine sm:text-3xl">
            Masuk ke panel admin
        </h2>

        <p class="mt-2 text-sm leading-6 text-stone-600">
            Masukkan email dan kata sandi akun administrator Anda.
        </p>

        <form method="POST" action="{{ route('login') }}" class="mt-6 space-y-4">
            @csrf

            <div>
                <label
                    for="email"
                    class="mb-2 block text-sm font-semibold text-stone-800"
                >
                    Email
                </label>

                <input
                    id="email"
                    name="email"
                    type="email"
                    value="{{ old('email') }}"
                    required
                    autocomplete="username"
                    placeholder="nama@email.com"
                    class="w-full rounded-xl border border-stone-300 bg-white px-4 py-3 text-sm text-stone-900 shadow-sm outline-none transition placeholder:text-stone-400 focus:border-brand-wine focus:ring-4 focus:ring-brand-wine/10"
                >

                @error('email')
                    <p class="mt-2 text-sm text-red-800">
                        {{ $message }}
                    </p>
                @enderror
            </div>

            <div>
                <label
                    for="password"
                    class="mb-2 block text-sm font-semibold text-stone-800"
                >
                    Kata sandi
                </label>

                <input
                    id="password"
                    name="password"
                    type="password"
                    required
                    autocomplete="current-password"
                    placeholder="Masukkan kata sandi"
                    class="w-full rounded-xl border border-stone-300 bg-white px-4 py-3 text-sm text-stone-900 shadow-sm outline-none transition placeholder:text-stone-400 focus:border-brand-wine focus:ring-4 focus:ring-brand-wine/10"
                >

                @error('password')
                    <p class="mt-2 text-sm text-red-800">
                        {{ $message }}
                    </p>
                @enderror
            </div>

            <label
                for="remember_me"
                class="flex w-fit cursor-pointer items-center gap-2.5 text-sm text-stone-600"
            >
                <input
                    id="remember_me"
                    type="checkbox"
                    name="remember"
                    @checked(old('remember'))
                    class="size-4 rounded border-stone-300 text-brand-wine focus:ring-2 focus:ring-brand-wine/30"
                >
                Ingat saya
            </label>

            <button
                type="submit"
                class="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-brand-wine px-5 py-3 text-sm font-bold text-white shadow-sm transition hover:bg-brand-dark focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-wine focus-visible:ring-offset-2"
            >
                Masuk
                <span aria-hidden="true"></span>
            </button>
        </form>
    </div>
@endsection