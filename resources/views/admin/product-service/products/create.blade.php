@extends('layouts.app')

@section('breadcrumb', 'Produk & Layanan / Kategori Produk / Tambah')

@section('content')
    <div class="space-y-6">
        <x-admin.page-header
            title="Tambah Kartu Produk"
            description="Buat kartu produk baru. Setelah disimpan, menu detailnya akan muncul di sidebar."
        />

        @include('admin.product-service.products._form', ['product' => null])
    </div>
@endsection