<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $title ?? 'Training Institute Management System' }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body>

    <div class="app-shell">

        <x-navbar />

        <div class="app-body">

            @auth
                <x-sidebar />
            @endauth

            <main class="main-area">

                <div class="content-wrap">

                    <x-alert />

                    {{ $slot }}

                </div>

            </main>

        </div>

        <x-footer />

    </div>

</body>
</html>
