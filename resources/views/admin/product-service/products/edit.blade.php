@extends('layouts.app')

@section('breadcrumb', 'Produk & Layanan / Kategori Produk / Edit')

@section('content')
    <div class="space-y-6">
        <x-admin.page-header
            title="Edit Kartu Produk"
            description="Perbarui informasi kartu produk yang tampil pada halaman publik."
        />

        @include('admin.product-service.products._form', ['product' => $product])
    </div>
@endsection