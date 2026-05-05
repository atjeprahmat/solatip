<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#0f766e">
    <title>@yield('title', 'Admin SOLATIP')</title>
    <link rel="manifest" href="{{ asset('manifest.webmanifest') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="has-admin-sidebar sidebar-open">
@include('partials.navbar')

<div class="admin-shell">
    @include('partials.sidebar')
    <main class="admin-content">
        @include('partials.alert')
        @yield('content')
    </main>
</div>

@include('partials.footer')
@include('partials.network-status')
</body>
</html>
