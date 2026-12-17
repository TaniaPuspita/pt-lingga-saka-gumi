@extends('layouts.app')

@section('breadcrumb', 'Produk & Layanan / Layanan Kami / Tambah')

@section('content')
    <div class="space-y-6">
        <x-admin.page-header
            title="Tambah Kartu Layanan"
            description="Buat kartu layanan baru. Setelah disimpan, menu detailnya akan muncul di sidebar."
        />

        @include('admin.product-service.services._form', ['service' => null])
    </div>
@endsection