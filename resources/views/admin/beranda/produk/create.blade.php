@extends('layouts.app')

@section('breadcrumb', 'Beranda / Produk / Tambah Kartu')

@section('content')
    <div class="mx-auto max-w-3xl">
        <x-admin.page-header
            title="Tambah Kartu Produk"
            description="Isi informasi produk yang akan ditampilkan pada section Produk di Beranda."
        />

        <form
            action="{{ route('admin.beranda.products.store') }}"
            method="POST"
            enctype="multipart/form-data"
            class="rounded-2xl border border-stone-200 bg-white p-5 shadow-sm sm:p-7"
        >
            @csrf

            @include('admin.beranda.produk._form', ['product' => $product])
        </form>
    </div>
@endsection