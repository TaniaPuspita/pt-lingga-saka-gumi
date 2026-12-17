<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" type="image/jpeg" href="{{ asset('images/logo/lingga%20saka%20gumi.jpg') }}">

    <title>@yield('title', $company['name'])</title>

    <meta
        name="description"
        content="@yield('meta_description', 'PT. Lingga Saka Gumi menyediakan produk dan layanan untuk mendukung kebutuhan usaha di Denpasar, Bali.')"
    >

    <meta property="og:type" content="website">
    <meta property="og:locale" content="id_ID">
    <meta property="og:site_name" content="{{ $company['name'] }}">
    <meta property="og:title" content="@yield('title', $company['name'])">
    <meta
        property="og:description"
        content="@yield('meta_description', 'PT. Lingga Saka Gumi menyediakan produk dan layanan untuk mendukung kebutuhan usaha di Denpasar, Bali.')"
    >

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-stone-50 text-stone-900 antialiased">
    @yield('content')
</body>
</html>