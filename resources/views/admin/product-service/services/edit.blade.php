@extends('layouts.app')

@section('breadcrumb', 'Produk & Layanan / Layanan Kami / Edit')

@section('content')
    <div class="space-y-6">
        <x-admin.page-header
            title="Edit Kartu Layanan"
            description="Perbarui informasi kartu layanan yang tampil pada halaman publik."
        />

        @include('admin.product-service.services._form', ['service' => $service])
    </div>
@endsection