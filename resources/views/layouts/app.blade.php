<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Sistem Penyewaan Alat Olahraga')</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('css/site-navigation.css') }}">
</head>
<body>
    @include('partials.site-navigation')

    <main class="page">
        @if (session('success'))
            <p class="message success">{{ session('success') }}</p>
        @endif

        @yield('content')
    </main>
</body>
</html>
