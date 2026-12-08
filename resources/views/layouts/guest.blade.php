<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Katalog Kafe') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-gray-900 antialiased">
        <div style="min-height: 100vh; display: flex; flex-direction: column; justify-content: center; align-items: center; padding: 1.5rem; background: linear-gradient(135deg, #fffbeb 0%, #fde68a 100%);">
            <div>
                <a href="/" style="display: flex; flex-direction: column; align-items: center; gap: 0.5rem; text-decoration: none;">
                    <x-application-logo />
                    <span style="font-weight: 700; font-size: 1.25rem; color: #78350f;">Katalog Kafe</span>
                </a>
            </div>

            <div style="width: 100%; max-width: 28rem; margin-top: 1.5rem; padding: 1.75rem 2rem; background-color: #ffffff; border-radius: 1rem; box-shadow: 0 10px 25px rgba(120, 53, 15, 0.1); border: 1px solid #fef3c7;">
                {{ $slot }}
            </div>
        </div>
    </body>
</html>