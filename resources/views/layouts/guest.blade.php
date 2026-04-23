<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Smart Event Ticket') }}</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
        <link rel="stylesheet" href="{{ asset('css/style.css') }}">
        <script src="{{ asset('js/app.js') }}" defer></script>
    </head>
    <body class="font-sans antialiased guest-body">
        <div class="guest-shell">
            <div class="guest-layout">
                <div class="guest-brand">
                    <a class="guest-brand__link" href="/">
                        <x-application-logo class="guest-brand__logo" />
                    </a>
                    <div>
                        <p class="guest-brand__eyebrow">{{ config('app.name', 'Smart Event Ticket') }}</p>
                        <h1 class="guest-brand__title">Organizer access</h1>
                        <p class="guest-brand__text">Manage your account, publish events, and keep your attendees informed.</p>
                    </div>
                </div>

                <div class="guest-card">
                    {{ $slot }}
                </div>
            </div>
        </div>
    </body>
</html>
