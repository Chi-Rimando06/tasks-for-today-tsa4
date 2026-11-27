<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{ config('app.name', 'Tasks for Today') }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="tfa-body">
    @include('layouts.navigation')

    <main class="site-main">
        {{ $slot }}
    </main>

    <footer class="site-footer">
        © 2026 Chi | Chiriemie Keith G. Rimando | TC37
    </footer>
</body>

</html>