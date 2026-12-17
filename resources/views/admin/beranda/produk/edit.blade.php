@extends('layouts.app')

@section('breadcrumb', 'Beranda / Produk / Edit Kartu')

@section('content')
    <div class="mx-auto max-w-3xl">
        <x-admin.page-header
            title="Edit Kartu Produk"
            description="Perbarui informasi produk yang tampil pada section Produk di Beranda."
        />

        <form
            action="{{ route('admin.beranda.products.update', ['product' => $product]) }}"
            method="POST"
            enctype="multipart/form-data"
            class="rounded-2xl border border-stone-200 bg-white p-5 shadow-sm sm:p-7"
        >
            @csrf
            @method('PUT')

            @include('admin.beranda.produk._form', ['product' => $product])
        </form>
    </div>
@endsection