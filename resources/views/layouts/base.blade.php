<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        @hasSection('title')

            <title>@yield('title') - {{ config('app.name') }}</title>
        @else
            <title>{{ config('app.name') }}</title>
        @endif

        <!-- Favicon -->
		<link rel="shortcut icon" href="{{ url(asset('favicon.ico')) }}">

        <!-- Fonts -->
        <link rel="stylesheet" href="https://rsms.me/inter/inter.css">

        @vite(['resources/css/app.css', 'resources/js/app.js'])
        @livewireStyles

        <!-- CSRF Token -->
        <meta name="csrf-token" content="{{ csrf_token() }}">
    </head>

    <body>
        {{ $slot }}
        @livewireScripts
        <script>
            console.log('Layout script loaded');
            document.addEventListener('DOMContentLoaded', function() {
                console.log('DOM loaded, Livewire available:', !!window.Livewire);
                setTimeout(() => {
                    console.log('After 1s delay, Livewire available:', !!window.Livewire);
                }, 1000);
            });
        </script>
    </body>
</html>
