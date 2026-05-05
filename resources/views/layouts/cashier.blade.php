<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#0f766e">
    <title>@yield('title', 'Kasir SOLATIP')</title>
    <link rel="manifest" href="{{ asset('manifest.webmanifest') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
@include('partials.navbar')

<main class="container-fluid py-4 cashier-content">
    @include('partials.alert')
    @yield('content')
</main>

@include('partials.footer')
@include('partials.network-status')
</body>
</html>
