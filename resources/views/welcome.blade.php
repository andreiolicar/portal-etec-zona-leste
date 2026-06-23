<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>{{ config('app.name') }}</title>

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen bg-gray-100 text-gray-900 antialiased">
        <main class="mx-auto flex min-h-screen max-w-5xl flex-col px-6 py-8">
            <header class="flex items-center justify-between gap-4">
                <a href="{{ route('home') }}" class="text-base font-semibold text-gray-900">
                    Portal ETEC Zona Leste
                </a>

                @auth
                    <a href="{{ route('dashboard') }}" class="text-sm font-medium text-gray-700 underline">
                        Painel
                    </a>
                @else
                    <a href="{{ route('login') }}" class="text-sm font-medium text-gray-700 underline">
                        Login
                    </a>
                @endauth
            </header>

            <section class="flex flex-1 items-center">
                <div class="max-w-2xl">
                    <p class="text-sm font-medium uppercase tracking-normal text-gray-600">PW3</p>
                    <h1 class="mt-3 text-3xl font-semibold text-gray-950 sm:text-4xl">
                        Portal ETEC Zona Leste
                    </h1>
                    <p class="mt-4 text-base leading-7 text-gray-700">
                        Fundacao tecnica inicial do projeto academico em Laravel.
                    </p>
                </div>
            </section>
        </main>
    </body>
</html>
